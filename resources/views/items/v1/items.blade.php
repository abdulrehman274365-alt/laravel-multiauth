@extends('layouts.app')
@section('content')
<style>
    /* ---------- Header ---------- */
    .it-page-title { font-weight: 700; letter-spacing: -.01em; }
    .it-page-sub   { color: var(--bs-secondary-color); font-size: .875rem; }
    .it-workspace  {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 2px 10px; border-radius: 999px;
        background: var(--bs-tertiary-bg); border: 1px solid var(--bs-border-color);
        font-size: .78rem; font-weight: 600; color: var(--bs-body-color);
    }

    /* ---------- Summary strip ---------- */
    .it-summary {
        display: grid; gap: 14px; margin-bottom: 18px;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
    }
    .it-sum {
        display: flex; align-items: center; gap: 12px;
        background: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 14px; padding: 14px 16px;
    }
    .it-sum-icon {
        flex: 0 0 40px; width: 40px; height: 40px; border-radius: 10px;
        display: grid; place-items: center; font-size: 1rem;
    }
    .it-sum-icon.is-primary { background: rgba(var(--bs-primary-rgb), .1);  color: var(--bs-primary); }
    .it-sum-icon.is-success { background: rgba(var(--bs-success-rgb), .12); color: var(--bs-success); }
    .it-sum-icon.is-danger  { background: rgba(var(--bs-danger-rgb), .1);   color: var(--bs-danger); }
    .it-sum b    { display: block; font-size: 1.35rem; line-height: 1.1; color: var(--bs-emphasis-color); }
    .it-sum span { font-size: .8rem; color: var(--bs-secondary-color); }

    /* ---------- Filters ---------- */
    .it-filters {
        display: flex; flex-wrap: wrap; gap: 10px; align-items: center;
        margin-bottom: 18px;
    }
    .it-filters .form-select {
        width: auto; min-width: 200px; height: 42px; border-radius: 9px;
        background-color: var(--bs-tertiary-bg); border-color: transparent;
    }
    .it-filters .form-select:focus {
        background-color: var(--bs-body-bg); border-color: var(--bs-primary);
        box-shadow: 0 0 0 .2rem rgba(var(--bs-primary-rgb), .15);
    }

    /* ---------- Table card ---------- */
    .it-panel {
        background: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 14px; overflow: hidden;
    }
    .it-panel-body { padding: 16px 18px 8px; }

    .it-table { margin-bottom: 0; }
    .it-table thead th {
        background: var(--bs-tertiary-bg);
        color: var(--bs-secondary-color);
        font-size: .78rem; font-weight: 600; white-space: nowrap;
        border-bottom: 1px solid var(--bs-border-color);
        padding: 11px 14px;
    }
    .it-table tbody td { padding: 13px 14px; border-color: var(--bs-border-color); vertical-align: middle; }
    .it-table tbody tr:last-child td { border-bottom: 0; }
    .it-table.table-hover > tbody > tr:hover > * { --bs-table-bg-state: rgba(var(--bs-primary-rgb), .04); }

    /* Item cell */
    .it-thumb {
        flex: 0 0 42px; width: 42px; height: 42px; border-radius: 10px;
        border: 1px solid var(--bs-border-color); object-fit: cover;
    }
    .it-thumb-ph {
        display: grid; place-items: center;
        background: var(--bs-tertiary-bg); color: var(--bs-secondary-color); font-size: .95rem;
    }
    .it-item-name {
        font-weight: 600; color: var(--bs-emphasis-color); text-decoration: none;
        display: block; max-width: 260px;
        overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }
    .it-item-name:hover { color: var(--bs-primary); }
    .it-item-unit { font-size: .78rem; color: var(--bs-secondary-color); }

    .it-cat {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 3px 10px; border-radius: 8px; font-size: .8rem; font-weight: 500;
        background: var(--bs-tertiary-bg); color: var(--bs-body-color); text-decoration: none;
    }
    .it-cat:hover { color: var(--bs-primary); }
    .it-sku { font-family: var(--bs-font-monospace); font-size: .8rem; color: var(--bs-secondary-color); }
    .it-price { font-variant-numeric: tabular-nums; font-weight: 600; color: var(--bs-emphasis-color); white-space: nowrap; }

    /* Pills */
    .it-pill {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 3px 10px; border-radius: 999px; font-size: .76rem; font-weight: 600; white-space: nowrap;
    }
    .it-pill::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
    .it-pill.is-active   { background: rgba(var(--bs-success-rgb), .12); color: var(--bs-success); }
    .it-pill.is-inactive { background: var(--bs-tertiary-bg); color: var(--bs-secondary-color); }
    .it-pill.is-low      { background: rgba(var(--bs-danger-rgb), .1); color: var(--bs-danger); }
    .it-stock { font-variant-numeric: tabular-nums; font-weight: 600; color: var(--bs-emphasis-color); }
    .it-stock.is-low { color: var(--bs-danger); }

    /* Row actions */
    .it-row-actions { display: inline-flex; gap: 4px; }
    .it-act {
        width: 34px; height: 34px; border-radius: 9px; padding: 0;
        display: inline-grid; place-items: center;
        border: 1px solid transparent; background: transparent;
        color: var(--bs-secondary-color); text-decoration: none; font-size: .88rem;
    }
    .it-act:hover { background: var(--bs-tertiary-bg); color: var(--bs-emphasis-color); }
    .it-act.is-danger:hover { background: rgba(var(--bs-danger-rgb), .1); color: var(--bs-danger); }

    /* DataTables polish (v1 and v2 class names) */
    .it-panel .dataTables_wrapper .row,
    .it-panel .dt-container .row { margin-bottom: 12px; }
    .it-panel .dataTables_filter input,
    .it-panel .dt-search input,
    .it-panel .dataTables_length select,
    .it-panel .dt-length select {
        border: 1px solid var(--bs-border-color); border-radius: 9px;
        background-color: var(--bs-tertiary-bg); padding: 6px 12px; height: 38px;
    }
    .it-panel .dataTables_info, .it-panel .dt-info { font-size: .82rem; color: var(--bs-secondary-color); }
    .it-panel .pagination { margin-bottom: 8px; }

    @media (max-width: 575.98px) {
        .it-head-actions { width: 100%; }
        .it-head-actions .btn { flex: 1 1 0; }
    }
</style>

<div class="page-content">
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h4 class="it-page-title mb-1">All items</h4>
                <div class="it-page-sub d-flex flex-wrap align-items-center gap-2">
                    <span class="it-workspace"><i class="fa-solid fa-briefcase"></i>{{ $workspace->name }}</span>
                    <span>Every item in this workspace.</span>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 it-head-actions">
                <a href="{{ route('items.index') }}" class="btn btn-light border">
                    <i class="fa-solid fa-arrow-left me-1"></i>Back
                </a>
                <button type="button" class="btn btn-primary js-new-item">
                    <i class="fa-solid fa-plus me-1"></i>New item
                </button>
            </div>
        </div>

        {{-- Summary (read-only counts, safe to remove) --}}
        <div class="it-summary">
            <div class="it-sum">
                <div class="it-sum-icon is-primary"><i class="fa-solid fa-boxes-stacked"></i></div>
                <div><b>{{ $items->count() }}</b><span>{{ $items->count() === 1 ? 'Item' : 'Items' }}</span></div>
            </div>
            <div class="it-sum">
                <div class="it-sum-icon is-success"><i class="fa-solid fa-circle-check"></i></div>
                <div><b>{{ $items->where('status', 'active')->count() }}</b><span>Active</span></div>
            </div>
            <div class="it-sum">
                <div class="it-sum-icon is-danger"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div><b>{{ $items->filter(fn ($i) => $i->track_stock && $i->isLowStock())->count() }}</b><span>Low stock</span></div>
            </div>
        </div>

        <div class="it-filters">
            <select id="itemCategoryFilter" class="form-select" aria-label="Category">
                <option value="">All categories</option>
                @foreach($categoryOptions as $option)
                    <option value="{{ $option->name }}">{{ $option->name }}</option>
                @endforeach
            </select>
            <select id="itemStockFilter" class="form-select" aria-label="Stock">
                <option value="">All stock</option>
                <option value="low">Low stock</option>
            </select>
        </div>

        {{-- Table --}}
        <div class="it-panel">
            <div class="it-panel-body">
                <div class="table-responsive">
                    <table id="allItemsTable" class="table table-hover align-middle js-datatable it-table w-100" data-empty="No items yet.">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Category</th>
                                <th>Vendor</th>
                                <th>SKU</th>
                                <th>Per unit sale</th>
                                <th>Wholesale sale</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            @if($item->photos->isNotEmpty())
                                                <img src="{{ asset($item->photos->first()->path) }}" alt="" width="42" height="42" class="it-thumb">
                                            @else
                                                <div class="it-thumb it-thumb-ph"><i class="fa-regular fa-image"></i></div>
                                            @endif
                                            <div class="min-w-0">
                                                <a href="{{ route('items.show', $item->id) }}" class="it-item-name" title="{{ $item->name }}">{{ $item->name }}</a>
                                                <div class="it-item-unit">{{ $item->unitLabel() }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($item->category)
                                            <a href="{{ route('items.categories.show', $item->category->id) }}" class="it-cat">
                                                <i class="fa-solid fa-folder"></i>{{ $item->category->name }}
                                            </a>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>{{ optional($item->vendor)->company_name ?: '—' }}</td>
                                    <td>
                                        @if($item->sku)
                                            <span class="it-sku">{{ $item->sku }}</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td data-order="{{ $item->retailSaleAmount() }}"><span class="it-price">{{ number_format($item->retailSaleAmount(), 2) }}</span></td>
                                    <td data-order="{{ $item->wholesaleSaleAmount() }}"><span class="it-price">{{ number_format($item->wholesaleSaleAmount(), 2) }}</span></td>
                                    <td data-order="{{ $item->track_stock ? $item->stock_qty : -1 }}">
                                        @if($item->track_stock)
                                            <div class="it-stock {{ $item->isLowStock() ? 'is-low' : '' }}">{{ rtrim(rtrim(number_format($item->stock_qty, 3), '0'), '.') }}</div>
                                            @if($item->isLowStock())
                                                <span class="it-pill is-low mt-1">Low stock</span>
                                            @endif
                                        @else
                                            <span class="text-muted small">Not tracked</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="it-pill {{ $item->status === 'active' ? 'is-active' : 'is-inactive' }}">{{ ucfirst($item->status) }}</span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <div class="it-row-actions">
                                            <a href="{{ route('items.show', $item->id) }}" class="it-act" title="View" aria-label="View {{ $item->name }}">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            <button type="button" class="it-act js-edit-item" data-id="{{ $item->id }}" title="Edit" aria-label="Edit {{ $item->name }}">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            <button type="button" class="it-act is-danger js-delete"
                                                data-url="{{ route('items.delete', $item->id) }}?redirect={{ urlencode(request()->fullUrl()) }}"
                                                data-name="{{ $item->name }}"
                                                title="Delete" aria-label="Delete {{ $item->name }}">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@include('items.v1.partials.category-modal')
@include('items.v1.partials.item-modal')
@include('items.v1.partials.item-payloads', ['payloadItems' => $items])
@include('items.v1.partials.catalog-script')
@include('items.v1.partials.datatable-script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tableNode = document.getElementById('allItemsTable');
        const categoryFilter = document.getElementById('itemCategoryFilter');
        const stockFilter = document.getElementById('itemStockFilter');
        if (!tableNode || !categoryFilter || !stockFilter || !window.jQuery || !jQuery.fn.DataTable.isDataTable(tableNode)) {
            return;
        }
        const table = jQuery(tableNode).DataTable();

        function escapeRegex(value) {
            return value.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        function applyItemFilters() {
            const category = categoryFilter.value;
            const categorySearch = category === '' ? '' : '^\\s*' + escapeRegex(category) + '\\s*$';
            table.column(1).search(categorySearch, true, false);
            table.column(6).search(stockFilter.value === 'low' ? 'Low stock' : '');
            table.draw();
        }

        categoryFilter.addEventListener('change', applyItemFilters);
        stockFilter.addEventListener('change', applyItemFilters);
    });
</script>
@include('items.v1.partials.delete-script')
@stop