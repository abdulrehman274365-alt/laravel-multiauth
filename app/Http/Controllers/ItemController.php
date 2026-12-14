<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\Vendor;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $workspace = $this->workspace();
        $search = trim((string) $request->query('search', ''));
        [$categoryOptions, $latestCategoryId, $vendorOptions] = $this->catalogMeta($workspace->id);
        $categories = ItemCategory::withCount('items')
            ->where('workspace_id', $workspace->id)
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('items.v1.index', compact('workspace', 'categories', 'search', 'categoryOptions', 'latestCategoryId', 'vendorOptions'));
    }

    public function allItems()
    {
        $workspace = $this->workspace();
        [$categoryOptions, $latestCategoryId, $vendorOptions] = $this->catalogMeta($workspace->id);
        $items = Item::with(['category', 'vendor', 'photos'])
            ->where('workspace_id', $workspace->id)
            ->orderBy('name')
            ->get();

        return view('items.v1.items', compact('workspace', 'items', 'categoryOptions', 'latestCategoryId', 'vendorOptions'));
    }

    public function allCategories()
    {
        $workspace = $this->workspace();
        [$categoryOptions, $latestCategoryId, $vendorOptions] = $this->catalogMeta($workspace->id);
        $categories = ItemCategory::withCount('items')
            ->where('workspace_id', $workspace->id)
            ->orderBy('name')
            ->get();

        return view('items.v1.categories', compact('workspace', 'categories', 'categoryOptions', 'latestCategoryId', 'vendorOptions'));
    }

    public function allVendors()
    {
        $workspace = $this->workspace();
        [$categoryOptions, $latestCategoryId, $vendorOptions] = $this->catalogMeta($workspace->id);
        $vendors = Vendor::withCount('items')
            ->where('workspace_id', $workspace->id)
            ->orderBy('company_name')
            ->get();

        return view('items.v1.vendors', compact('workspace', 'vendors', 'categoryOptions', 'latestCategoryId', 'vendorOptions'));
    }

    public function storeVendor(Request $request)
    {
        $workspace = $this->workspace();
        $data = $this->validateVendor($request, $workspace->id);
        $vendor = Vendor::create(array_merge($data, [
            'workspace_id' => $workspace->id,
            'user_id' => auth()->id(),
        ]));
        $this->log('Vendor created', 'storeVendor', 'You created vendor ' . $vendor->company_name . '.');

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'message' => $vendor->company_name . ' is ready for items.',
                'vendor' => $vendor->formPayload(),
            ]);
        }

        return redirect()->route('items.vendors')->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Vendor created',
                'message' => $vendor->company_name . ' is ready for items.',
            ],
        ]);
    }

    public function updateVendor(Request $request, $id)
    {
        $workspace = $this->workspace();
        $vendor = $this->findVendor($workspace->id, $id);
        $data = $this->validateVendor($request, $workspace->id, $vendor->id);
        $vendor->update($data);
        $this->log('Vendor updated', 'updateVendor', 'You updated vendor ' . $vendor->company_name . '.');

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'message' => $vendor->company_name . ' was saved.',
                'vendor' => $vendor->formPayload(),
            ]);
        }

        return redirect()->route('items.vendors')->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Vendor updated',
                'message' => $vendor->company_name . ' was saved.',
            ],
        ]);
    }

    public function destroyVendor(Request $request, $id)
    {
        $workspace = $this->workspace();
        $vendor = $this->findVendor($workspace->id, $id);
        if ($vendor->items()->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Reassign items that use ' . $vendor->company_name . ' before deleting this vendor.',
            ], 422);
        }
        $vendor->delete();
        $this->log('Vendor deleted', 'destroyVendor', 'You removed vendor ' . $vendor->company_name . '.');

        return response()->json([
            'status' => true,
            'redirect' => $this->safeRedirect($request, route('items.vendors')),
        ]);
    }

    public function createCategory()
    {
        $this->workspace();
        return view('items.v1.category-form', [
            'category' => null,
        ]);
    }

    public function storeCategory(Request $request)
    {
        $workspace = $this->workspace();
        $data = $this->validateCategory($request, $workspace->id);
        $category = ItemCategory::create([
            'workspace_id' => $workspace->id,
            'user_id' => auth()->id(),
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'status' => $data['status'],
        ]);
        $this->log('Item category created', 'storeCategory', 'You created category ' . $category->name . '.');

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'message' => $category->name . ' is ready for items.',
                'category' => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'description' => $category->description,
                    'status' => $category->status,
                ],
            ]);
        }

        return redirect()->route('items.categories.show', $category->id)->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Category created',
                'message' => $category->name . ' is ready for items.',
            ],
        ]);
    }

    public function showCategory($id)
    {
        $workspace = $this->workspace();
        $category = $this->findCategory($workspace->id, $id);
        [$categoryOptions, $latestCategoryId, $vendorOptions] = $this->catalogMeta($workspace->id);
        $items = $category->items()->with(['photos', 'vendor'])->orderBy('name')->get();

        return view('items.v1.category-show', compact('workspace', 'category', 'items', 'categoryOptions', 'latestCategoryId', 'vendorOptions'));
    }

    public function editCategory($id)
    {
        $workspace = $this->workspace();
        $category = $this->findCategory($workspace->id, $id);
        return view('items.v1.category-form', compact('category'));
    }

    public function updateCategory(Request $request, $id)
    {
        $workspace = $this->workspace();
        $category = $this->findCategory($workspace->id, $id);
        $data = $this->validateCategory($request, $workspace->id, $category->id);
        $category->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'status' => $data['status'],
        ]);
        $this->log('Item category updated', 'updateCategory', 'You updated category ' . $category->name . '.');

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'message' => $category->name . ' was saved.',
                'category' => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'description' => $category->description,
                    'status' => $category->status,
                ],
            ]);
        }

        return redirect()->route('items.categories.show', $category->id)->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Category updated',
                'message' => $category->name . ' was saved.',
            ],
        ]);
    }

    public function destroyCategory(Request $request, $id)
    {
        $workspace = $this->workspace();
        $category = $this->findCategory($workspace->id, $id);
        DB::transaction(function () use ($category) {
            $category->items()->delete();
            $category->delete();
        });
        $this->log('Item category deleted', 'destroyCategory', 'You removed category ' . $category->name . '.');

        return response()->json([
            'status' => true,
            'redirect' => $this->safeRedirect($request, route('items.index')),
        ]);
    }

    public function create(Request $request)
    {
        $workspace = $this->workspace();
        $categories = $this->categoryOptions($workspace->id);
        $selectedCategory = $request->query('category');

        return view('items.v1.item-form', [
            'item' => null,
            'categories' => $categories,
            'vendors' => $this->vendorOptions($workspace->id),
            'selectedCategory' => $selectedCategory,
        ]);
    }

    public function store(Request $request)
    {
        $workspace = $this->workspace();
        $data = $this->validateItem($request, $workspace->id);
        $item = Item::create(array_merge($this->itemFields($data), [
            'workspace_id' => $workspace->id,
            'user_id' => auth()->id(),
        ]));
        $this->storePhotos($request, $item);
        $item->ensureQrCode();
        $this->log('Item created', 'storeItem', 'You created item ' . $item->name . '.');

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'message' => $item->name . ' was added.',
                'item' => $item->pickerPayload(),
            ]);
        }

        return redirect()->route('items.show', $item->id)->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Item created',
                'message' => $item->name . ' was added.',
            ],
        ]);
    }

    public function show($id)
    {
        $workspace = $this->workspace();
        $item = $this->findItem($workspace->id, $id);
        $item->ensureQrCode();
        [$categoryOptions, $latestCategoryId, $vendorOptions] = $this->catalogMeta($workspace->id);

        return view('items.v1.item-show', compact('workspace', 'item', 'categoryOptions', 'latestCategoryId', 'vendorOptions'));
    }

    public function edit($id)
    {
        $workspace = $this->workspace();
        $item = $this->findItem($workspace->id, $id);
        $categories = $this->categoryOptions($workspace->id);

        return view('items.v1.item-form', [
            'item' => $item,
            'categories' => $categories,
            'vendors' => $this->vendorOptions($workspace->id),
            'selectedCategory' => $item->item_category_id,
        ]);
    }

    public function update(Request $request, $id)
    {
        $workspace = $this->workspace();
        $item = $this->findItem($workspace->id, $id);
        $data = $this->validateItem($request, $workspace->id, $item->id);
        $this->guardPhotoLimit($request, $item);
        $item->update($this->itemFields($data));
        $this->removePhotos($request, $item);
        $this->storePhotos($request, $item);
        $item->load('category');
        $item->ensureQrCode();
        $this->log('Item updated', 'updateItem', 'You updated item ' . $item->name . '.');

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'message' => $item->name . ' was saved.',
            ]);
        }

        return redirect()->route('items.show', $item->id)->with([
            'toast' => [
                'type' => 'success',
                'title' => 'Item updated',
                'message' => $item->name . ' was saved.',
            ],
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $workspace = $this->workspace();
        $item = $this->findItem($workspace->id, $id);
        $categoryId = $item->item_category_id;
        $item->delete();
        $this->log('Item deleted', 'destroyItem', 'You removed item ' . $item->name . '.');

        return response()->json([
            'status' => true,
            'redirect' => $this->safeRedirect($request, route('items.categories.show', $categoryId)),
        ]);
    }

    private function workspace()
    {
        $workspace = session()->get('workspace');
        abort_unless($workspace, 403);
        return $workspace;
    }

    private function findCategory($workspaceId, $id)
    {
        return ItemCategory::where('workspace_id', $workspaceId)->findOrFail($id);
    }

    private function findItem($workspaceId, $id)
    {
        return Item::with(['category', 'vendor', 'photos'])
            ->where('workspace_id', $workspaceId)
            ->findOrFail($id);
    }

    private function safeRedirect(Request $request, $fallback)
    {
        $target = (string) $request->query('redirect', '');
        $path = parse_url($target, PHP_URL_PATH);
        if (!is_string($path) || !str_starts_with($path, '/items')) {
            return $fallback;
        }
        $query = parse_url($target, PHP_URL_QUERY);

        return url($path) . ($query ? '?' . $query : '');
    }

    private function catalogMeta($workspaceId)
    {
        $categories = ItemCategory::where('workspace_id', $workspaceId)->orderBy('name')->get();
        $latestId = ItemCategory::where('workspace_id', $workspaceId)->latest('id')->value('id');
        $vendors = $this->vendorOptions($workspaceId);

        return [$categories, $latestId, $vendors];
    }

    private function categoryOptions($workspaceId)
    {
        return ItemCategory::where('workspace_id', $workspaceId)->orderBy('name')->get();
    }

    private function vendorOptions($workspaceId)
    {
        return Vendor::where('workspace_id', $workspaceId)->orderBy('company_name')->get();
    }

    private function findVendor($workspaceId, $id)
    {
        return Vendor::where('workspace_id', $workspaceId)->findOrFail($id);
    }

    private function validateVendor(Request $request, $workspaceId, $ignoreId = null)
    {
        $request->merge([
            'company_name' => trim((string) $request->input('company_name')),
            'contact_email' => strtolower(trim((string) $request->input('contact_email'))),
            'contact_no' => trim((string) $request->input('contact_no')),
            'contact_person_name' => trim((string) $request->input('contact_person_name')),
            'contact_person_number' => trim((string) $request->input('contact_person_number')),
            'contact_person_email' => strtolower(trim((string) $request->input('contact_person_email'))),
            'contact_source' => trim((string) $request->input('contact_source')),
        ]);

        return $request->validate([
            'company_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('vendors', 'company_name')->where(function ($query) use ($workspaceId) {
                    return $query->where('workspace_id', $workspaceId)->whereNull('deleted_at');
                })->ignore($ignoreId),
            ],
            'contact_email' => 'required|email|max:255',
            'contact_no' => 'required|string|max:30',
            'contact_person_name' => 'required|string|max:255',
            'contact_person_number' => 'required|string|max:30',
            'contact_person_email' => 'required|email|max:255',
            'contact_source' => 'required|string|max:255',
        ]);
    }

    private function validateCategory(Request $request, $workspaceId, $ignoreId = null)
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('item_categories', 'name')->where(function ($query) use ($workspaceId) {
                    return $query->where('workspace_id', $workspaceId)->whereNull('deleted_at');
                })->ignore($ignoreId),
            ],
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:active,inactive',
        ]);
    }

    private function validateItem(Request $request, $workspaceId, $ignoreId = null)
    {
        $request->merge([
            'sku' => $request->filled('sku') ? trim($request->sku) : null,
            'barcode' => $request->filled('barcode') ? trim($request->barcode) : null,
            'description' => $request->filled('description') ? $request->description : null,
            'tax_inclusive' => $request->boolean('tax_inclusive'),
            'track_stock' => $request->boolean('track_stock'),
        ]);

        $data = $request->validate([
            'item_category_id' => [
                'required',
                Rule::exists('item_categories', 'id')->where(function ($query) use ($workspaceId) {
                    return $query->where('workspace_id', $workspaceId)->whereNull('deleted_at');
                }),
            ],
            'vendor_id' => [
                'required',
                Rule::exists('vendors', 'id')->where(function ($query) use ($workspaceId) {
                    return $query->where('workspace_id', $workspaceId)->whereNull('deleted_at');
                }),
            ],
            'name' => 'required|string|max:255',
            'sku' => [
                'nullable',
                'string',
                'max:64',
                Rule::unique('items', 'sku')->where(function ($query) use ($workspaceId) {
                    return $query->where('workspace_id', $workspaceId)->whereNull('deleted_at');
                })->ignore($ignoreId),
            ],
            'barcode' => [
                'nullable',
                'string',
                'max:64',
                Rule::unique('items', 'barcode')->where(function ($query) use ($workspaceId) {
                    return $query->where('workspace_id', $workspaceId)->whereNull('deleted_at');
                })->ignore($ignoreId),
            ],
            'description' => 'nullable|string|max:2000',
            'unit' => ['required', Rule::in(array_keys(Item::UNITS))],
            'cost_price' => 'required|numeric|min:0',
            'retail_price' => 'required|numeric|min:0',
            'wholesale_price' => 'required|numeric|min:0',
            'discount_type' => 'required|in:none,percent,fixed',
            'discount_value' => 'required|numeric|min:0',
            'wholesale_discount_type' => 'required|in:none,percent,fixed',
            'wholesale_discount_value' => 'required|numeric|min:0',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'tax_inclusive' => 'boolean',
            'stock_qty' => 'required|numeric|min:0',
            'low_stock' => 'required|numeric|min:0',
            'track_stock' => 'boolean',
            'status' => 'required|in:active,inactive',
            'photos' => 'nullable|array|max:5',
            'photos.*' => 'file|mimes:jpeg,jpg,png,webp|max:1024',
            'remove_photo_ids' => 'nullable|array',
            'remove_photo_ids.*' => 'integer',
        ]);

        if ($data['discount_type'] === 'percent' && $data['discount_value'] > 100) {
            throw ValidationException::withMessages([
                'discount_value' => 'A percent discount cannot be more than 100.',
            ]);
        }
        if ($data['discount_type'] === 'fixed' && $data['discount_value'] > $data['retail_price']) {
            throw ValidationException::withMessages([
                'discount_value' => 'The per-unit discount cannot be more than the retail price.',
            ]);
        }
        if ($data['wholesale_discount_type'] === 'percent' && $data['wholesale_discount_value'] > 100) {
            throw ValidationException::withMessages([
                'wholesale_discount_value' => 'A percent discount cannot be more than 100.',
            ]);
        }
        if ($data['wholesale_discount_type'] === 'fixed' && $data['wholesale_discount_value'] > $data['wholesale_price']) {
            throw ValidationException::withMessages([
                'wholesale_discount_value' => 'The wholesale discount cannot be more than the wholesale price.',
            ]);
        }
        if ($data['discount_type'] === 'none') {
            $data['discount_value'] = 0;
        }
        if ($data['wholesale_discount_type'] === 'none') {
            $data['wholesale_discount_value'] = 0;
        }

        return $data;
    }

    private function itemFields(array $data)
    {
        unset($data['photos'], $data['remove_photo_ids']);

        return $data;
    }

    private function guardPhotoLimit(Request $request, Item $item)
    {
        $removeIds = collect($request->input('remove_photo_ids', []))->filter()->map(function ($id) {
            return (int) $id;
        })->all();
        $kept = $item->photos()->whereNotIn('id', $removeIds ?: [0])->count();
        $incoming = collect($request->file('photos', []))->filter(function ($file) {
            return $file && $file->isValid();
        })->count();

        if ($kept + $incoming > 5) {
            throw ValidationException::withMessages([
                'photos' => 'An item can have at most 5 photos.',
            ]);
        }
    }

    private function removePhotos(Request $request, Item $item)
    {
        $ids = collect($request->input('remove_photo_ids', []))->filter()->map(function ($id) {
            return (int) $id;
        })->all();
        if (!$ids) {
            return;
        }

        $photos = $item->photos()->whereIn('id', $ids)->get();
        foreach ($photos as $photo) {
            $this->deletePhotoFile($photo->path);
            $photo->delete();
        }
    }

    private function storePhotos(Request $request, Item $item)
    {
        $files = collect($request->file('photos', []))->filter(function ($file) {
            return $file && $file->isValid();
        })->values();
        if ($files->isEmpty()) {
            return;
        }

        if ($item->photos()->count() + $files->count() > 5) {
            throw ValidationException::withMessages([
                'photos' => 'An item can have at most 5 photos.',
            ]);
        }

        $directory = public_path('web/uploads/item_photos');
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $sort = (int) $item->photos()->max('sort_order');
        foreach ($files as $file) {
            $extension = strtolower($file->getClientOriginalExtension());
            if (!in_array($extension, ['jpeg', 'jpg', 'png', 'webp'], true)) {
                throw ValidationException::withMessages([
                    'photos' => 'Photos must be jpeg, jpg, png, or webp.',
                ]);
            }
            $sort++;
            $filename = $item->id . '_' . Str::uuid() . '.' . $extension;
            $file->move($directory, $filename);
            $item->photos()->create([
                'path' => 'web/uploads/item_photos/' . $filename,
                'sort_order' => $sort,
            ]);
        }
    }

    private function deletePhotoFile($path)
    {
        if (!is_string($path) || !str_starts_with($path, 'web/uploads/item_photos/')) {
            return;
        }
        $full = public_path($path);
        if (is_file($full)) {
            unlink($full);
        }
    }

    private function log($title, $function, $userLog)
    {
        ActivityLogger::store([
            'model' => 'Item',
            'log_title' => $title,
            'function' => $function,
            'user_log' => $userLog,
            'owner_log' => auth()->user()->name . ' — ' . $userLog,
            'general_log' => 'User ID (' . auth()->id() . ') ' . $userLog,
            'log_icon' => 'ri-archive-drawer-line',
            'log_style' => [
                'color' => '#0d6efd',
                'backgroundColor' => '#e7f1ff',
            ],
        ]);
    }
}
