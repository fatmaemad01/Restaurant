@php
    $pagetitle = 'Menu';
    $icon = 'fas fa-utensils ';
    $currentPage = 'foods';
    $searchPlaceholder = 'Search by name or price ..';
@endphp

@section('breadcrumb')
    <x-breadcrumb :items="[
            ['label' => 'Menu']
        ]" />

@endsection

@extends('admin.adminhome')

@section('content')
    <div class="container mx-3 mb-3">
        <div class="d-flex justify-content-between align-items-center bg-white rounded my-3 px-3 pe-5">
            <div>
                <p class="text-muted my-2">Manage all menu | <span class="text-muted">{{ $foods->count() }}
                        food found</span></p>
            </div>
            <form method="GET" action="{{ route('food.menu') }}" class="row my-2">
                <select name="category" class="form-select btn btn-sm pe-5 me-5" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
        {{-- <a href="{{ route('food.create') }}" class="btn btn-primary btn-sm mb-4 me-3"><i class="fas fa-plus"></i> New
            Food</a> --}}
        <!-- Food Cards -->
        <div class="row">
            @forelse ($foods as $food)
                <div class="col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="item d-flex flex-column h-100">
                                <div class="card mb-2">
                                    <img src="{{$food->image_path }}" alt="{{$food->title}}" class="img-fluid"
                                        style="height: 300px; object-fit: cover;">
                                </div>
                                <div
                                    class="card bg-light text-black p-3 flex-grow-1 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h3 class="fw-bold mb-0">{{ $food->title }}</h3>
                                            <h6 class="mb-0">{{ $food->price }} $</h6>
                                        </div>
                                        <p>{{ $food->description }}</p>
                                    </div>
                                    <div class="d-flex justify-content-center mt-3">
                                        <button type="button" class="btn btn-outline-danger me-2" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal{{ $food->id }}"
                                            onclick="setDeleteRoute('{{ route('food.delete', $food->id) }}', '{{ $food->id }}')">
                                            Delete
                                        </button>
                                        <a class="btn btn-outline-info" href="{{ route('food.edit', $food->id) }}">
                                            Edit
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Delete Modal -->
                    <div class="modal fade" id="deleteModal{{ $food->id }}" tabindex="-1"
                        aria-labelledby="deleteModalLabel{{ $food->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Confirm Deletion</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    Are you sure you want to delete {{ $food->title }}? This action cannot be undone.
                                </div>
                                <div class="modal-footer justify-content-center">
                                    <form id="deleteForm{{ $food->id }}" method="POST" action="">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                    </form>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>No foods found.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-end mt-4">
            {{ $foods->links('vendor.pagination.bootstrap-5') }}
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function setDeleteRoute(route, id) {
            document.getElementById('deleteForm' + id).action = route;
        }
    </script>
@endpush