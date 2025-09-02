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
                <h3>All Properties</h3>
                <p class="text-subtitle text-muted">This is a properties</p>
            </div>
            
            <x-breadcrumb pagetitle="DataTable" />
        </div>
    </div>
    <section class="section">
        <div class="card">
            @if(session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
            @endif
            <a href="{{ route('properties.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> Add New Property
            </a>
            <div class="card-header">
            </div>
            <div class="card-body">
                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Category</th>
                            <th>Sub-Category</th>
                            <th>Price</th>
                            <th>Title</th>
                            <th>Address</th>
                            <th>Description</th>
                            <th>Area</th>
                            <th>Payment</th>
                            <th>Contact</th>
                            <th>Safety</th>
                            <th>Bedrooms</th>
                            <th>Bathrooms</th>
                            <th>Floor</th>
                            <th>Parking</th>
                            <th>Add At</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($properties as $property)
                        <tr>
                            <td>{{$property->id}}</td>
                            <td>{{$property->category->name}}</td>
                            <td>{{$property->sub_category }}</td>
                            <td>{{$property->price}}</td>
                            <td>{{$property->title}}</td>
                            <td>{{$property->address}}</td>
                            <td>
                                <textarea class="form-control" rows="3" readonly>{{ $property->description }}</textarea>
                            </td>
                            <td>{{$property->area}}</td>
                            <td>{{$property->payment}}</td>
                            <td>{{$property->contact_status}}</td>
                            <td>{{$property->safety}}</td>
                            <td>{{$property->bedrooms}}</td>
                            <td>{{$property->bathrooms}}</td>
                            <td>{{$property->floor}}</td>
                            <td>{{$property->parking}}</td>
                            <td>{{$property->created_at}}</td>

                            <td>
                                <a href="{{ route('properties.edit', $property->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            </td>
                            <td>
                                <form action="{{ route('properties.destroy', $property->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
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