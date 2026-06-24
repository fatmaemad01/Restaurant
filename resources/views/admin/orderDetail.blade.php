@php
  $pagetitle = $pageTitle;
  $icon = 'fa fa-reorder';

@endphp

@extends('admin.adminhome')

@section('breadcrumb')
    <x-breadcrumb :items="[
            ['label' => 'Orders', 'url' => route('orders.view')],
            ['label' => 'Order Details']
        ]" />

@endsection
@section('content')
    <div class="container my-5 d-flex justify-content-center">
        <div class="card p-4 shadow-lg text-dark" style="background-color: #fff; border-radius: 20px; min-width: 600px;">
            <h3 class="mb-4 text-center">Order #{{ $order->id }} Details</h3>
            <div class="mb-4">
                <h5 class="text">Customer Information</h5>
                <hr class="w-25 text-black-50">

                <div class="d-flex justify-content-between">
                    <p><i class="mdi mdi-account-outline mx-2"></i><strong>Name</strong></p>
                    <p> {{ $order->name }}</p>
                </div>
                <div class="d-flex justify-content-between">
                    <p><i class="mdi mdi-phone mx-2"></i><strong>Phone</strong></p>
                    <p> {{ $order->phone }}</p>
                </div>
                <div class="d-flex justify-content-between">
                    <p><i class="mdi mdi-map-marker mx-2"></i><strong>Address</strong></p>
                    <p> {{ $order->address }}</p>
                </div>

            </div>

            <div class="mb-4">
                <h5 class="text">Order Items</h5>
                <hr class="w-25 text-black-50">

                <ul class="list-group">
                    @foreach ($order->items as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span> <i class="mdi mdi-food me-2"></i>
                                {{ $item->food->title }} (x{{ $item->quantity }})</span>
                            <span>${{ number_format($item->price, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="mb-4">
                <h5 class="">Payment Summary</h5>
                <hr class="w-25 text-black-50">
                <div class="d-flex justify-content-between">
                    <p><strong><i class="mdi mdi-cash-multiple mx-2"></i>Total Price</strong></p>
                    <p> ${{ number_format($order->total_price, 2) }}</p>
                </div>
                <div class="d-flex justify-content-between">
                    <p>
                        <i class="mdi mdi-calendar-clock mx-2"></i><strong>Requested At</strong>
                    </p>
                    <p>{{ $order->created_at->format('F j, Y - h:i A') }}</p>
                </div>
                <div class="d-flex justify-content-between">
                    <p>
                        <i class="mdi mdi-information mx-2"></i><strong>Status</strong>
                    </p>
                    <p> <span
                            class="badge bg-dark text-capitalize text-white">{{ str_replace('_', ' ', $order->status) }}</span>
                    </p>
                </div>
                @if ($order->status == 'canceled')
                <div class="d-flex justify-content-between">
                    <p><i class="mdi mdi-cancel mx-2"></i><strong>Cancel Reason:</strong></p>
                    <p>{{ $order->cancel_reason ?: 'Out of stock or product not available at the moment.' }}</p>
                </div>
            @endif
            </div>

            <div class="d-flex justify-content-center">
                <a onclick="window.print()" class="btn btn-outline-info">
                    <i class="mdi mdi-export me-2"></i>Export Order
                </a>
            </div>
        </div>
    </div>
@endsection