@php
    $pagetitle = 'Orders';
    $icon = 'fa fa-reorder';
    
    $statuses = ['pending', 'in_progress', 'completed'];
    $currentPage = 'orders';
    $searchPlaceholder = 'Search by user name, phone or order status';
@endphp

@extends('admin.adminhome')



@section('breadcrumb')
    <x-breadcrumb :items="[
            ['label' => 'Orders']
        ]" />
@endsection

@section('content')

    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <p class="text-muted mb-2">Manage all incoming orders | <small
                                class="text-muted fw-bold">{{ $orders->count() }} orders found</small></p>
                        @if(isset($search))
                            <p>Results for: <strong>{{ $search }}</strong></p>
                        @endif
                    </div>
                    <form method="GET" action="{{ route('orders.view') }}">
                        <select name="status" class="form-select btn btn-sm pe-5" onchange="this.form.submit()">
                            <option value="" {{ request('status') == '' ? 'selected' : '' }} class="">All Statuses</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress
                            </option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed
                            </option>
                            <option value="canceled" {{ request('status') == 'canceled' ? 'selected' : '' }}>Canceled</option>
                        </select>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Items</th>
                                <th>Details</th>
                                <th>Status</th>
                                <th> Change Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr class="{{ $order->status === 'canceled' ? 'table-danger' : '' }}">
                                    <td>{{ $order->name }}</td>
                                    <td>{{ $order->phone }}</td>
                                    <td>
                                        <a data-bs-toggle="collapse" href="#items-{{ $order->id }}" role="button">
                                            View Items
                                        </a>
                                        <ul class="collapse list-unstyled mt-2" id="items-{{ $order->id }}">
                                            @foreach ($order->items as $item)
                                                <li>
                                                    {{ $item->food->title }} (x{{ $item->quantity }}) -
                                                    <strong>${{ number_format($item->price, 2) }}</strong>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td>
                                        <a href="{{route('orders.show' , $order->id)}}">
                                            View Details
                                        </a>
    
                                    </td>
                                    <td>
                                        {{$order->status}}
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#statusModal-{{ $order->id }}">
                                            Change
                                        </button>
                                    </td>
                                </tr>
                                <!-- Status Update Modal -->
                                <div class="modal fade" id="statusModal-{{ $order->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-content">
                                                <div class="modal-header bg-white">
                                                    <h5 class="modal-title">Update Order Status</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    @if ($order->status === 'canceled')
                                                        <div class="alert alert-danger">
                                                            This order has been canceled and cannot be updated.
                                                        </div>
                                                    @else
                                                    @php
                                                        $allowedStatuses = [];

                                                        switch ($order->status) {
                                                            case 'pending':
                                                                $allowedStatuses = ['in_progress', 'completed', 'canceled'];
                                                                break;
                                                            case 'in_progress':
                                                                $allowedStatuses = ['completed', 'canceled'];
                                                                break;
                                                            case 'completed':
                                                            case 'canceled':
                                                                $allowedStatuses = []; // لا يسمح بأي تغيير
                                                                break;
                                                        }
                                                    @endphp
                                                    @if (count($allowedStatuses))
                                                        <div class="mb-3">
                                                            <label for="status" class="form-label">Select Status</label>
                                                            <select name="status" class="form-select status-select"
                                                                data-order-id="{{ $order->id }}" required>
                                                                <option value="">Choose...</option>
                                                                @foreach ($allowedStatuses as $status)
                                                                    <option value="{{ $status }}">
                                                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <div class="mb-3 cancel-reason d-none" id="cancel-reason-{{ $order->id }}">
                                                            <label for="cancel_reason" class="form-label">Reason for Cancellation</label>
                                                            <textarea name="cancel_reason" class="form-control" rows="4"
                                                                placeholder="Write reason..."></textarea>
                                                        </div>
                                                    @else
                                                        <div class="alert alert-info">
                                                            This order status cannot be changed.
                                                        </div>
                                                    @endif
                                                    @endif
                                                </div>

                                                <div class="modal-footer d-flex justify-content-center">
                                                    @if ($order->status !== 'canceled')
                                                        <button type="submit" class="btn btn-outline-primary">Update</button>
                                                    @endif
                                                    <button type="button" class="btn btn-outline-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                     <div class="d-flex justify-content-end mt-5 mb-0">
                        {!! $orders->appends(request()->query())->links('vendor.pagination.bootstrap-5') !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

    @push('scripts')
        <script>
           document.addEventListener('DOMContentLoaded', function () {
    const selects = document.querySelectorAll('.status-select');

    selects.forEach(select => {
        const orderId = select.getAttribute('data-order-id');
        const cancelReasonDiv = document.getElementById(`cancel-reason-${orderId}`);

        // 👇 هذا لإظهار السبب مباشرة إذا تم إعادة فتح المودال
        if (select.value === 'canceled') {
            cancelReasonDiv.classList.remove('d-none');
        }

        select.addEventListener('change', function () {
            if (this.value === 'canceled') {
                cancelReasonDiv.classList.remove('d-none');
            } else {
                cancelReasonDiv.classList.add('d-none');
            }
        });
    });
});

        </script>
    @endpush