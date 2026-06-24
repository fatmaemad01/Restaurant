@extends('admin.adminhome')

@php
    $pagetitle = 'Notifications';
@endphp

@section('breadcrumb')
    <x-breadcrumb :items="[['label' => 'Notifications']]" />
@endsection

@section('content')
<div class="col-lg-12 grid-margin stretch-card">
    <div class="card shadow-sm" style="border-radius: 15px">
        <div class="card-header">
            <h4 class="my-3 mx-4">All Notifications</h4>
        </div>
        <div class="card-body p-4" style="max-height: 500px; overflow-y: auto;">
            @forelse(auth()->user()->notifications as $notification)
                @php
                    $type = $notification->data['type'] ?? 'default';
                    $icon = match($type) {
                        'order' => 'fas fa-shopping-cart',
                        'payment' => 'fas fa-credit-card',
                        'message' => 'fas fa-envelope',
                        default => 'fas fa-bell',
                    };
                    $bg = is_null($notification->read_at) ? 'bg-light' : '';
                @endphp

                <div class="d-flex align-items-start p-2 border-bottom {{ $bg }}">
                    <div class="me-3">
                        <div class="icon bg-primary text-white rounded-circle p-2">
                            <i class="{{ $icon }}"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-1">{{ $notification->data['title'] ?? 'Notification' }}</h6>
                            <small class="text-muted" style="white-space: nowrap;">
                                {{ $notification->created_at->diffForHumans() }}
                            </small>
                        </div>
                        <p class="mb-0 text-muted small">
                            {{ $notification->data['message'] ?? 'No message available.' }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-5">You have no notifications.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
