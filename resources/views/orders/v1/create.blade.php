@extends('layouts.app')
@section('content')
@include('orders.v1.partials.styles')
<div class="page-content">
    <div class="container-fluid">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <div>
                <h4 class="it-page-title mb-1">Place order</h4>
                <div class="it-page-sub">
                    <span class="it-workspace"><i class="fa-solid fa-briefcase"></i>{{ $workspace->name }}</span>
                </div>
            </div>
            <a href="{{ route('orders.index') }}" class="btn btn-light border">
                <i class="fa-solid fa-arrow-left me-1"></i>Orders
            </a>
        </div>

        <div class="ord-steps" id="orderSteps">
            <div class="ord-step is-current" data-step="1"><b>1</b>Buyer</div>
            <div class="ord-step" data-step="2"><b>2</b>Items</div>
            <div class="ord-step" data-step="3"><b>3</b>Schedule</div>
            <div class="ord-step" data-step="4"><b>4</b>Payment</div>
            <div class="ord-step" data-step="5"><b>5</b>Placed by</div>
            <div class="ord-step" data-step="6"><b>6</b>Review</div>
        </div>

        <div class="ord-card">
            <div data-panel="1">
                <label class="form-label" for="buyerSelect">Buyer</label>
                <div class="d-flex gap-2">
                    <select id="buyerSelect" class="form-select">
                        <option value="">Select a buyer</option>
                    </select>
                    <button type="button" class="btn btn-light text-nowrap" id="editBuyerButton" disabled>Edit</button>
                    <button type="button" class="btn btn-light text-nowrap js-new-buyer">New</button>
                </div>
                <div id="buyerSummary" class="ord-readonly mt-3 d-none"></div>
            </div>

            <div data-panel="2" class="d-none">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                    <label class="form-label mb-0" for="itemSearch">Items</label>
                    <button type="button" class="btn btn-light btn-sm js-new-item">Add item</button>
                </div>
                <input type="search" id="itemSearch" class="form-control mb-2" placeholder="Search by name or SKU" autocomplete="off">
                <div id="itemMatches"></div>
                <div class="ord-line mt-2"><span class="ord-strong">Items total</span><span class="ord-strong" id="orderItemsTotal">0.00</span></div>
                <div id="lineError" class="text-danger small mt-2"></div>
            </div>

            <div data-panel="3" class="d-none">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="departureAt">Departure date and time</label>
                        <input type="datetime-local" id="departureAt" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="deliveryAt">Delivery date and time</label>
                        <input type="datetime-local" id="deliveryAt" class="form-control">
                    </div>
                </div>
                <p class="text-muted small mt-2 mb-0" id="dateHint"></p>
                <div id="dateError" class="text-danger small mt-2"></div>
            </div>

            <div data-panel="4" class="d-none">
                <div id="paymentItems" class="mb-3"></div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="orderTax">Tax %</label>
                        <input type="number" id="orderTax" class="form-control" min="0" max="100" step="0.01" value="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="orderDeliveryCharge">Delivery charges %</label>
                        <input type="number" id="orderDeliveryCharge" class="form-control" min="0" max="100" step="0.01" value="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="amountReceived">Amount received</label>
                        <input type="number" id="amountReceived" class="form-control" min="0" step="0.01" placeholder="0.00">
                    </div>
                </div>
                <p class="text-muted small mt-2 mb-0">Tax and delivery charges are a percent of the items total, from 0 to 100. The amount received is applied first. The buyer's available amount covers what is still left.</p>
                <div id="paymentPreview" class="ord-readonly mt-3"></div>
            </div>

            <div data-panel="5" class="d-none">
                <p class="text-muted small">These details are taken from the signed-in account and cannot be edited.</p>
                <div class="row g-3">
                    <div class="col-md-4"><div class="text-muted small">Workspace name</div><div>{{ $placer['workspace_name'] }}</div></div>
                    <div class="col-md-4"><div class="text-muted small">Workspace number</div><div>{{ $placer['workspace_number'] ?: '—' }}</div></div>
                    <div class="col-md-4"><div class="text-muted small">Workspace email</div><div>{{ $placer['workspace_email'] ?: '—' }}</div></div>
                    <div class="col-md-4"><div class="text-muted small">Person name</div><div>{{ $placer['person_name'] }}</div></div>
                    <div class="col-md-4"><div class="text-muted small">Person email</div><div>{{ $placer['person_email'] }}</div></div>
                    <div class="col-md-4"><div class="text-muted small">Person number</div><div>{{ $placer['person_number'] ?: '—' }}</div></div>
                    <div class="col-md-4"><div class="text-muted small">Role</div><div>{{ ucfirst($placer['person_role'] ?: 'member') }}</div></div>
                </div>
            </div>

            <div data-panel="6" class="d-none">
                <div id="orderReceipt"></div>
                <div class="text-center mt-3">
                    <button type="button" class="btn btn-primary" id="placeOrderButton">Place order</button>
                    <div id="placeOrderError" class="text-danger small mt-2"></div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center gap-2 mt-4">
                <button type="button" class="btn btn-light" id="orderBack" disabled>Back</button>
                <div class="text-muted small" id="orderStepHint"></div>
                <button type="button" class="btn btn-primary" id="orderNext" disabled>Next</button>
            </div>
        </div>
    </div>
</div>
<script>
    window.orderWizard = {
        buyers: @json($buyerPayloads),
        items: @json($itemPayloads),
        placer: @json($placer),
        storeUrl: @json(route('orders.store', [], false)),
        csrf: @json(csrf_token())
    };
</script>
@include('items.v1.partials.category-modal')
@include('items.v1.partials.item-modal')
@include('items.v1.partials.catalog-script')
@include('orders.v1.partials.buyer-modal')
@include('orders.v1.partials.wizard-script')
@include('orders.v1.partials.buyer-script')
@stop
