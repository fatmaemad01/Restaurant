@extends('userLayout')
@section('content')
    {{-- <div class="container py-5 mt-4 mx-5">
        <h2 class="text-center mb-4 text-danger fw-bold">My Orders</h2> --}}
        <div id="top">
            <div class="container-fluid">
                <div class="row mx-5">
                    <div class="row my-4">
                        {{-- Filter --}}
                        {{-- <div class="container mx-5 mt-4"> --}}
                            <div class="row justify-content-between align-items-center mb-3 mx-5">
                                <div class="col-md-6">
                                    <h4 class="fw-bold">My Orders</h4>
                                </div>
                                <div class="col-md-6 ps-5 text-end">
                                    <form action="{{ route('orders.view') }}" method="GET"
                                        class="d-flex justify-content-end">
                                        <select name="status" class="form-select w-50 me-2" onchange="this.form.submit()">
                                            <option value="">All Statuses</option>
                                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                                Pending</option>
                                            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress
                                            </option>
                                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed
                                            </option>
                                            <option value="canceled" {{ request('status') == 'canceled' ? 'selected' : '' }}>
                                                Canceled</option>
                                        </select>
                                        <noscript><button type="submit" class="btn btn-primary">Filter</button></noscript>
                                    </form>
                                </div>
                            </div>

                        </div>

                        @if ($orders->count())
                            <div class="row">
                                @foreach ($orders as $order)
                                    @php
                                        $badgeClass = match ($order->status) {
                                            'pending' => 'badge bg-warning',
                                            'in progress' => 'badge bg-info',
                                            'completed' => 'badge bg-success',
                                            default => 'badge bg-secondary',
                                        };
                                    @endphp
                                    <div class="col-md-6 col-lg-3 mb-4">
                                        <div class="card shadow-sm h-100 border-danger">
                                            <div class="card-body">
                                                <h5 class="card-title text-danger">Order #{{ $order->id }}</h5>
                                                <p class="card-text mb-1"><strong>Date:</strong>
                                                    {{ $order->created_at->format('Y-m-d') }}</p>
                                                <p class="card-text mb-1"><strong>Total:</strong>
                                                    ${{ number_format($order->total_price, 2) }}</p>
                                                <p class="card-text mb-1"><strong>Phone:</strong> {{ $order->phone }}</p>
                                                <p class="card-text mb-1"><strong>Address:</strong> {{ $order->address }}</p>
                                                <p class="card-text"><strong>Items:</strong></p>
                                                <ul class="list-unstyled ps-3">
                                                    @foreach ($order->items as $item)
                                                        <li>
                                                            <strong>.</strong> {{ $item->food->title }} (×{{ $item->quantity }})
                                                            <br><small class="text-muted">Price:
                                                                ${{ number_format($item->price, 2) }}</small>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                                <p class="mt-2"><strong>Status:</strong> <span
                                                        class="{{ $badgeClass }}">{{ ucfirst($order->status) }}</span></p>
                                            </div>
                                            <div class="card-footer bg-white text-center ">
                                                <a href="{{ route('orders.show', $order->id) }}"
                                                    class="btn btn-outline-danger btn-sm me-2">
                                                    View Details
                                                </a>

                                                @if ($order->status === 'pending')
                                                    <div class="modal fade" id="cancelModal{{ $order->id }}" tabindex="-1"
                                                        aria-labelledby="cancelModalLabel{{ $order->id }}" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <form action="{{ route('orders.cancel', $order->id) }}" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <input type="hidden" name="cancel_reason"
                                                                    value="User canceled the order">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="cancelModalLabel{{ $order->id }}">
                                                                            Confirm Cancel Order
                                                                        </h5>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                            aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        Canceling this order will stop it from being processed.
                                                                        <br>
                                                                        <strong>Are you sure you want to cancel this order?</strong>
                                                                    </div>
                                                                    <div class="modal-footer d-flex justify-content-center">
                                                                        <button type="button" class="btn btn-outline-secondary"
                                                                            data-bs-dismiss="modal">No</button>
                                                                        <button type="submit" class="btn btn-outline-danger">Yes,
                                                                            Cancel</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>

                                                    <!-- زر فتح المودال -->
                                                    <button type="button" class="btn btn-sm btn-outline-secondary"
                                                        data-bs-toggle="modal" data-bs-target="#cancelModal{{ $order->id }}">
                                                        Cancel Order
                                                    </button>
                                                @endif

                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Pagination --}}
                            {{-- <div class="d-flex justify-content-center">
                                {{ $orders->appends(request()->query())->links() }}
                            </div> --}}
                        @else
                            <div class="alert alert-info text-center">
                                No orders found for selected filter.
                            </div>
                        @endif
                    </div>
@endsection