<?php

namespace App\Http\Controllers;

use App\Models\BoardArea;
use App\Models\Buyer;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\Order;
use App\Models\Sprint;
use App\Models\Tickets;
use App\Models\Vendor;
use App\Services\ActivityLogger;
use App\Support\PlainPdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        $workspace = $this->workspace();
        $orders = Order::with('lines')
            ->where('workspace_id', $workspace->id)
            ->latest()
            ->get();

        return view('orders.v1.index', compact('workspace', 'orders'));
    }

    public function create()
    {
        $workspace = $this->workspace();
        $user = auth()->user();
        $buyers = Buyer::where('workspace_id', $workspace->id)->where('status', 'active')->orderBy('company')->get();
        $items = Item::where('workspace_id', $workspace->id)->where('status', 'active')->orderBy('name')->get();
        $categoryOptions = ItemCategory::where('workspace_id', $workspace->id)->orderBy('name')->get();
        $vendorOptions = Vendor::where('workspace_id', $workspace->id)->orderBy('company_name')->get();
        $latestCategoryId = ItemCategory::where('workspace_id', $workspace->id)->latest('id')->value('id');
        $buyerPayloads = $buyers->map->formPayload()->values();
        $itemPayloads = $items->map->pickerPayload()->values();
        $placer = [
            'workspace_name' => $workspace->name,
            'workspace_number' => $workspace->phone,
            'workspace_email' => $workspace->email,
            'person_name' => $user->name,
            'person_email' => $user->email,
            'person_number' => $user->phone,
            'person_role' => $user->role($workspace->id),
        ];

        return view('orders.v1.create', compact(
            'workspace',
            'categoryOptions',
            'vendorOptions',
            'latestCategoryId',
            'buyerPayloads',
            'itemPayloads',
            'placer'
        ));
    }

    public function buyers()
    {
        $workspace = $this->workspace();
        $buyers = Buyer::withCount('orders')
            ->where('workspace_id', $workspace->id)
            ->orderBy('company')
            ->get();

        return view('orders.v1.buyers', compact('workspace', 'buyers'));
    }

    public function toggleBuyer($id)
    {
        $workspace = $this->workspace();
        $buyer = Buyer::where('workspace_id', $workspace->id)->findOrFail($id);
        $buyer->status = $buyer->status === 'active' ? 'inactive' : 'active';
        $buyer->save();
        $label = $buyer->status === 'active' ? 'enabled' : 'disabled';
        $this->log('Buyer ' . $label, 'toggleBuyer', 'You ' . $label . ' buyer ' . $buyer->company . '.');

        return response()->json([
            'status' => true,
            'message' => $buyer->company . ' is ' . $label . '.',
            'buyer_status' => $buyer->status,
        ]);
    }

    public function storeBuyer(Request $request)
    {
        $workspace = $this->workspace();
        $data = $this->validateBuyer($request, $workspace->id);
        $buyer = Buyer::create(array_merge($data, [
            'workspace_id' => $workspace->id,
            'user_id' => auth()->id(),
            'status' => 'active',
        ]));
        $this->log('Buyer created', 'storeBuyer', 'You added buyer ' . $buyer->company . '.');

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'message' => $buyer->company . ' was added.',
                'buyer' => $buyer->formPayload(),
            ]);
        }

        return redirect()->route('orders.buyers')->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Buyer added',
                'message' => $buyer->company . ' was added.',
            ],
        ]);
    }

    public function updateBuyer(Request $request, $id)
    {
        $workspace = $this->workspace();
        $buyer = Buyer::where('workspace_id', $workspace->id)->findOrFail($id);
        $data = $this->validateBuyer($request, $workspace->id, $buyer->id);
        $buyer->update($data);
        $this->log('Buyer updated', 'updateBuyer', 'You updated buyer ' . $buyer->company . '.');

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'message' => $buyer->company . ' was saved.',
                'buyer' => $buyer->formPayload(),
            ]);
        }

        return redirect()->route('orders.buyers')->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Buyer updated',
                'message' => $buyer->company . ' was saved.',
            ],
        ]);
    }

    public function store(Request $request)
    {
        $workspace = $this->workspace();
        $data = $request->validate([
            'buyer_id' => [
                'required',
                Rule::exists('buyers', 'id')->where(function ($query) use ($workspace) {
                    return $query->where('workspace_id', $workspace->id)->where('status', 'active');
                }),
            ],
            'lines' => 'required|array|min:1',
            'lines.*.item_id' => 'required|integer',
            'lines.*.quantity' => 'required|numeric|min:0.001',
            'departure_at' => 'required|date',
            'delivery_at' => 'required|date',
            'tax' => 'required|numeric|min:0|max:100',
            'delivery_charges' => 'required|numeric|min:0|max:100',
            'amount' => 'required|numeric|min:0',
        ]);
        $this->guardSchedule($data['departure_at'], $data['delivery_at']);

        $order = DB::transaction(function () use ($workspace, $data) {
            return $this->placeOrder($workspace, $data);
        });

        session()->flash('order_placed', true);

        return response()->json([
            'status' => true,
            'redirect' => route('orders.show', $order->id),
        ]);
    }

    public function show($id)
    {
        $workspace = $this->workspace();
        $order = Order::with('lines')
            ->where('workspace_id', $workspace->id)
            ->findOrFail($id);
        $placed = (bool) session('order_placed');

        return view('orders.v1.show', compact('workspace', 'order', 'placed'));
    }

    public function receipt($id)
    {
        $workspace = $this->workspace();
        $order = Order::with('lines')
            ->where('workspace_id', $workspace->id)
            ->findOrFail($id);
        $pdf = PlainPdf::make($this->receiptLines($order));
        $name = ($order->ticket_number ?: ('order-' . $order->id)) . '.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $name . '"',
        ]);
    }

    private function placeOrder($workspace, array $data): Order
    {
        $buyer = Buyer::where('workspace_id', $workspace->id)
            ->where('status', 'active')
            ->where('id', $data['buyer_id'])
            ->lockForUpdate()
            ->firstOrFail();

        $quantities = [];
        foreach ($data['lines'] as $line) {
            $itemId = (int) $line['item_id'];
            $quantities[$itemId] = round(($quantities[$itemId] ?? 0) + (float) $line['quantity'], 3);
        }

        $items = Item::where('workspace_id', $workspace->id)
            ->whereIn('id', array_keys($quantities))
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        if ($items->count() !== count($quantities)) {
            throw ValidationException::withMessages([
                'lines' => 'One of the items is no longer available.',
            ]);
        }

        $lineRows = [];
        $total = 0;
        foreach ($quantities as $itemId => $quantity) {
            $item = $items->get($itemId);
            if ($item->track_stock && (float) $item->stock_qty + 0.0001 < $quantity) {
                $left = rtrim(rtrim(number_format((float) $item->stock_qty, 3), '0'), '.');
                throw ValidationException::withMessages([
                    'lines' => $item->name . ' only has ' . $left . ' left.',
                ]);
            }
            $unitPrice = $item->saleUnitPrice();
            $lineTotal = round($unitPrice * $quantity, 2);
            $total += $lineTotal;
            $lineRows[] = [
                'item' => $item,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
            ];
        }
        $subtotal = round($total, 2);
        $taxPercent = round((float) $data['tax'], 2);
        $deliveryPercent = round((float) $data['delivery_charges'], 2);
        $tax = round($subtotal * $taxPercent / 100, 2);
        $deliveryCharges = round($subtotal * $deliveryPercent / 100, 2);
        $total = round($subtotal + $tax + $deliveryCharges, 2);
        $settlement = Order::settle($total, (float) $buyer->available_amount, (float) $data['amount']);
        $user = auth()->user();

        $order = Order::create([
            'workspace_id' => $workspace->id,
            'user_id' => $user->id,
            'buyer_id' => $buyer->id,
            'company' => $buyer->company,
            'email' => $buyer->email,
            'number' => $buyer->number,
            'contact_person_name' => $buyer->contact_person_name,
            'contact_person_email' => $buyer->contact_person_email,
            'source' => $buyer->source,
            'departure_at' => $data['departure_at'],
            'delivery_at' => $data['delivery_at'],
            'subtotal' => $subtotal,
            'tax_percent' => $taxPercent,
            'tax_amount' => $tax,
            'delivery_percent' => $deliveryPercent,
            'delivery_charges' => $deliveryCharges,
            'total_cost' => $settlement['total'],
            'amount_received' => $settlement['cash'],
            'available_applied' => $settlement['available_applied'],
            'amount_pending' => $settlement['pending'],
            'paid_status' => $settlement['status'],
            'workspace_name' => $workspace->name,
            'workspace_number' => $workspace->phone,
            'workspace_email' => $workspace->email,
            'person_name' => $user->name,
            'person_email' => $user->email,
            'person_number' => $user->phone,
            'person_role' => $user->role($workspace->id),
        ]);

        foreach ($lineRows as $row) {
            $item = $row['item'];
            $order->lines()->create([
                'item_id' => $item->id,
                'name' => $item->name,
                'sku' => $item->sku,
                'unit' => $item->unitLabel(),
                'unit_price' => $row['unit_price'],
                'quantity' => $row['quantity'],
                'line_total' => $row['line_total'],
            ]);
            if ($item->track_stock) {
                $item->stock_qty = round((float) $item->stock_qty - $row['quantity'], 3);
                $item->save();
            }
        }

        $pendingBefore = round((float) $buyer->pending_amount, 2);
        $pendingCleared = round(min($pendingBefore, $settlement['extra_cash']), 2);
        $buyer->available_amount = round($settlement['available_after'] - $pendingCleared, 2);
        $buyer->paid_amount = round((float) $buyer->paid_amount + $settlement['cash'], 2);
        $buyer->pending_amount = round($pendingBefore - $pendingCleared + $settlement['pending'], 2);
        $buyer->save();

        $order->load('lines');
        $ticket = $this->createTicket($workspace, $order);
        $order->ticket_id = $ticket->id;
        $order->ticket_number = $ticket->ticket_number;
        $order->save();

        $this->log('Order placed', 'storeOrder', 'You placed order ' . $ticket->ticket_number . ' for ' . $buyer->company . '.');

        return $order;
    }

    private function createTicket($workspace, Order $order): Tickets
    {
        $area = BoardArea::where('workspace_id', $workspace->id)
            ->where('done_stage', 0)
            ->orderBy('area_order')
            ->first();
        if (!$area) {
            $area = BoardArea::where('workspace_id', $workspace->id)->orderBy('area_order')->first();
        }
        if (!$area) {
            $area = BoardArea::create([
                'user_id' => auth()->id(),
                'workspace_id' => $workspace->id,
                'area_name' => 'Orders',
                'status' => 1,
                'area_order' => 1,
                'done_stage' => 0,
            ]);
        }

        $lines = $order->lines->map(function ($line) {
            $qty = rtrim(rtrim(number_format($line->quantity, 3), '0'), '.');
            return $line->name . ' x ' . $qty . ' @ ' . number_format($line->unit_price, 2) . ' = ' . number_format($line->line_total, 2);
        })->implode("\n");

        $receiptUrl = route('orders.receipt', $order->id);
        $body = implode("\n", [
            'Buyer: ' . $order->company,
            'Email: ' . $order->email,
            'Number: ' . $order->number,
            'Contact: ' . $order->contact_person_name . ' (' . $order->contact_person_email . ')',
            'Source: ' . $order->source,
            'Departure: ' . $order->departure_at->format('d M Y, H:i'),
            'Delivery: ' . $order->delivery_at->format('d M Y, H:i'),
            'Items total: ' . number_format($order->subtotal, 2),
            'Tax: ' . $this->chargeText($order->tax_percent, $order->tax_amount),
            'Delivery charges: ' . $this->chargeText($order->delivery_percent, $order->delivery_charges),
            'Total: ' . number_format($order->total_cost, 2),
            'Amount received: ' . number_format($order->amount_received, 2),
            'From available: ' . number_format($order->available_applied, 2),
            'Pending: ' . number_format($order->amount_pending, 2),
            'Status: ' . ucfirst($order->paid_status),
            'Placed by: ' . $order->person_name . ' (' . ($order->person_role ?: 'member') . ')',
            '',
            'Items:',
            $lines,
        ]);
        $description = '<p><a href="' . e($receiptUrl) . '">Download receipt PDF</a></p><p>' . nl2br(e($body)) . '</p>';

        $top = Tickets::where('board_area_id', $area->id)
            ->whereNotNull('rank')
            ->orderBy('rank')
            ->value('rank');
        $sprint = Sprint::current($workspace->id);

        $ticket = Tickets::create([
            'title' => 'Order for ' . $order->company,
            'description' => $description,
            'board_area_id' => $area->id,
            'user_id' => auth()->id(),
            'priority_level' => 'medium',
            'type' => 'task',
            'ticket_order' => 0,
            'rank' => $top ? ('0' . $top) : 'H',
            'sprint_id' => optional($sprint)->id,
        ]);

        $words = array_values(array_filter(explode(' ', trim((string) $workspace->name))));
        if (count($words) >= 2) {
            $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        } else {
            $initials = strtoupper(substr((string) $workspace->name, 0, 1));
        }
        $ticket->ticket_number = $initials . '-' . $ticket->id;
        $ticket->title = 'Order ' . $ticket->ticket_number . ' for ' . $order->company;
        $ticket->save();

        return $ticket;
    }

    private function guardSchedule($departureAt, $deliveryAt)
    {
        $departure = Carbon::parse($departureAt);
        $delivery = Carbon::parse($deliveryAt);
        $tomorrow = now()->startOfDay()->addDay();
        if ($departure->copy()->startOfDay()->lt($tomorrow)) {
            throw ValidationException::withMessages([
                'departure_at' => 'Departure must be after today.',
            ]);
        }
        if ($departure->isSunday()) {
            throw ValidationException::withMessages([
                'departure_at' => 'Departure cannot be on Sunday. The first departure after Sunday is Monday.',
            ]);
        }
        if ($delivery->lt($departure)) {
            throw ValidationException::withMessages([
                'delivery_at' => 'Delivery cannot be earlier than departure.',
            ]);
        }
    }

    private function receiptLines(Order $order): array
    {
        $status = $order->paid_status === 'paid' ? 'Paid' : ($order->paid_status === 'partial' ? 'Partial' : 'Unpaid');
        $lines = [
            'ORDER TICKET',
            $order->ticket_number ?: ('Order ' . $order->id),
            $order->created_at->format('d M Y, H:i'),
            '',
            'Buyer',
            $order->company,
            $order->email . '  ' . $order->number,
            $order->contact_person_name . '  ' . $order->contact_person_email,
            'Source ' . $order->source,
            '',
            'Items',
        ];
        foreach ($order->lines as $line) {
            $qty = rtrim(rtrim(number_format($line->quantity, 3), '0'), '.');
            $lines[] = $line->name;
            $lines[] = '  ' . $qty . ' ' . $line->unit . ' x ' . number_format($line->unit_price, 2) . ' = ' . number_format($line->line_total, 2);
        }
        return array_merge($lines, [
            '',
            'Items total ' . number_format($order->subtotal, 2),
            'Tax ' . $this->chargeText($order->tax_percent, $order->tax_amount),
            'Delivery charges ' . $this->chargeText($order->delivery_percent, $order->delivery_charges),
            'Total cost ' . number_format($order->total_cost, 2),
            '',
            'Departure ' . $order->departure_at->format('d M Y, H:i'),
            'Delivery ' . $order->delivery_at->format('d M Y, H:i'),
            '',
            'Amount received ' . number_format($order->amount_received, 2),
            'From available ' . number_format($order->available_applied, 2),
            'Pending ' . number_format($order->amount_pending, 2),
            'Status ' . $status,
            '',
            'Placed by',
            $order->workspace_name,
            ($order->workspace_email ?: '-') . '  ' . ($order->workspace_number ?: '-'),
            $order->person_name . '  ' . ucfirst($order->person_role ?: 'member'),
            $order->person_email . '  ' . ($order->person_number ?: '-'),
        ]);
    }

    private function chargeText($percent, $amount): string
    {
        $percent = (float) $percent;
        $money = number_format((float) $amount, 2);
        if ($percent > 0) {
            $label = rtrim(rtrim(number_format($percent, 2), '0'), '.');
            return $label . '% (' . $money . ')';
        }

        return $money;
    }

    private function validateBuyer(Request $request, $workspaceId, $ignoreId = null)
    {
        $request->merge([
            'company' => trim((string) $request->input('company')),
            'email' => strtolower(trim((string) $request->input('email'))),
            'number' => trim((string) $request->input('number')),
            'contact_person_name' => trim((string) $request->input('contact_person_name')),
            'contact_person_email' => strtolower(trim((string) $request->input('contact_person_email'))),
            'source' => trim((string) $request->input('source')),
        ]);

        return $request->validate([
            'company' => [
                'required',
                'string',
                'max:255',
                Rule::unique('buyers', 'company')->where(function ($query) use ($workspaceId) {
                    return $query->where('workspace_id', $workspaceId);
                })->ignore($ignoreId),
            ],
            'email' => 'required|email|max:255',
            'number' => 'required|string|max:30',
            'contact_person_name' => 'required|string|max:255',
            'contact_person_email' => 'required|email|max:255',
            'source' => 'required|string|max:255',
            'pending_amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'available_amount' => 'required|numeric|min:0',
        ]);
    }

    private function workspace()
    {
        $workspace = session()->get('workspace');
        abort_unless($workspace, 403);
        return $workspace;
    }

    private function log($title, $function, $userLog)
    {
        ActivityLogger::store([
            'model' => 'Order',
            'log_title' => $title,
            'function' => $function,
            'user_log' => $userLog,
            'owner_log' => auth()->user()->name . ' — ' . $userLog,
            'general_log' => 'User ID (' . auth()->id() . ') ' . $userLog,
            'log_icon' => 'ri-file-list-3-line',
            'log_style' => [
                'color' => '#0d6efd',
                'backgroundColor' => '#e7f1ff',
            ],
        ]);
    }
}
