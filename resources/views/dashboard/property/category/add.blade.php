@extends('dashboard.layouts.app')

@section('title','Dashboard - Items')



<!-- Using Compnent instead of separate it as partials -->

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Add Slider</h3>
                <p class="text-subtitle text-muted">u can add slider here</p>
            </div>
            <x-breadcrumb pagetitle="DataTable" />
        </div>
    </div>

    <section class="section">


        <div class="col-12">
            <div class="card">

                <a href="{{ route('slider.index') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> Add Category
                </a>

                <div class="card-header">
                        <h4 class="card-title">Add new category</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form form-vertical" enctype="multipart/form-data" action="{{ route('categories.store') }}" method="POST">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        
                                        {{-- Category Name --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="category-name">Category Name</label>
                                                <div class="position-relative">
                                                    <input type="text" 
                                                        name="name" 
                                                        id="category-name" 
                                                        class="form-control @error('name') is-invalid @enderror"
                                                        value="{{ old('name') }}"
                                                        placeholder="Enter category name">

                                                    <div class="form-control-icon">
                                                        <i class="bi bi-blockquote-left"></i>
                                                    </div>

                                                    {{-- Validation Error --}}
                                                    @error('name')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Submit --}}
                                        <div class="col-12 d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary me-1 mb-1">Add</button>
                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

    </section>
</div>
@endsection

@section('script')

<!-- <script src="{{ asset('admin_assets/extensions/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js') }}"></script>
<script src="{{ asset('admin_assets/extensions/filepond-plugin-image-crop/filepond-plugin-image-crop.min.js') }}"></script>
<script src="{{ asset('admin_assets/extensions/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js') }}"></script>
<script src="{{ asset('admin_assets/extensions/filepond-plugin-image-filter/filepond-plugin-image-filter.min.js') }}"></script>
<script src="{{ asset('admin_assets/extensions/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js') }}"></script>
<script src="{{ asset('admin_assets/extensions/filepond-plugin-image-resize/filepond-plugin-image-resize.min.js') }}"></script>
<script src="{{ asset('admin_assets/extensions/filepond/filepond.js') }}"></script>
<script src="{{ asset('admin_assets/extensions/toastify-js/src/toastify.js') }}"></script>
<script src="{{ asset('admin_assets/static/js/pages/filepond.js') }}"></script> -->





@endsection