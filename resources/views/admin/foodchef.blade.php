@php
    $pagetitle = 'Our Chefs';
    $icon = 'fas fa-user-tie';

    $currentPage = 'chefs';
    $searchPlaceholder = 'Search by name or speciality ..';
@endphp

@section('breadcrumb')
    <x-breadcrumb :items="[
            ['label' => 'Chefs']
        ]" />

@endsection

@extends('admin.adminhome')
@section('content')

<div class="col-lg-12 grid-margin stretch-card">
    {{-- <div class="d-flex justify-content-between align-items-center">

        <a href="{{route('chef.create')}}" type="button" class="btn btn-light btn-fw">Add new Chef</a>
    </div> --}}

    <div class="row">
        @foreach ($chefs as $chef)

            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="item d-flex flex-column h-100">
                            <div class='card mb-2'>
                                <img src="{{$chef->image_path}}" alt="{{$chef->name}}" class="img-fluid"
                                    style="height: 300px; object-fit: cover;">
                            </div>
                            <div class="card bg-light text-black p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h3 class='title fw-bold'>{{$chef->name}}</h3>
                                </div>
                                <div class='info'>
                                    <p class='description'>{{$chef->speciality}}</p>
                                    <div class="d-flex justify-content-center">
                                        <button type="button" class="btn btn-outline-danger btn-icon-text me-3"
                                            data-bs-toggle="modal" data-bs-target="#deleteModal_{{$chef->id}}">
                                            Delete
                                        </button>

                                        <a class="btn btn-outline-info btn-icon-text"
                                            href="{{route('chef.edit', $chef->id)}}">
                                            Edit </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="deleteModal_{{$chef->id}}" tabindex="-1" aria-labelledby="deleteModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to delete {{$chef->name}}? This action cannot be undone.
                        </div>
                        <div class="modal-footer d-flex justify-content-center">
                            <form id="deleteForm{{$chef->id}}" method="POST" action="{{ route('chef.delete', $chef->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Yes, Delete</button>
                            </form>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="d-flex justify-content-end mt-4">
        {{ $chefs->links('vendor.pagination.bootstrap-5') }}
    </div>
</div>


@endSection

@push('scripts')
    <script>
        function setDeleteRoute(route, id) {
            document.getElementById('deleteForm' + id).action = route;
        }
    </script>
@endpush