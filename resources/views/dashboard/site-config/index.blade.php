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
            <x-breadcrumb pagetitle="Site Config" />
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
                <div class="card-header">
                        <h4 class="card-title">Edit Site Setting</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form form-vertical" enctype="multipart/form-data" action="{{ route('site-config.update') }}" method="post">
                                @csrf

                                <div class="form-body">
                                    <div class="row">
                                        {{-- Logo Upload --}}
                                        <div class="col-6 col-md-6">
                                            <div class="form-group has-icon-left">
                                                <label for="logo">Logo</label>
                                                <div class="position-relative">
                                                    <input type="file" name="logo" class="image-preview-filepond">
                                                </div>
                                                @if($errors->has('logo'))
                                                    <small class="text-danger">{{ $errors->first('logo') }}</small>
                                                @endif
                                            </div>
                                        </div>


                                        <div class="col-6 col-md-4 mt-3 mt-md-0">
                                            <a href="#">
                                                <img class="w-100 active" src=" {{ file_exists(public_path('storage/'.$setting->logo)) ? asset('/storage/'.$setting->logo) : asset($setting->logo)}}" data-bs-target="#Gallerycarousel" data-bs-slide-to="0">
                                            </a>
                                        </div>


                                        {{-- Mobile --}}
                                        <div class="col-12 mt-3">
                                            <div class="form-group has-icon-left">
                                                <label for="mobile">Mobile</label>
                                                <div class="position-relative">
                                                    <input type="text" name="mobile" value="{{ old('mobile', $setting->phone) }}" 
                                                        class="form-control" placeholder="Mobile" id="mobile">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-phone"></i>
                                                    </div>
                                                </div>
                                                @error('mobile')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Email --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="email">Email</label>
                                                <div class="position-relative">
                                                    <input type="text" name="email" value="{{ old('email', $setting->email) }}" 
                                                        class="form-control" placeholder="Email" id="email">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-envelope"></i>
                                                    </div>
                                                </div>
                                                @error('email')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Location --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="location">Location</label>
                                                <div class="position-relative">
                                                    <input type="text" name="location" value="{{ old('location', $setting->location) }}" 
                                                        class="form-control" placeholder="Google Embed URL" id="location">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-geo-alt"></i>
                                                    </div>
                                                </div>
                                                @error('location')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Google Location --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="google_location">Google Location</label>
                                                <div class="position-relative">
                                                    <input type="text" name="google_location" value="{{ old('google_location', $setting->google_location) }}" 
                                                        class="form-control" placeholder="Google Embed URL" id="google_location">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-geo-alt"></i>
                                                    </div>
                                                </div>
                                                @error('google_location')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Facebook --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="facebook">Facebook</label>
                                                <div class="position-relative">
                                                    <input type="text" name="facebook" value="{{ old('facebook', $setting->social_facebook) }}" 
                                                        class="form-control" placeholder="Facebook Link" id="facebook">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-facebook"></i>
                                                    </div>
                                                </div>
                                                @error('facebook')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Instagram --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="instagram">Instagram</label>
                                                <div class="position-relative">
                                                    <input type="text" name="instagram" value="{{ old('instagram', $setting->social_instagram) }}" 
                                                        class="form-control" placeholder="Instagram Link" id="instagram">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-instagram"></i>
                                                    </div>
                                                </div>
                                                @error('instagram')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Linkedin --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="linkedin">LinkedIn</label>
                                                <div class="position-relative">
                                                    <input type="text" name="linkedin" value="{{ old('linkedin', $setting->social_linkedin) }}" 
                                                        class="form-control" placeholder="Linkedin Link" id="linkedin">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-linkedin"></i>
                                                    </div>
                                                </div>
                                                @error('linkedin')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- X --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="x">X</label>
                                                <div class="position-relative">
                                                    <input type="text" name="x" value="{{ old('x', $setting->social_x) }}" 
                                                        class="form-control" placeholder="X Link" id="x">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-twitter-x"></i>
                                                    </div>
                                                </div>
                                                @error('x')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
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