@extends('layouts.app')
@section('content')
<style>
    .it-page-title { font-weight: 700; letter-spacing: -.01em; }
    .it-page-sub   { color: var(--bs-secondary-color); font-size: .875rem; }
    .it-workspace  {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 2px 10px; border-radius: 999px;
        background: var(--bs-tertiary-bg); border: 1px solid var(--bs-border-color);
        font-size: .78rem; font-weight: 600; color: var(--bs-body-color);
    }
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
    .it-sum b    { display: block; font-size: 1.35rem; line-height: 1.1; color: var(--bs-emphasis-color); }
    .it-sum span { font-size: .8rem; color: var(--bs-secondary-color); }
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
    .it-icon {
        flex: 0 0 40px; width: 40px; height: 40px;
        display: grid; place-items: center;
        border-radius: 10px; font-size: 1rem;
        background: rgba(var(--bs-primary-rgb), .1); color: var(--bs-primary);
    }
    .it-vendor-name {
        display: block; max-width: 240px;
        font-weight: 600; color: var(--bs-emphasis-color);
        overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }
    .it-sub { font-size: .8rem; color: var(--bs-secondary-color); }
    .it-count {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 3px 10px; border-radius: 8px; white-space: nowrap;
        background: var(--bs-tertiary-bg); color: var(--bs-body-color);
        font-size: .82rem; font-weight: 600; font-variant-numeric: tabular-nums;
    }
    .it-row-actions { display: inline-flex; gap: 4px; }
    .it-act {
        width: 34px; height: 34px; border-radius: 9px; padding: 0;
        display: inline-grid; place-items: center;
        border: 1px solid transparent; background: transparent;
        color: var(--bs-secondary-color); text-decoration: none; font-size: .88rem;
    }
    .it-act:hover { background: var(--bs-tertiary-bg); color: var(--bs-emphasis-color); }
    .it-act.is-danger:hover { background: rgba(var(--bs-danger-rgb), .1); color: var(--bs-danger); }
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
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h4 class="it-page-title mb-1">Vendors</h4>
                <div class="it-page-sub d-flex flex-wrap align-items-center gap-2">
                    <span class="it-workspace"><i class="fa-solid fa-briefcase"></i>{{ $workspace->name }}</span>
                    <span>Suppliers used when you add an item.</span>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 it-head-actions">
                <a href="{{ route('items.index') }}" class="btn btn-light border">
                    <i class="fa-solid fa-arrow-left me-1"></i>Back
                </a>
                <button type="button" class="btn btn-primary js-new-vendor">
                    <i class="fa-solid fa-truck-field me-1"></i>New vendor
                </button>
            </div>
        </div>

        <div class="it-summary">
            <div class="it-sum">
                <div class="it-sum-icon is-primary"><i class="fa-solid fa-truck-field"></i></div>
                <div><b>{{ $vendors->count() }}</b><span>{{ $vendors->count() === 1 ? 'Vendor' : 'Vendors' }}</span></div>
            </div>
            <div class="it-sum">
                <div class="it-sum-icon is-success"><i class="fa-solid fa-boxes-stacked"></i></div>
                <div><b>{{ $vendors->sum('items_count') }}</b><span>Items supplied</span></div>
            </div>
        </div>

        <div class="it-panel">
            <div class="it-panel-body">
                <div class="table-responsive">
                    <table id="allVendorsTable" class="table table-hover align-middle js-datatable it-table w-100" data-empty="No vendors yet.">
                        <thead>
                            <tr>
                                <th>Company</th>
                                <th>Contact</th>
                                <th>Contact person</th>
                                <th>Source</th>
                                <th>Items</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($vendors as $vendor)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="it-icon"><i class="fa-solid fa-building"></i></div>
                                            <span class="it-vendor-name" title="{{ $vendor->company_name }}">{{ $vendor->company_name }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>{{ $vendor->contact_email }}</div>
                                        <div class="it-sub">{{ $vendor->contact_no }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $vendor->contact_person_name }}</div>
                                        <div class="it-sub">{{ $vendor->contact_person_email }}</div>
                                    </td>
                                    <td>{{ $vendor->contact_source }}</td>
                                    <td data-order="{{ $vendor->items_count }}">
                                        <span class="it-count"><i class="fa-solid fa-box"></i>{{ $vendor->items_count }}</span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <div class="it-row-actions">
                                            <button type="button" class="it-act js-view-vendor" data-id="{{ $vendor->id }}" title="View" aria-label="View {{ $vendor->company_name }}">
                                                <i class="fa-solid fa-eye"></i>
                                            </button>
                                            <button type="button" class="it-act js-edit-vendor" data-id="{{ $vendor->id }}" title="Edit" aria-label="Edit {{ $vendor->company_name }}">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            <button type="button" class="it-act is-danger js-delete"
                                                data-url="{{ route('items.vendors.delete', $vendor->id) }}?redirect={{ urlencode(request()->fullUrl()) }}"
                                                data-name="{{ $vendor->company_name }}"
                                                data-note="Items that use this vendor must be reassigned first."
                                                title="Delete" aria-label="Delete {{ $vendor->company_name }}">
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
@php
    $vendorPayloads = [];
    foreach ($vendors as $vendor) {
        $vendorPayloads['vendor-' . $vendor->id] = array_merge($vendor->formPayload(), [
            'items_count' => $vendor->items_count,
        ]);
    }
@endphp
<script>
    window.vendorPayloads = @json($vendorPayloads);
</script>
@include('items.v1.partials.vendor-modal')
@include('items.v1.partials.vendor-view-modal')
@include('items.v1.partials.vendor-script')
@include('items.v1.partials.datatable-script')
@include('items.v1.partials.delete-script')
@stop
