@php
  $pagetitle = 'Customers';
  $icon = 'fa fa-users';
  $notifications = auth()->user()->unreadNotifications;
  $currentPage = 'users';
  $searchPlaceholder = 'Search by name, email';
@endphp

@extends('admin.adminhome')

@section('breadcrumb')
  <x-breadcrumb :items="[
    // ['label' => 'Users', 'url' => route('users.list')],
    ['label' => 'Users']
    ]" />

@endsection

@section('content')


  {{-- <div class="d-flex justify-content-between align-items-center  mb-3">
    <div class="col-md-2 sm-3">
    <form method="GET" action="{{ route('users.list') }}" class="d-flex align-items-center gap-2">
      <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
      <option value="user" {{ request('type', 'user' )==='user' ? 'selected' : '' }}>Users</option>
      <option value="admin" {{ request('type')==='admin' ? 'selected' : '' }}>Admins</option>
      </select>
    </form>
    </div>

    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addAdminModal">
    <i class="fa fa-plus"></i> Add Admin
    </button>
  </div> --}}
  <div class="col-lg-12 grid-margin stretch-card">


    <div class="card">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <p class="text-muted mb-2">Manage all users | <span class="text-muted">{{ $users->count() }}
          user found</span></p>
      </div>
      <form method="GET" action="{{ route('users.list') }}" class="d-flex align-items-center gap-2">
        <select name="type" class="form-select btn btn-sm pe-5" onchange="this.form.submit()">
        <option value="user" {{ request('type', 'user') === 'user' ? 'selected' : '' }}>Users</option>
        <option value="admin" {{ request('type') === 'admin' ? 'selected' : '' }}>Admins</option>
        </select>
      </form>
      </div>
      @if(isset($search))
      <p class="text-muted">Results for: <strong>{{ $search }}</strong></p>
    @endif
      <div class="table-responsive">
      <table class="table ">
        <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Join At</th>
          <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($users as $user)
        <tr>
        <td> <img src="{{ $user->image_path }}" alt="{{ strtoupper(substr($user->name, 0, 2)) }}" width="40" height="40"
          class="rounded-circle" style="object-fit: cover;"></td>
          
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{  $user->created_at->format('d M Y - h:i A') }}</td>
        <td>
        @if($user->usertype == '0')
        <button class="btn btn-secondary btn-rounded btn-sm" data-bs-toggle="modal"
        data-bs-target="#deleteModal{{ $user->id }}"> Delete</button>

        <div class="modal fade" id="deleteModal{{ $user->id }}" tabindex="-1"
        aria-labelledby="deleteModalLabel{{ $user->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header ">
        <h5 class="modal-title" id="deleteModalLabel{{ $user->id }}">Confirm Delete</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
        aria-label="Close"></button>
        </div>
        <div class="modal-body">
        Are you sure you want to delete <strong>{{ $user->name }}</strong> ({{ $user->email }})?
        </div>
        <div class="modal-footer d-flex justify-content-center">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <form action="{{ route('users.delete', $user->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-primary btn-sm">Yes, Delete</button>
        </form>
        </div>
        </div>
        </div>
        </div>
      @else
        <span class="text-muted">Admin</span>
      @endif
        </td>
        </tr>
      @endforeach

        </tbody>
      </table>

      <div class="d-flex justify-content-end mt-5 mb-0">
        {!! $users->appends(request()->query())->links('vendor.pagination.bootstrap-5') !!}
      </div>
      </div>
    </div>
    </div>
  </div>

@endsection