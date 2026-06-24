@php
    $pagetitle = 'Add New Chef';
    $icon = 'fas fa-plus';
@endphp

@php
    $currentPage = 'addchef';
    // $searchPlaceholder = 'Search by name or price ..';
@endphp

@section('breadcrumb')
    <x-breadcrumb :items="[
            ['label' => 'Chefs', 'url' => route('chef.view')],
            ['label' => 'New Chef']
        ]" />

@endsection

@extends('admin.adminhome')

@section('content')
<form action="" method="post" enctype="multipart/form-data" class="w-100">
    @csrf
    <div class="col-lg-12 grid-margin stretch-cardd">

        <div class="card">
            <div class="card-body">
                <!-- <p class="card-description"> Basic form elements </p> -->
                <form action="{{route('chef.store')}}" method="post" enctype="multipart/form-data">
                    {{-- @method('get') --}}
                    @csrf
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="name">
                    </div>
                    <div class="form-group">
                        <label for="speciality">Speciality</label>
                        <input type="text" class="form-control" id="speciality" name="speciality"
                            placeholder="speciality">
                    </div>
                    <div class="form-group">
                        <label>Image</label>
                        <input type="file" name="image[]" class="file-upload-default">
                        <div class="input-group col-xs-12">
                            <input type="file" class="form-control file-upload-info" name="image"
                                placeholder="Upload Image">
                            <span class="input-group-append">
                                <button class="file-upload-browse btn btn-secondary" type="button">Upload</button>
                            </span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-outline-primary mx-2">Submit</button>
                        <button class="btn btn-outline-danger">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</form>

@endSection