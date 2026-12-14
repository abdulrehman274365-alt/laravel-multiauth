@extends('layouts.app')
@section('content')
@include('orders.v1.partials.styles')
<div class="page-content">
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <a href="{{ route('orders.index') }}" class="btn btn-light border">
                <i class="fa-solid fa-arrow-left me-1"></i>Orders
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('orders.receipt', $order->id) }}" class="btn btn-light border">
                    <i class="fa-solid fa-file-pdf me-1"></i>Download PDF
                </a>
                <a href="{{ route('orders.create') }}" class="btn btn-primary">Place another order</a>
            </div>
        </div>

        @if($placed)
            <div class="ord-success">
                <div class="ord-success-mark"><i class="fa-solid fa-check"></i></div>
                <h4 class="mb-1">Order placed</h4>
                <p class="text-muted mb-2">Ticket {{ $order->ticket_number }} is on the board. Item quantities and the buyer balance are updated.</p>
                <p class="mb-4"><a href="{{ route('tickets.index') }}">Open tickets</a></p>
            </div>
        @endif

        @include('orders.v1.partials.receipt')
    </div>
</div>
@stop
