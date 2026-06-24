@php
    $pagetitle = 'Profile';
    $icon = ' fas fa-user-circle ';
    $currentPage = 'profile';
    $searchPlaceholder = 'Search ..';
@endphp

@section('breadcrumb')
    <x-breadcrumb :items="[
            ['label' => 'Profile']
        ]" />

@endsection

@extends('admin.adminhome')

@section('content')
    <div id="top" class="px-5">
        <div class="container-fluid">
            <div class="row">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                {{-- Profile Update --}}
                <div class="card mb-4">
                    <div class="card-header p-3 bg-white mx-4">Update Profile Information</div>
                    <div class="card-body">
                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label>Name</label>
                                <input type="text" name="name" value="{{ auth()->user()->name }}" class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" value="{{ auth()->user()->email }}" class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label>Profile Image</label>
                                <input type="file" name="image" class="form-control">
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-secondary">Update Profile</button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Password Update --}}
                <div class="card mb-4">
                    <div class="card-header p-3 bg-white mx-4">Change Password</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('profile.password.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label>Current Password</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>New Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                            <div class="d-flex justify-content-end">

                                <button type="submit" class="btn btn-secondary">Update Password</button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Logout Other Sessions --}}
                {{-- <div class="card mb-4">
                    <div class="card-header">Logout Other Browser Sessions</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('other-browser-sessions.destroy') }}">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-secondary">Logout Other Sessions</button>
                        </form>
                    </div>
                </div> --}}

                <!-- Delete Account Modal -->
                <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <form method="POST" action="{{ route('profile.destroy') }}">
                            @csrf
                            @method('DELETE')

                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title text-danger" id="deleteAccountModalLabel">Confirm Account
                                        Deletion</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>

                                <div class="modal-body">
                                    <p> To confirm, please enter your password below and click the button to delete your
                                        account.
                                    </p>

                                    <div class="mb-3">
                                        <label for="delete-password" class="form-label">Password</label>
                                        <input id="delete-password" type="password" name="password" class="form-control"
                                            required autocomplete="current-password">
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-danger">Delete My Account</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Delete Account --}}
                <div class="card mb-4">
                    <div class="card-header p-3 bg-white mx-4">Delete Account</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('profile.destroy') }}">
                            @csrf
                            @method('DELETE')

                            <p class="text-danger">
                                Warning: Deleting your account is permanent and cannot be undone. All your data, orders, and
                                profile information will be permanently removed from our system.
                            </p>

                            {{-- <div class="mb-3">
                                <label for="password">Confirm Password</label>
                                <input id="password" type="password" name="password" class="form-control" required
                                    autocomplete="current-password" />
                            </div> --}}
                            <div class="d-flex justify-content-end">
                                <!-- Button to open modal -->
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#deleteAccountModal">
                                    Delete My Account
                                </button>

                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection