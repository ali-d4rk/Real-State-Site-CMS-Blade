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
                <h3>Contact Us</h3>
                <p class="text-subtitle text-muted"> Here is contain all message from contact us page </p>
            </div>
            
            <x-breadcrumb pagetitle="Contact Us" />
        </div>
    </div>
    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    Simple Datatable
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Meassge</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($messages as $message)

                        <tr>
                            <td>{{$message->id}}</td>
                            <td>{{$message->full_name}}</td>
                            <td>{{$message->email}}</td>
                            <td>{{$message->subject}}</td>
                            <td>{{$message->message}}</td>
                            <td>{{$message->created_at}}</td>
                            <td >
                                <a href="{{ route('contacts.change_status',$message->id) }}">
                                    @if($message->status == 0)
                                        <span  class="badge bg-danger">Read</span>
                                    @else
                                        <span  class="badge bg-success">Un Read</span>
                                    @endif
                                </a>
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