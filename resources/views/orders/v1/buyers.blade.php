@extends('layouts.app')
@section('content')
@include('orders.v1.partials.styles')
<div class="page-content">
    <div class="container-fluid">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h4 class="it-page-title mb-1">Buyers</h4>
                <div class="it-page-sub d-flex flex-wrap align-items-center gap-2">
                    <span class="it-workspace"><i class="fa-solid fa-briefcase"></i>{{ $workspace->name }}</span>
                    <span>Enable a buyer to use them on a new order.</span>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('orders.index') }}" class="btn btn-light border">
                    <i class="fa-solid fa-arrow-left me-1"></i>Orders
                </a>
                <button type="button" class="btn btn-primary js-new-buyer">
                    <i class="fa-solid fa-user-plus me-1"></i>Add buyer
                </button>
            </div>
        </div>

        <div class="it-panel">
            <div class="it-panel-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle js-datatable it-table w-100" data-empty="No buyers yet.">
                        <thead>
                            <tr>
                                <th>Company</th>
                                <th>Contact</th>
                                <th>Contact person</th>
                                <th>Source</th>
                                <th>Available</th>
                                <th>Paid</th>
                                <th>Pending</th>
                                <th>Orders</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($buyers as $buyer)
                                <tr>
                                    <td class="fw-semibold">{{ $buyer->company }}</td>
                                    <td>
                                        <div>{{ $buyer->email }}</div>
                                        <div class="text-muted small">{{ $buyer->number }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $buyer->contact_person_name }}</div>
                                        <div class="text-muted small">{{ $buyer->contact_person_email }}</div>
                                    </td>
                                    <td>{{ $buyer->source }}</td>
                                    <td data-order="{{ $buyer->available_amount }}">{{ number_format($buyer->available_amount, 2) }}</td>
                                    <td data-order="{{ $buyer->paid_amount }}">{{ number_format($buyer->paid_amount, 2) }}</td>
                                    <td data-order="{{ $buyer->pending_amount }}">{{ number_format($buyer->pending_amount, 2) }}</td>
                                    <td data-order="{{ $buyer->orders_count }}">{{ $buyer->orders_count }}</td>
                                    <td>
                                        <span class="it-pill {{ $buyer->status === 'active' ? 'is-paid' : 'is-unpaid' }}" data-status-label="{{ $buyer->id }}">
                                            {{ $buyer->status === 'active' ? 'Enabled' : 'Disabled' }}
                                        </span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <button type="button" class="btn btn-sm btn-light border js-edit-buyer" data-id="{{ $buyer->id }}">Edit</button>
                                        <button type="button"
                                            class="btn btn-sm btn-light border js-toggle-buyer"
                                            data-url="{{ route('orders.buyers.status', $buyer->id) }}"
                                            data-id="{{ $buyer->id }}"
                                            data-status="{{ $buyer->status }}">
                                            {{ $buyer->status === 'active' ? 'Disable' : 'Enable' }}
                                        </button>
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
    $buyerPayloads = [];
    foreach ($buyers as $buyer) {
        $buyerPayloads['buyer-' . $buyer->id] = $buyer->formPayload();
    }
@endphp
<script>
    window.buyerPayloads = @json($buyerPayloads);
</script>
@include('orders.v1.partials.buyer-modal')
@include('orders.v1.partials.buyer-script')
@include('items.v1.partials.datatable-script')
<script>
    const buyerStatusCsrf = "{{ csrf_token() }}";
    document.addEventListener('click', function (event) {
        const button = event.target.closest('.js-toggle-buyer');
        if (!button) {
            return;
        }
        button.disabled = true;
        fetch(button.getAttribute('data-url'), {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': buyerStatusCsrf
            }
        }).then(function (response) {
            return response.json().then(function (body) {
                return { ok: response.ok, body: body };
            });
        }).then(function (result) {
            if (!result.ok) {
                toastr.error((result.body && result.body.message) || 'Could not update this buyer.', 'Buyer');
                return;
            }
            const enabled = result.body.buyer_status === 'active';
            button.setAttribute('data-status', result.body.buyer_status);
            button.textContent = enabled ? 'Disable' : 'Enable';
            const label = document.querySelector('[data-status-label="' + button.getAttribute('data-id') + '"]');
            if (label) {
                label.textContent = enabled ? 'Enabled' : 'Disabled';
                label.classList.toggle('is-paid', enabled);
                label.classList.toggle('is-unpaid', !enabled);
            }
            toastr.success(result.body.message || 'Buyer updated.', 'Buyer');
        }).catch(function () {
            toastr.error('Could not update this buyer.', 'Buyer');
        }).finally(function () {
            button.disabled = false;
        });
    });
</script>
@stop
