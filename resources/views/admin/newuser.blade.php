@php
    $pagetitle = 'Add New Admin';
    $icon = 'fas fa-plus';

@endphp

@php
    $currentPage = 'newuser';
    // $searchPlaceholder = 'Search by name or price ..';
@endphp

@section('breadcrumb')
    <x-breadcrumb :items="[
            ['label' => 'User', 'url' => route('users.list')],
            ['label' => 'New Admin']
        ]" />

@endsection

@extends('admin.adminhome')

@section('content')

<form action="" method="post" enctype="multipart/form-data" class="w-100">
    @csrf
    <div class="col-lg-12 grid-margin stretch-card">

        <div class="card">
            <div class="card-body">
                <form action="{{ route('users.store.admin') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="name">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Fatma Emad" required>
                    </div>

                    <div class="mb-3">
                        <label for="email">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="password">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="image">Profile Photo (optional)</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Add Admin</button>
                </form>
            </div>
        </div>
    </div>
    </div>
    </div>
</form>

@endSection