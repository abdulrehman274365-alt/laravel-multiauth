@php
    $status = $order->paid_status;
    $statusLabel = $status === 'paid' ? 'Paid' : ($status === 'partial' ? 'Partial' : 'Unpaid');
@endphp
<article class="ord-receipt">
    <div class="ord-receipt-brand">Order ticket</div>
    <div class="ord-receipt-no">{{ $order->ticket_number ?: 'Order ' . $order->id }}</div>
    <div class="ord-receipt-meta">{{ $order->created_at->format('d M Y, H:i') }}</div>

    <div class="ord-receipt-rule"></div>
    <div class="ord-kicker">Buyer</div>
    <div class="ord-strong">{{ $order->company }}</div>
    <div>{{ $order->email }} · {{ $order->number }}</div>
    <div>{{ $order->contact_person_name }} · {{ $order->contact_person_email }}</div>
    <div class="ord-muted">Source {{ $order->source }}</div>

    <div class="ord-receipt-rule"></div>
    <div class="ord-kicker">Items</div>
    @foreach($order->lines as $line)
        <div class="ord-line">
            <div>
                <div class="ord-strong">{{ $line->name }}</div>
                <div class="ord-muted">{{ rtrim(rtrim(number_format($line->quantity, 3), '0'), '.') }} {{ $line->unit }} × {{ number_format($line->unit_price, 2) }}</div>
            </div>
            <div class="ord-strong">{{ number_format($line->line_total, 2) }}</div>
        </div>
    @endforeach

    <div class="ord-receipt-rule"></div>
    <div class="ord-kicker">Schedule</div>
    <div>Departure {{ $order->departure_at->format('d M Y, H:i') }}</div>
    <div>Delivery {{ $order->delivery_at->format('d M Y, H:i') }}</div>

    <div class="ord-receipt-rule"></div>
    <div class="ord-kicker">Payment</div>
    <div class="ord-line"><span>Items total</span><span>{{ number_format($order->subtotal, 2) }}</span></div>
    <div class="ord-line"><span>Tax @if((float) $order->tax_percent > 0)({{ rtrim(rtrim(number_format($order->tax_percent, 2), '0'), '.') }}%)@endif</span><span>{{ number_format($order->tax_amount, 2) }}</span></div>
    <div class="ord-line"><span>Delivery charges @if((float) $order->delivery_percent > 0)({{ rtrim(rtrim(number_format($order->delivery_percent, 2), '0'), '.') }}%)@endif</span><span>{{ number_format($order->delivery_charges, 2) }}</span></div>
    <div class="ord-line"><span>Total cost</span><span>{{ number_format($order->total_cost, 2) }}</span></div>
    <div class="ord-line"><span>Amount received</span><span>{{ number_format($order->amount_received, 2) }}</span></div>
    <div class="ord-line"><span>From available</span><span>{{ number_format($order->available_applied, 2) }}</span></div>
    <div class="ord-line"><span>Pending on this order</span><span>{{ number_format($order->amount_pending, 2) }}</span></div>
    <div class="ord-status is-{{ $status }}">{{ $statusLabel }}</div>

    <div class="ord-receipt-rule"></div>
    <div class="ord-kicker">Placed by</div>
    <div class="ord-strong">{{ $order->workspace_name }}</div>
    <div>{{ $order->workspace_email ?: '—' }} · {{ $order->workspace_number ?: '—' }}</div>
    <div>{{ $order->person_name }} · {{ ucfirst($order->person_role ?: 'member') }}</div>
    <div>{{ $order->person_email }} · {{ $order->person_number ?: '—' }}</div>
</article>
