@php
    $pagetitle = $pageTitle;
    $icon = 'fas fa-edit';
    
    $currentPage = 'updatefood';
    $searchPlaceholder = 'Search by name or price ..';
@endphp

@section('breadcrumb')
    <x-breadcrumb :items="[
            ['label' => 'Menu', 'url' => route('food.menu')],
            ['label' => 'Update']
        ]" />

@endsection

@extends('admin.adminhome')

@section('content')


<div class="col-lg-12 grid-margin stretch-card">

    <div class="card">
        <div class="card-body">
            <form id="editForm" action="{{route('food.update', $food->id)}}" method="post"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" class="form-control" id="title" name="title" placeholder="Title"
                                value="{{$food->title}}">
                        </div>
                        <div class="form-group">
                            <label for="category">Category</label>
                            <select class="form-control" name="category_id" id="category_id">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $food->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>


                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control" id="description" rows="4"
                                name="description">{{$food->description}}"</textarea>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="price">Price</label>
                            <input type="text" class="form-control" id="price" name="price" placeholder="price"
                                value="{{$food->price}}">
                        </div>
                        <div class="form-group">
                            <label>Image</label>
                            <div class="input-group col-xs-12">
                                <img id="oldImagePreview"
                                    src="{{ $food->image ? asset('/foodimage/' . $food->image) : asset('/default-image.png') }}"
                                    alt="Image Preview" width="150px" height="150px"
                                    style="cursor: pointer; border: 1px solid #ddd; padding: 5px;">

                                <input type="file" id="imageInput" name="image" class="d-none" accept="image/*">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-danger mx-2" data-bs-toggle="modal"
                        data-bs-target="#edit{{$food->id}}">Update</button>
                    <a class="btn btn-secondary" href="{{route('food.menu')}}">Cancel</a>
                </div>
                <!-- مودال التأكيد -->
                <div class="modal fade" id="edit{{$food->id}}" tabindex="-1" aria-labelledby="editModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel">Confirm Update</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to update this item?
                            </div>
                            <div class="modal-footer d-flex justify-content-center">
                                <button type="submit" class="btn btn-danger">Yes, Update</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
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

        // عند اختيار صورة جديدة
        document.getElementById("imageInput").addEventListener("change", function (event) {
            if (event.target.files.length > 0) {
                var src = URL.createObjectURL(event.target.files[0]);
                document.getElementById("oldImagePreview").src = src;
            }
        });



    </script>
@endpush