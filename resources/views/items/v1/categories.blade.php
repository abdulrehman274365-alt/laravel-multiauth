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
    .it-sum-icon.is-muted   { background: var(--bs-tertiary-bg); color: var(--bs-secondary-color); }
    .it-sum b    { display: block; font-size: 1.35rem; line-height: 1.1; color: var(--bs-emphasis-color); }
    .it-sum span { font-size: .8rem; color: var(--bs-secondary-color); }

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

    /* Category cell */
    .it-icon {
        flex: 0 0 40px; width: 40px; height: 40px;
        display: grid; place-items: center;
        border-radius: 10px; font-size: 1rem;
        background: rgba(var(--bs-primary-rgb), .1); color: var(--bs-primary);
    }
    .it-cat-name {
        display: block; max-width: 260px;
        font-weight: 600; color: var(--bs-emphasis-color); text-decoration: none;
        overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }
    .it-cat-name:hover { color: var(--bs-primary); }
    .it-desc {
        max-width: 420px; font-size: .86rem; line-height: 1.45;
        color: var(--bs-secondary-color);
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
        overflow: hidden; overflow-wrap: anywhere;
    }

    /* Items count */
    .it-count {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 3px 10px; border-radius: 8px; white-space: nowrap;
        background: var(--bs-tertiary-bg); color: var(--bs-body-color);
        font-size: .82rem; font-weight: 600; font-variant-numeric: tabular-nums;
    }
    .it-count i { color: var(--bs-secondary-color); font-size: .75rem; }

    /* Status pill */
    .it-pill {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 3px 10px; border-radius: 999px; font-size: .76rem; font-weight: 600; white-space: nowrap;
    }
    .it-pill::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
    .it-pill.is-active   { background: rgba(var(--bs-success-rgb), .12); color: var(--bs-success); }
    .it-pill.is-inactive { background: var(--bs-tertiary-bg); color: var(--bs-secondary-color); }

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
                <h4 class="it-page-title mb-1">All categories</h4>
                <div class="it-page-sub d-flex flex-wrap align-items-center gap-2">
                    <span class="it-workspace"><i class="fa-solid fa-briefcase"></i>{{ $workspace->name }}</span>
                    <span>Every category in this workspace.</span>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 it-head-actions">
                <a href="{{ route('items.index') }}" class="btn btn-light border">
                    <i class="fa-solid fa-arrow-left me-1"></i>Back
                </a>
                <button type="button" class="btn btn-primary js-new-category">
                    <i class="fa-solid fa-folder-plus me-1"></i>New category
                </button>
            </div>
        </div>

        {{-- Summary (read-only counts, safe to remove) --}}
        <div class="it-summary">
            <div class="it-sum">
                <div class="it-sum-icon is-primary"><i class="fa-solid fa-folder-tree"></i></div>
                <div><b>{{ $categories->count() }}</b><span>{{ $categories->count() === 1 ? 'Category' : 'Categories' }}</span></div>
            </div>
            <div class="it-sum">
                <div class="it-sum-icon is-success"><i class="fa-solid fa-circle-check"></i></div>
                <div><b>{{ $categories->where('status', 'active')->count() }}</b><span>Active</span></div>
            </div>
            <div class="it-sum">
                <div class="it-sum-icon is-muted"><i class="fa-solid fa-boxes-stacked"></i></div>
                <div><b>{{ $categories->sum('items_count') }}</b><span>Total items</span></div>
            </div>
        </div>

        {{-- Table --}}
        <div class="it-panel">
            <div class="it-panel-body">
                <div class="table-responsive">
                    <table id="allCategoriesTable" class="table table-hover align-middle js-datatable it-table w-100" data-empty="No categories yet.">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Items</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="it-icon"><i class="fa-solid fa-folder"></i></div>
                                            <a href="{{ route('items.categories.show', $category->id) }}" class="it-cat-name" title="{{ $category->name }}">{{ $category->name }}</a>
                                        </div>
                                    </td>
                                    <td>
                                        @if($category->description)
                                            <div class="it-desc" title="{{ $category->description }}">{{ $category->description }}</div>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td data-order="{{ $category->items_count }}">
                                        <span class="it-count"><i class="fa-solid fa-box"></i>{{ $category->items_count }}</span>
                                    </td>
                                    <td>
                                        <span class="it-pill {{ $category->status === 'active' ? 'is-active' : 'is-inactive' }}">{{ ucfirst($category->status) }}</span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <div class="it-row-actions">
                                            <a href="{{ route('items.categories.show', $category->id) }}" class="it-act" title="View items" aria-label="View items in {{ $category->name }}">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            <button type="button" class="it-act js-edit-category"
                                                data-id="{{ $category->id }}"
                                                data-name="{{ $category->name }}"
                                                data-description="{{ $category->description }}"
                                                data-status="{{ $category->status }}"
                                                title="Edit" aria-label="Edit {{ $category->name }}">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            <button type="button" class="it-act is-danger js-delete"
                                                data-url="{{ route('items.categories.delete', $category->id) }}?redirect={{ urlencode(request()->fullUrl()) }}"
                                                data-name="{{ $category->name }}"
                                                data-note="Items in this category will be removed too."
                                                title="Delete" aria-label="Delete {{ $category->name }}">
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
@include('items.v1.partials.catalog-script')
@include('items.v1.partials.datatable-script')
@include('items.v1.partials.delete-script')
@stop