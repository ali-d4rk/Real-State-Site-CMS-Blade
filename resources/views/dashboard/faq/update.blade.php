@extends('dashboard.layouts.app')

@section('title','Dashboard - Items')



<!-- Using Compnent instead of separate it as partials -->

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>FAQs</h3>
                <p class="text-subtitle text-muted"></p>
            </div>
            <x-breadcrumb pagetitle="FAQs" />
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
                <a href="{{ route('faqs.index') }}" class="btn btn-primary">
                    <i class="fa fa-plus"></i> All FAQs
                </a>
                <div class="card-header">
                        <h4 class="card-title">Update Question and Answer</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form form-vertical" enctype="multipart/form-data" 
                                action="{{ route('faqs.update' , $faq->id) }}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">

                                                {{-- Question --}}
                                                <label for="question">Question</label>
                                                <div class="position-relative mb-3">
                                                    <textarea name="question" 
                                                            class="form-control editor @error('question') is-invalid @enderror" 
                                                            placeholder="Enter Question" 
                                                            id="question" 
                                                            rows="4">{{ old('question', $faq->question ?? '') }}</textarea>

                                                    <div class="form-control-icon">
                                                        <i class="bi bi-blockquote-left"></i>
                                                    </div>

                                                    @error('question')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                                {{-- Answer --}}
                                                <label for="answer">Answer</label>
                                                <div class="position-relative mb-3">
                                                    <textarea name="answer" 
                                                            class="form-control editor @error('answer') is-invalid @enderror" 
                                                            placeholder="Enter Answer"  
                                                            id="answer" 
                                                            rows="4">{{ old('answer', $faq->answer ?? '') }}</textarea>

                                                    <div class="form-control-icon">
                                                        <i class="bi bi-blockquote-left"></i>
                                                    </div>

                                                    @error('answer')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                            </div>
                                        </div>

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