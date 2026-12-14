@extends('layouts.app')
@section('content')
@php
    $retailSale = $item->retailSaleAmount();
    $wholesaleSale = $item->wholesaleSaleAmount();
    $discountText = function ($type, $value) {
        if ($type === 'percent') {
            return rtrim(rtrim(number_format($value, 2), '0'), '.') . '%';
        }
        if ($type === 'fixed') {
            return number_format($value, 2);
        }
        return 'None';
    };
@endphp
<div class="page-content">
    <div class="container-fluid">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <div>
                <h4 class="mb-1">{{ $item->name }}</h4>
                <p class="text-muted mb-0 small">
                    <a href="{{ route('items.categories.show', $item->item_category_id) }}">{{ optional($item->category)->name ?: 'Category' }}</a>
                    · {{ $item->unitLabel() }}
                    · <span class="badge {{ $item->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($item->status) }}</span>
                </p>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-primary js-edit-item" data-id="{{ $item->id }}">Edit</button>
                <button type="button" class="btn btn-outline-danger js-delete"
                    data-url="{{ route('items.delete', $item->id) }}"
                    data-name="{{ $item->name }}">Delete</button>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-muted small">Sale amount per unit</div>
                        <div class="display-6 fw-semibold">{{ number_format($retailSale, 2) }}</div>
                        <div class="text-muted">List {{ number_format($item->retail_price, 2) }} · discount {{ $discountText($item->discount_type, $item->discount_value) }}</div>
                        <div class="mt-2">Amount due {{ number_format($item->amountDue($retailSale), 2) }}{{ $item->tax_inclusive ? ' (tax included)' : '' }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-muted small">Wholesale sale amount</div>
                        <div class="display-6 fw-semibold">{{ number_format($wholesaleSale, 2) }}</div>
                        <div class="text-muted">List {{ number_format($item->wholesale_price, 2) }} · discount {{ $discountText($item->wholesale_discount_type, $item->wholesale_discount_value) }}</div>
                        <div class="mt-2">Amount due {{ number_format($item->amountDue($wholesaleSale), 2) }}{{ $item->tax_inclusive ? ' (tax included)' : '' }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if($item->photos->isNotEmpty())
            <div class="d-flex flex-wrap gap-2 mb-3">
                @foreach($item->photos as $photo)
                    <a href="{{ asset($photo->path) }}" target="_blank" rel="noopener">
                        <img src="{{ asset($photo->path) }}" alt="{{ $item->name }}" width="96" height="96" class="rounded border" style="object-fit:cover">
                    </a>
                @endforeach
            </div>
        @endif

        <div class="row g-3">
            <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4"><div class="text-muted small">Vendor</div><div>{{ optional($item->vendor)->company_name ?: '—' }}</div></div>
                    <div class="col-md-4"><div class="text-muted small">SKU</div><div>{{ $item->sku ?: '—' }}</div></div>
                    <div class="col-md-4"><div class="text-muted small">Barcode</div><div>{{ $item->barcode ?: '—' }}</div></div>
                    <div class="col-md-4"><div class="text-muted small">Cost price</div><div>{{ number_format($item->cost_price, 2) }}</div></div>
                    <div class="col-md-4"><div class="text-muted small">Tax</div><div>{{ rtrim(rtrim(number_format($item->tax_rate, 2), '0'), '.') }}% {{ $item->tax_inclusive ? 'included' : 'added at sale' }}</div></div>
                    <div class="col-md-4">
                        <div class="text-muted small">Stock</div>
                        <div class="{{ $item->isLowStock() ? 'text-danger fw-semibold' : '' }}">
                            {{ $item->track_stock ? rtrim(rtrim(number_format($item->stock_qty, 3), '0'), '.') : 'Not tracked' }}
                        </div>
                    </div>
                    <div class="col-md-4"><div class="text-muted small">Low stock alert</div><div>{{ $item->track_stock ? rtrim(rtrim(number_format($item->low_stock, 3), '0'), '.') : '—' }}</div></div>
                    <div class="col-12"><div class="text-muted small">Description</div><div>{{ $item->description ?: '—' }}</div></div>
                </div>
            </div>
        </div>
            </div>
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="text-muted small mb-2">Item QR code</div>
                        <img src="{{ asset($item->qrRelativePath()) }}?v={{ @filemtime(public_path($item->qrRelativePath())) }}" alt="QR code for {{ $item->name }}" width="180" height="180">
                        <div class="fw-semibold mt-2">{{ $item->name }}</div>
                        <div class="small text-muted">{{ optional($item->category)->name ?: 'Uncategorized' }}</div>
                        <div class="small">{{ number_format($item->retailSaleAmount(), 2) }}</div>
                        <div class="small text-muted mt-2 text-break">{{ $item->qrPayload() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('items.v1.partials.category-modal')
@include('items.v1.partials.item-modal')
@php $payloadItems = collect([$item]); @endphp
@include('items.v1.partials.item-payloads', ['payloadItems' => $payloadItems])
@include('items.v1.partials.catalog-script')
@include('items.v1.partials.delete-script')
@stop
