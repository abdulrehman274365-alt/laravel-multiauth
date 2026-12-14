@extends('layouts.app')
@section('content')
@include('orders.v1.partials.styles')
<div class="page-content">
    <div class="container-fluid">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h4 class="it-page-title mb-1">Orders</h4>
                <div class="it-page-sub d-flex flex-wrap align-items-center gap-2">
                    <span class="it-workspace"><i class="fa-solid fa-briefcase"></i>{{ $workspace->name }}</span>
                    <span>Buyers, tickets, and what is still unpaid.</span>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('orders.buyers') }}" class="btn btn-light border">
                    <i class="fa-solid fa-users me-1"></i>Buyers
                </a>
                <button type="button" class="btn btn-light border js-new-buyer">
                    <i class="fa-solid fa-user-plus me-1"></i>Add buyer
                </button>
                <a href="{{ route('orders.create') }}" class="btn btn-primary">
                    <i class="fa-solid fa-receipt me-1"></i>Place order
                </a>
            </div>
        </div>

        <div class="it-panel">
            <div class="it-panel-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle js-datatable it-table w-100" data-empty="No orders yet.">
                        <thead>
                            <tr>
                                <th>Ticket</th>
                                <th>Buyer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Departure</th>
                                <th>Delivery</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td class="fw-semibold">{{ $order->ticket_number ?: '—' }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $order->company }}</div>
                                        <div class="text-muted small">{{ $order->lines->count() }} {{ $order->lines->count() === 1 ? 'item' : 'items' }}</div>
                                    </td>
                                    <td data-order="{{ $order->total_cost }}">{{ number_format($order->total_cost, 2) }}</td>
                                    <td><span class="it-pill is-{{ $order->paid_status }}">{{ ucfirst($order->paid_status) }}</span></td>
                                    <td data-order="{{ $order->departure_at->timestamp }}">{{ $order->departure_at->format('d M Y, H:i') }}</td>
                                    <td data-order="{{ $order->delivery_at->timestamp }}">{{ $order->delivery_at->format('d M Y, H:i') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('orders.show', $order->id) }}" class="it-act" title="View ticket" aria-label="View {{ $order->ticket_number }}">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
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
@include('orders.v1.partials.buyer-modal')
@include('orders.v1.partials.buyer-script')
@include('items.v1.partials.datatable-script')
@stop
