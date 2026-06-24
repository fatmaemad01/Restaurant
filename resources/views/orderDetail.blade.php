@extends('userLayout')

@section('content')
    <div id="top">
        <div class="container-fluid m-5">
            <div class="row mx-5">
                <div class="col-6 mx-auto card p-4 shadow-ms text-dark"
                    style="background-color: #fefefe; border-radius: 20px; min-width: 600px;">
                    <h5 class="mb-4 text-center fw-bold">Order #{{ $order->id }} Details</h5>

                    <div class="mb-4">
                        <h5 class="mb-3 fw-bold text-black-50">Customer Information</h5>
                        <hr class="w-25 text-black-50">

                        <div class="d-flex justify-content-between">
                            <p><i class="fas fa-user mx-2"></i><strong>Name</strong></p>
                            <p>{{ $order->name }}</p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <p><i class="fas fa-phone mx-2"></i><strong>Phone</strong></p>
                            <p>{{ $order->phone }}</p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <p><i class="fas fa-map-marker-alt mx-2"></i><strong>Address</strong></p>
                            <p>{{ $order->address }}</p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5 class="mb-3 fw-bold text-black-50">Order Items</h5>
                        <hr class="w-25 text-black-50">

                        <ul class="list-group">
                            @foreach ($order->items as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><i class="fas fa-utensils me-2"></i>
                                        {{ $item->food->title }} (x{{ $item->quantity }})</span>
                                    <span>${{ number_format($item->price, 2) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mb-4">
                        <h5 class="mb-3 fw-bold text-black-50">Payment Summary</h5>
                        <hr class="w-25 text-black-50">
                        <div class="d-flex justify-content-between">
                            <p><strong><i class="fas fa-money-bill-wave mx-2"></i>Total Price</strong></p>
                            <p>${{ number_format($order->total_price, 2) }}</p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <p><i class="fas fa-clock mx-2"></i><strong>Requested At</strong></p>
                            <p>{{ $order->created_at->format('F j, Y - h:i A') }}</p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <p><i class="fas fa-info-circle mx-2"></i><strong>Status</strong></p>
                            <p>
                                <span class="badge bg-dark text-capitalize text-white">
                                    {{ str_replace('_', ' ', $order->status) }}
                                </span>
                            </p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <p><i class="fas fa-info-circle mx-2"></i><strong>Payment</strong></p>
                            <p>
                                <span class="badge bg-success text-capitalize text-white">
                                    {{ str_replace('_', ' ', $order->payment->status ?? 'pending')}} 
                                    @if($order->payment->status == 'paid')
                                    with ({{($order->payment->method ?? 'COD')}})
                                    @endif
                                </span>
                            </p>
                        </div>

                        @if ($order->status == 'canceled')
                            <div class="d-flex justify-content-between">
                                <p><i class="fas fa-ban mx-2"></i><strong>Cancel Reason:</strong></p>
                                <p>{{ $order->cancel_reason ?: 'Out of stock or product not available at the moment.' }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="d-flex justify-content-center">
                        <a onclick="window.print()" class="btn btn-outline-info btn-sm">
                            <i class="fas fa-print me-2"></i>Print Order
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection