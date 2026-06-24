@php
    $pagetitle = 'Add New Food';
    $icon = 'fas fa-plus';

@endphp

@php
    $currentPage = 'newfood';
    $searchPlaceholder = 'Search by name or price ..';
@endphp

@section('breadcrumb')
    <x-breadcrumb :items="[
            ['label' => 'Menu', 'url' => route('food.menu')],
            ['label' => 'New']
        ]" />

@endsection

@extends('admin.adminhome')

@section('content')

<form action="" method="post" enctype="multipart/form-data" class="w-100">
    @csrf
    <div class="col-lg-12 grid-margin stretch-card">

        <div class="card">
            <div class="card-body">
                <form action="{{route('food.create')}}" method="post" enctype="multipart/form-data">
                    {{-- @method('get') --}}
                    @csrf
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label for="title">Title</label>
                                <input type="text" class="form-control" id="title" name="title" placeholder="Title">
                            </div>
                            <div class="form-group">
                                <label for="category">Category</label>
                                <select class="form-control" name="category_id" id="category_id">
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea class="form-control" id="description" rows="4" name="description"></textarea>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label for="price">Price</label>
                                <input type="text" class="form-control" id="price" name="price" placeholder="price">
                            </div>
                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" name="image[]" class="file-upload-default">
                                <div class="input-group col-xs-12">
                                    <input type="file" class="form-control file-upload-info" name="image"
                                        placeholder="Upload Image">
                                    <span class="input-group-append">
                                        <button class="file-upload-browse btn btn-secondary"
                                            type="button">Upload</button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-outline-primary mx-2">Submit</button>
                        <button class="btn btn-outline-danger">Cancel</button>
                </form>
            </div>
        </div>
    </div>
    </div>
</form>

@endSection