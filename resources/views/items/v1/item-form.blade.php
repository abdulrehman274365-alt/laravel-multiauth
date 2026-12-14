@extends('layouts.app')
@section('content')
@php
    use App\Models\Item;
    $editing = !empty($item);
    $value = function ($field, $default = '') use ($item, $editing) {
        $fallback = $editing ? $item->{$field} : $default;
        return old($field, $fallback);
    };
@endphp
<div class="page-content">
    <div class="container-fluid">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <div>
                <h4 class="mb-1">{{ $editing ? 'Edit item' : 'New item' }}</h4>
                <p class="text-muted mb-0 small">Set the POS price, discount, and sale amount for one unit and for wholesale.</p>
            </div>
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('items.index') }}">Items</a></li>
                <li class="breadcrumb-item active">{{ $editing ? 'Edit' : 'New' }}</li>
            </ol>
        </div>

        <form method="POST" action="{{ $editing ? route('items.update', $item->id) : route('items.store') }}">
            @csrf
            @if($categories->isEmpty())
                <div class="alert alert-warning">Create a category before adding an item.</div>
            @endif
            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="mb-3">Item</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="itemCategory">Category</label>
                                    <select name="item_category_id" id="itemCategory" class="form-select @error('item_category_id') is-invalid @enderror" required>
                                        <option value="">Select a category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ (string) $value('item_category_id', $selectedCategory) === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('item_category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="itemVendor">Vendor</label>
                                    <select name="vendor_id" id="itemVendor" class="form-select @error('vendor_id') is-invalid @enderror" required>
                                        <option value="">Select a vendor</option>
                                        @foreach($vendors as $vendor)
                                            <option value="{{ $vendor->id }}" {{ (string) $value('vendor_id') === (string) $vendor->id ? 'selected' : '' }}>{{ $vendor->company_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('vendor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="itemName">Name</label>
                                    <input type="text" name="name" id="itemName" class="form-control @error('name') is-invalid @enderror" value="{{ $value('name') }}" required maxlength="255">
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="itemSku">SKU</label>
                                    <input type="text" name="sku" id="itemSku" class="form-control @error('sku') is-invalid @enderror" value="{{ $value('sku') }}" maxlength="64">
                                    @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="itemBarcode">Barcode</label>
                                    <input type="text" name="barcode" id="itemBarcode" class="form-control @error('barcode') is-invalid @enderror" value="{{ $value('barcode') }}" maxlength="64">
                                    @error('barcode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="itemUnit">Unit</label>
                                    <select name="unit" id="itemUnit" class="form-select @error('unit') is-invalid @enderror">
                                        @foreach(Item::UNITS as $unit => $label)
                                            <option value="{{ $unit }}" {{ $value('unit', 'pcs') === $unit ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="itemDescription">Description</label>
                                    <textarea name="description" id="itemDescription" class="form-control @error('description') is-invalid @enderror" rows="3" maxlength="2000">{{ $value('description') }}</textarea>
                                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="itemStatus">Status</label>
                                    <select name="status" id="itemStatus" class="form-select">
                                        <option value="active" {{ $value('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ $value('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="mb-3">Price and discount</h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label" for="costPrice">Cost price</label>
                                    <input type="number" step="0.01" min="0" name="cost_price" id="costPrice" class="form-control @error('cost_price') is-invalid @enderror" value="{{ $value('cost_price', '0') }}" required>
                                    @error('cost_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="retailPrice">Retail price (per unit)</label>
                                    <input type="number" step="0.01" min="0" name="retail_price" id="retailPrice" class="form-control price-input @error('retail_price') is-invalid @enderror" value="{{ $value('retail_price', '0') }}" required>
                                    @error('retail_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="wholesalePrice">Wholesale price</label>
                                    <input type="number" step="0.01" min="0" name="wholesale_price" id="wholesalePrice" class="form-control price-input @error('wholesale_price') is-invalid @enderror" value="{{ $value('wholesale_price', '0') }}" required>
                                    @error('wholesale_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label" for="discountType">Per-unit discount</label>
                                    <select name="discount_type" id="discountType" class="form-select price-input">
                                        <option value="none" {{ $value('discount_type', 'none') === 'none' ? 'selected' : '' }}>None</option>
                                        <option value="percent" {{ $value('discount_type') === 'percent' ? 'selected' : '' }}>Percent</option>
                                        <option value="fixed" {{ $value('discount_type') === 'fixed' ? 'selected' : '' }}>Fixed amount</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label" for="discountValue">Discount value</label>
                                    <input type="number" step="0.01" min="0" name="discount_value" id="discountValue" class="form-control price-input @error('discount_value') is-invalid @enderror" value="{{ $value('discount_value', '0') }}" required>
                                    @error('discount_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label" for="wholesaleDiscountType">Wholesale discount</label>
                                    <select name="wholesale_discount_type" id="wholesaleDiscountType" class="form-select price-input">
                                        <option value="none" {{ $value('wholesale_discount_type', 'none') === 'none' ? 'selected' : '' }}>None</option>
                                        <option value="percent" {{ $value('wholesale_discount_type') === 'percent' ? 'selected' : '' }}>Percent</option>
                                        <option value="fixed" {{ $value('wholesale_discount_type') === 'fixed' ? 'selected' : '' }}>Fixed amount</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label" for="wholesaleDiscountValue">Wholesale value</label>
                                    <input type="number" step="0.01" min="0" name="wholesale_discount_value" id="wholesaleDiscountValue" class="form-control price-input @error('wholesale_discount_value') is-invalid @enderror" value="{{ $value('wholesale_discount_value', '0') }}" required>
                                    @error('wholesale_discount_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Tax and stock</h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label" for="taxRate">Tax rate %</label>
                                    <input type="number" step="0.01" min="0" max="100" name="tax_rate" id="taxRate" class="form-control price-input @error('tax_rate') is-invalid @enderror" value="{{ $value('tax_rate', '0') }}" required>
                                    @error('tax_rate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="stockQty">Stock quantity</label>
                                    <input type="number" step="0.001" min="0" name="stock_qty" id="stockQty" class="form-control @error('stock_qty') is-invalid @enderror" value="{{ $value('stock_qty', '0') }}" required>
                                    @error('stock_qty')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="lowStock">Low stock alert</label>
                                    <input type="number" step="0.001" min="0" name="low_stock" id="lowStock" class="form-control @error('low_stock') is-invalid @enderror" value="{{ $value('low_stock', '0') }}" required>
                                    @error('low_stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input price-input" type="checkbox" name="tax_inclusive" id="taxInclusive" value="1" {{ (old('_token') ? old('tax_inclusive') : ($editing && $item->tax_inclusive)) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="taxInclusive">Tax is already included in the sale amount</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="track_stock" id="trackStock" value="1" {{ (old('_token') ? old('track_stock') : (!$editing || $item->track_stock)) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="trackStock">Track stock for this item</label>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" class="btn btn-primary">{{ $editing ? 'Save item' : 'Create item' }}</button>
                                <a href="{{ $editing ? route('items.show', $item->id) : route('items.index') }}" class="btn btn-light">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Sale amount</h5>
                            <div class="mb-3">
                                <div class="text-muted small">Per unit</div>
                                <div class="fs-4 fw-semibold" id="retailSale">0.00</div>
                                <div class="small text-muted" id="retailDue"></div>
                            </div>
                            <div>
                                <div class="text-muted small">Wholesale</div>
                                <div class="fs-4 fw-semibold" id="wholesaleSale">0.00</div>
                                <div class="small text-muted" id="wholesaleDue"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
    function money(value) {
        return (Math.round(value * 100) / 100).toFixed(2);
    }
    function saleAmount(price, type, discount) {
        price = Math.max(0, Number(price) || 0);
        discount = Math.max(0, Number(discount) || 0);
        if (type === 'percent') {
            return Math.max(0, price - (price * Math.min(100, discount) / 100));
        }
        if (type === 'fixed') {
            return Math.max(0, price - discount);
        }
        return price;
    }
    function paintSale() {
        const tax = Math.max(0, Number(document.getElementById('taxRate').value) || 0);
        const included = document.getElementById('taxInclusive').checked;
        const retail = saleAmount(
            document.getElementById('retailPrice').value,
            document.getElementById('discountType').value,
            document.getElementById('discountValue').value
        );
        const wholesale = saleAmount(
            document.getElementById('wholesalePrice').value,
            document.getElementById('wholesaleDiscountType').value,
            document.getElementById('wholesaleDiscountValue').value
        );
        document.getElementById('retailSale').textContent = money(retail);
        document.getElementById('wholesaleSale').textContent = money(wholesale);
        const due = function (amount) {
            if (included || tax <= 0) {
                return 'Amount due ' + money(amount) + (included ? ' (tax included)' : '');
            }
            return 'Amount due ' + money(amount + (amount * tax / 100)) + ' after tax';
        };
        document.getElementById('retailDue').textContent = due(retail);
        document.getElementById('wholesaleDue').textContent = due(wholesale);
    }
    document.querySelectorAll('.price-input').forEach(function (input) {
        input.addEventListener('input', paintSale);
        input.addEventListener('change', paintSale);
    });
    paintSale();
</script>
@stop
