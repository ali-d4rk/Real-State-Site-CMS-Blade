@extends('dashboard.layouts.app')

@section('title','Dashboard - Items')



<!-- Using Compnent instead of separate it as partials -->

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>HomePage Video Section</h3>
                <p class="text-subtitle text-muted">u can edit all configrations of Video Section here</p>
            </div>
            <x-breadcrumb pagetitle="Home Page Video Section" />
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
                        <h4 class="card-title">Edit Home Video Setting</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form form-vertical" enctype="multipart/form-data" action="{{ route('home.video.update') }}" method="post">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-12">

                                            <div class="divider">
                                                <div class="divider-text">Please select the video source</div>
                                            </div>

                                            {{-- Video Source --}}
                                            <div class="col-12">
                                                <div class="form-group has-icon-left">
                                                    <label for="basicSelect">Video Source</label>
                                                    <fieldset class="form-group">
                                                        <select class="form-select" name="source" id="basicSelect">
                                                            <option value="" >Choose Source</option>
                                                            <option value="upload" {{ old('source', $video->source ?? '') == 'upload' ? 'selected' : '' }}>Upload</option>
                                                            <option value="iframe" {{ old('source', $video->source ?? '') == 'iframe' ? 'selected' : '' }}>Iframe</option>
                                                        </select>
                                                    </fieldset>
                                                    @error('source')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row align-items-center">
                                                {{-- Video Upload --}}
                                                <div class="col-6 col-md-6">
                                                    <div class="form-group has-icon-left">
                                                        <label for="video">Video (Upload)</label>
                                                        <div class="position-relative">
                                                            <input type="file" name="video" id="video" accept="video/*" class="form-control">
                                                        </div>
                                                        @error('video')
                                                            <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <br>

                                        {{-- Video Iframe --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="video_iframe">Video Iframe</label>
                                                <div class="position-relative">
                                                    <input type="text" name="video_iframe" 
                                                        value="{{ old('video_iframe', $video->video ?? '') }}" 
                                                        class="form-control" placeholder="Insert Video Iframe Here" id="video_iframe">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-phone"></i>
                                                    </div>
                                                </div>
                                                @error('video_iframe')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Existing video preview --}}
                                        @if(isset($video->video))
                                            @if(Storage::disk('public')->exists($video->video))
                                                <video width="400" controls>
                                                    <source src="{{ asset('storage/' . $video->video) }}" type="video/mp4">
                                                    Your browser does not support HTML video.
                                                </video>
                                            @else
                                                {!! $video->video !!}
                                            @endif
                                        @endif

                                        <div class="divider">
                                            <div class="divider-text">Title</div>
                                        </div>

                                        {{-- Title --}}
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="title">Title</label>
                                                <div class="position-relative">
                                                    <input type="text" name="title" 
                                                        value="{{ old('title', $video->title ?? '') }}" 
                                                        class="form-control" placeholder="Title" id="title">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-phone"></i>
                                                    </div>
                                                </div>
                                                @error('title')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="divider">
                                            <div class="divider-text">Achievements</div>
                                        </div>

                                        {{-- Achievements --}}
                                        <div class="col-12">
                                            <div class="row">
                                                @foreach($achievements as $index => $achievement)
                                                    <div class="col-md-6 mb-4">
                                                        <div class="p-3 border rounded bg-light">
                                                            <div class="mb-2">
                                                                <h6>Achievement Title</h6>
                                                                <input class="form-control" type="text" 
                                                                    name="achiev_title_{{ $index }}" 
                                                                    value="{{ old('achiev_title_'.$index, $achievement['title'] ?? '') }}" 
                                                                    placeholder="Enter title">
                                                                @error('achiev_title_'.$index)
                                                                    <small class="text-danger">{{ $message }}</small>
                                                                @enderror
                                                            </div>
                                                            <div>
                                                                <h6>Achievement Value</h6>
                                                                <input class="form-control" type="text" 
                                                                    name="achiev_num_{{ $index }}" 
                                                                    value="{{ old('achiev_num_'.$index, $achievement['num'] ?? '') }}" 
                                                                    placeholder="Enter value">
                                                                @error('achiev_num_'.$index)
                                                                    <small class="text-danger">{{ $message }}</small>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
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