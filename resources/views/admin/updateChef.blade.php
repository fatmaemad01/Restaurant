@php
    $pagetitle = $pageTitle;
    $icon = 'fas fa-edit';

@endphp

@php
    $currentPage = 'updateChef';
    // $searchPlaceholder = 'Search by name or price ..';
@endphp

@section('breadcrumb')
    <x-breadcrumb :items="[
            ['label' => 'Chefs', 'url' => route('chef.view')],
            ['label' => 'Update']
        ]" />

@endsection
@extends('admin.adminhome')

@section('content')


<div class="col-lg-12 grid-margin stretch-card">

    <div class="card">
        <div class="card-body">
            <form id="editForm" action="{{route('chef.update', $chef->id)}}" method="post"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Chef Name"
                        value="{{$chef->name}}">
                </div>
                <div class="form-group">
                    <label for="speciality">Speciality</label>
                    <input type="text" class="form-control" id="speciality" name="speciality" placeholder="speciality"
                        value="{{$chef->speciality}}">
                </div>
                <div class="form-group">
                    <label>Image</label>
                    <div class="input-group col-xs-12">
                        <img id="oldImagePreview" src="/chefimage/{{ $chef->image }}" alt="Old Image" width="150px"
                            height="150px" style="cursor: pointer;">
                        <input type="file" id="imageInput" name="image" class="d-none"
                            value="chefimage/{{ $chef->image }}">
                    </div>
                </div>

                <div class="d-flex justify-content-end">

                    <button type="button" class="btn btn-danger mx-2" data-bs-toggle="modal"
                        data-bs-target="#edit{{$chef->id}}">Update</button>
                    <a class="btn btn-secondary" href="{{route('chef.view')}}">Cancel</a>
                </div>
            </form>

            <div class="modal fade" id="edit{{$chef->id}}" tabindex="-1" aria-labelledby="editModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel">Confirm Update</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to update this Chef information?
                        </div>
                        <div class="modal-footer d-flex justify-content-center">
                            <button type="button" class="btn btn-danger" onclick="submitEditForm()">Yes,
                                Update</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endSection

@push('scripts')
    <script>
        function submitEditForm() {
            document.getElementById('editForm').submit();
        }
        document.getElementById("oldImagePreview").addEventListener("click", function () {
            document.getElementById("imageInput").click();
        });

        // Show preview of the selected new image
        document.getElementById("imageInput").addEventListener("change", function (event) {
            if (event.target.files.length > 0) {
                var src = URL.createObjectURL(event.target.files[0]);
                document.getElementById("oldImagePreview").src = src;
            }
        });



    </script>
@endpush