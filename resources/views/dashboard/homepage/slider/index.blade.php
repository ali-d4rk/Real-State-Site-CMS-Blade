@extends('dashboard.layouts.app')

@section('title','Dashboard - Items')

@section('style')

<link rel="stylesheet" href="{{ asset('admin_assets/extensions/simple-datatables/style.css') }}">
<link rel="stylesheet" href="{{ asset('admin_assets/compiled/css/table-datatable.css') }}">

@endsection

<!-- Using Compnent instead of separate it as partials -->

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>All Slider</h3>
                <p class="text-subtitle text-muted">This is a sliders that in home page</p>
            </div>
            
            <x-breadcrumb pagetitle="Slider" />
        </div>
    </div>
    <section class="section">
        <div class="card">
            @if(session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
            @endif
            <a href="{{ route('slider.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> Add New Slider
            </a>
            <div class="card-header">
            </div>
            <div class="card-body">
                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Slider</th>
                            <th>Title</th>
                            <th>Country</th>
                            <th>City</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sliders as $slider)
                        <tr>
                            <td>{{$slider->id}}</td>
                            <td>
                                <img src="{{ asset('storage/' . $slider->background) }}" alt="Background" style="width: 100px; height: auto;">
                            </td>
                            <td>{{$slider->title}}</td>
                            <td>{{$slider->country}}</td>
                            <td>{{$slider->city}}</td>
                            <td>
                                <a href="{{ route('slider.edit', $slider->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            </td>
                            <td>
                                <form action="{{ route('slider.destroy', $slider->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </section>
</div>
@endsection

@section('script')
    <script src="{{ asset('admin_assets/extensions/simple-datatables/umd/simple-datatables.js') }}"></script>
    <script src="{{ asset('admin_assets/static/js/pages/simple-datatables.js') }}"></script>

@endsection