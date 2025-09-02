@extends('dashboard.layouts.app')

@section('title','Dashboard - Items')



<!-- Using Compnent instead of separate it as partials -->

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Site Config</h3>
                <p class="text-subtitle text-muted">u can edit all configrations of site here</p>
            </div>
            <x-breadcrumb pagetitle="Slider" />
        </div>
    </div>
    @if(session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
    @endif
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
                            <form class="form form-vertical" enctype="multipart/form-data" action="{{ route('slider.update', $slider->id) }}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row align-items-center">

                                                {{-- Background --}}
                                                <div class="col-6 col-md-6">
                                                    <div class="form-group has-icon-left">
                                                        <label for="mobile-id-icon">Logo</label>
                                                        <div class="position-relative">
                                                            <input type="file" name="background" class="image-preview-filepond">
                                                        </div>
                                                        @error('background')
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                                
                                                {{-- Preview old background --}}
                                                @if(isset($background))
                                                    <div class="col-6 col-md-4 mt-3 mt-md-0">
                                                        <a href="#">
                                                            <img class="w-100 active" src="{{ $background }}" data-bs-target="#Gallerycarousel" data-bs-slide-to="0">
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <br>

                                        {{-- Title --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="mobile-id-icon">Title</label>
                                                <div class="position-relative">
                                                    <input type="text" name="title" 
                                                        value="{{ old('title', $slider->title) }}" 
                                                        class="form-control" placeholder="Title" id="mobile-id-icon">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-blockquote-left"></i>
                                                    </div>
                                                </div>
                                                @error('title')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- City --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="email-id-icon">City</label>
                                                <div class="position-relative">
                                                    <input type="text" name="city" 
                                                        value="{{ old('city', $slider->city) }}" 
                                                        class="form-control" placeholder="Enter City" id="email-id-icon">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-geo-alt"></i>
                                                    </div>
                                                </div>
                                                @error('city')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Country --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="first-name-icon">Country</label>
                                                <div class="position-relative">
                                                    <input type="text" name="country" 
                                                        value="{{ old('country', $slider->country) }}" 
                                                        class="form-control" placeholder="Enter Country" id="first-name-icon">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-pin-map"></i>
                                                    </div>
                                                </div>
                                                @error('country')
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
                                            <button type="submit" class="btn btn-primary me-1 mb-1">Update</button>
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