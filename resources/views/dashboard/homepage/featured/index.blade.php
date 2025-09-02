@extends('dashboard.layouts.app')

@section('title','Dashboard - Items')



<!-- Using Compnent instead of separate it as partials -->

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>HomePage Featured Section</h3>
                <p class="text-subtitle text-muted">u can edit all configrations of Featured Section here</p>
            </div>
            <x-breadcrumb pagetitle="Featured" />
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
                            <form class="form form-vertical" enctype="multipart/form-data" action="{{ route('home.featured.update') }}" method="post">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row align-items-center">

                                                {{-- Image --}}
                                                <div class="col-6 col-md-6">
                                                    <div class="form-group has-icon-left">
                                                        <label for="mobile-id-icon">Image</label>
                                                        <div class="position-relative">
                                                            <input type="file" name="image" class="image-preview-filepond">
                                                        </div>
                                                        @error('image')
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                                
                                                {{-- Preview old image --}}
                                                @if(isset($features->image))
                                                    <div class="col-6 col-md-4 mt-3 mt-md-0">
                                                        <a href="#">
                                                            <img class="w-100 active" src="{{ file_exists(public_path('/storage/'.$features->image)) ? asset('/storage/'.$features->image) : asset($features->image) }}" data-bs-target="#Gallerycarousel" data-bs-slide-to="0">
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <br>

                                        {{-- Hook --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="mobile-id-icon">Hook</label>
                                                <div class="position-relative">
                                                    <input type="text" name="hook" 
                                                        value="{{ old('hook', $features->hook) }}" 
                                                        class="form-control" placeholder="Hook" id="mobile-id-icon">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-phone"></i>
                                                    </div>
                                                </div>
                                                @error('hook')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="divider">
                                            <div class="divider-text">Specifications</div>
                                        </div>

                                        {{-- Specifications --}}
                                        <div class="col-12">
                                            <div class="row">

                                                <div class="col-sm-6">
                                                    <h6>Total Flat Space</h6>
                                                    <input class="form-control" type="text" name="spec_size" value="{{ old('spec_size', $Specifications[0]['description']) }}" placeholder="Size">
                                                    @error('spec_size')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                                <div class="col-sm-6">
                                                    <h6>Contract</h6>
                                                    <input class="form-control" type="text" name="spec_contract" value="{{ old('spec_contract', $Specifications[1]['description']) }}" placeholder="Contract">
                                                    @error('spec_contract')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                                <div class="col-sm-6">
                                                    <h6>Payment</h6>
                                                    <input class="form-control" type="text" name="spec_payment" value="{{ old('spec_payment', $Specifications[2]['description']) }}" placeholder="Payment">
                                                    @error('spec_payment')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                                <div class="col-sm-6">
                                                    <h6>Safety</h6>
                                                    <input class="form-control" type="text" name="spec_saftey" value="{{ old('spec_saftey', $Specifications[3]['description']) }}" placeholder="Safety">
                                                    @error('spec_saftey')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                            </div>
                                        </div>

                                        <div class="divider">
                                            <div class="divider-text">Set Property from our properties</div>
                                        </div>

                                        {{-- Property dropdown --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="email-id-icon">Featured Property</label>
                                                <fieldset class="form-group">
                                                    <select name="property_id" class="form-select" id="basicSelect">
                                                        <option value="">Choose Property</option>
                                                        @foreach($properties as $id => $title)
                                                            <option value="{{ $id }}"> {{ $title }}</option>                                                               {{ $title }}
                                                        @endforeach
                                                    </select>
                                                    @error('property_id')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </fieldset>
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