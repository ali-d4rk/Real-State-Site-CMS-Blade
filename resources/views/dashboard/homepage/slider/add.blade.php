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
            <x-breadcrumb pagetitle="Slider" />
        </div>
    </div>

    <section class="section">


        <div class="col-12">
            <div class="card">

                <a href="{{ route('slider.index') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> All Sliders
                </a>

                <div class="card-header">
                        <h4 class="card-title">Edit Site Setting</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form form-vertical" enctype="multipart/form-data" action="{{ route('slider.store') }}" method="post">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row align-items-center">

                                                {{-- Background --}}
                                                <div class="col-6 col-md-6">
                                                    <div class="form-group has-icon-left">
                                                        <label for="mobile-id-icon">Background</label>
                                                        <div class="position-relative">
                                                            <input type="file" name="slider" class="image-preview-filepond">
                                                        </div>
                                                        @error('slider')
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </div>
                                        <br>

                                        {{-- Title --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="mobile-id-icon">Title</label>
                                                <div class="position-relative">
                                                    <input type="text" name="title" class="form-control" placeholder="Title" id="mobile-id-icon" value="{{ old('title') }}">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-blockquote-left"></i>
                                                    </div>
                                                </div>
                                                @error('title')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Country --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="-id-icon">Country</label>
                                                <div class="position-relative">
                                                    <input type="text" name="country" class="form-control" placeholder="Enter Country Here" id="-id-icon" value="{{ old('country') }}">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-pin-map"></i>
                                                    </div>
                                                </div>
                                                @error('country')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- City --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="first-name-icon">City</label>
                                                <div class="position-relative">
                                                    <input type="text" name="city" class="form-control" placeholder="Enter City Here" id="first-name-icon" value="{{ old('city') }}">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-geo-alt"></i>
                                                    </div>
                                                </div>
                                                @error('city')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Remember Me --}}
                                        <div class="col-12">
                                            <div class='form-check'>
                                                <div class="checkbox mt-2">
                                                    <input type="checkbox" id="remember-me-v" class='form-check-input' checked>
                                                    <label for="remember-me-v">Remember Me</label>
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