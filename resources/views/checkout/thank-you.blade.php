@extends('userLayout')

@section('content')
   <div id="top">
        <div class="container-fluid">
            <div class="row mx-5">
                <div class="row mt-5">
 <div class="card ">
        <div class="card-body text-center p-5">
            @if(session('success'))
                <div class="mb-4">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                </div>
                <h2 class="text-success mb-3">{{ session('success') }}</h2>
            @elseif(session('info'))
                <div class="mb-4">
                    <i class="bi bi-info-circle-fill text-warning" style="font-size: 4rem;"></i>
                </div>
                <h2 class="text-warning mb-3">{{ session('info') }}</h2>
            @else
                <div class="mb-4">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                </div>
                <h2 class="text-success mb-3">Thank you for your order!</h2>
            @endif

            <p class="lead">Your order has been placed successfully. Here are your order details:</p>

            <div class="table-responsive mt-4">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th scope="row" class="text-start">Order Number</th>
                            <td>#{{ $order->id }}</td>
                        </tr>
                        <tr>
                            <th scope="row" class="text-start">Total Amount</th>
                            <td>${{ number_format($order->total_price, 2) }}</td>
                        </tr>
                        <tr>
                            <th scope="row" class="text-start">Payment Method</th>
                            <td>{{ strtoupper(optional($order->payment)->method ?? 'COD') }}</td>
                        </tr>
                        <tr>
                            <th scope="row" class="text-start">Payment Status</th>
                            <td>
                                @php
                                    $status = optional($order->payment)->status ?? 'pending';
                                @endphp
                                <span class="badge 
                                    @if($status === 'paid') bg-success
                                    @elseif($status === 'pending') bg-warning text-dark
                                    @elseif($status === 'failed') bg-danger
                                    @else bg-secondary
                                    @endif
                                ">
                                    {{ strtoupper($status) }}
                                </span>
                            </td>
                        </tr>
                        @if(optional($order->payment)->reference)
                            <tr>
                                <th scope="row" class="text-start">Payment Reference</th>
                                <td>{{ $order->payment->reference }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <a href="{{ route('orders.view') }}" class="btn btn-outline-danger">
                    <i class="bi bi-card-list"></i> View My Orders
                </a>
                <a href="{{ url('/') }}" class="btn btn-outline-secondary ms-2">
                    <i class="bi bi-house"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
{{-- </div> --}}
                </div></div></div></div>
@endsection
