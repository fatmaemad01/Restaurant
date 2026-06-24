@php
    $pagetitle = 'Dashboard';
    $notifications = auth()->user()->notifications()->take(10)->get();

@endphp

@extends('admin.adminhome')

@php
    $currentPage = 'dashboard';
@endphp


@section('content')


    <div class="row">
        <!-- Today's Orders -->
        <div class="col-md-4 stretch-card grid-margin">
            <div class="card bg-gradient-danger card-img-holder text-white">
                <div class="card-body">
                    <img src="{{asset('admin/assets/images/dashboard/circle.svg')}}" class="card-img-absolute"
                        alt="circle-image" />
                    <h4 class="font-weight-normal mb-3">Today's Orders <i
                            class="mdi mdi-cart-outline mdi-24px float-end"></i></h4>
                    <h2 class="mb-5">{{ $todayOrdersCount }}</h2>
                    <h6 class="card-text">New orders today</h6>
                </div>
            </div>
        </div>

        <!-- Today's Revenue -->
        <div class="col-md-4 stretch-card grid-margin">
            <div class="card bg-gradient-success card-img-holder text-white">
                <div class="card-body">
                    <img src="{{asset('admin/assets/images/dashboard/circle.svg')}}" class="card-img-absolute"
                        alt="circle-image" />
                    <h4 class="font-weight-normal mb-3">Today's Revenue <i
                            class="mdi mdi-cash-multiple mdi-24px float-end"></i></h4>
                    <h2 class="mb-5">${{ number_format($todayRevenue, 2) }}</h2>
                    <h6 class="card-text">Total since midnight</h6>
                </div>
            </div>
        </div>

        <!-- Today's Unique Customers -->
        <div class="col-md-4 stretch-card grid-margin">
            <div class="card bg-gradient-info card-img-holder text-white">
                <div class="card-body">
                    <img src="{{asset('admin/assets/images/dashboard/circle.svg')}}" class="card-img-absolute"
                        alt="circle-image" />
                    <h4 class="font-weight-normal mb-3">Unique Customers <i
                            class="mdi mdi-account-group mdi-24px float-end"></i></h4>
                    <h2 class="mb-5">{{ $todayCustomers }}</h2>
                    <h6 class="card-text">Distinct customers today</h6>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- قسم الإشعارات -->
        <div class="col-md-8 stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4"> <i class="mdi mdi-bell me-2"></i>Recent Notifications</h4>
                    <ul class="list-group">
                        @forelse ($notifications as $notification)
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div class="ms-2 me-auto">
                                    <div class="">
                                        {{ $notification->data['title'] ?? 'Notification' }} - <span
                                            class="text-muted">{{ $notification->data['message'] ?? 'No message' }} </span>
                                    </div>

                                </div>
                                <span class="badge bg-light text-muted rounded-pill small mt-1">
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted">No notifications available.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <!-- قسم الروابط السريعة -->
        <div class="col-md-4 stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4"> <i class="	fas fa-bolt me-2"></i>Quick Access</h4>
                    <ul class="list-group">

                        <a href="{{route('users.create.admin')}}" class="list-group-item list-group-item-action">
                            <i class="mdi mdi-account-group me-2"></i> Add New Admin
                        </a>
                        <a href="{{route('orders.view')}}" class="list-group-item list-group-item-action">
                            <i class="mdi mdi-cart-outline me-2"></i> Track Orders
                        </a>
                        <a href="{{route('food.create')}}" class="list-group-item list-group-item-action">
                            <i class="mdi mdi-food me-2"></i> Add New Food
                        </a>
                        <a href="{{route('chef.create')}}" class="list-group-item list-group-item-action">
                            <i class="mdi mdi-hat-fedora me-2"></i>Add Chef
                        </a>
                    </ul>
                </div>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-12 grid-margin stretch-card mt-5">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Latest Orders</h4>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Items Count</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($latestOrders as $order)
                                    <tr>
                                        <td>#{{ $order->id }}</td>
                                        <td>{{ $order->user->name ?? 'Unknown' }}</td>
                                        <td>{{ $order->items->count() }} items</td>
                                        <td>
                                            <span class="badge rounded-pill text-center
                                                                                                @if($order->status == 'pending') bg-warning
                                                                                                @elseif($order->status == 'completed') bg-success
                                                                                                @elseif($order->status == 'cancelled') bg-danger
                                                                                                @else bg-secondary @endif">
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                        <td><a href="{{ route('orders.show', $order->id) }}"
                                                class="btn btn-sm btn-outline-info">View</a></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No orders found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection