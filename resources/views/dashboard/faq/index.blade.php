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
                <h3>All FAQs</h3>
                <p class="text-subtitle text-muted">This is a FAQs</p>
            </div>
            
            <x-breadcrumb pagetitle="FAQs" />
        </div>
    </div>
    <section class="section">
        <div class="card">
            @if(session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
            @endif
            <a href="{{ route('faqs.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> Add New Q&A
            </a>
            <div class="card-header">
            </div>
            <div class="card-body">
                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Question</th>
                            <th>Answer</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($faqs as $faq)
                        <tr>
                            <td>{{$faq->id}}</td>

                            <td>{{$faq->question}}</td>
                            
                            <td>
                                <textarea class="form-control" rows="3" readonly>{{ $faq->answer }}</textarea>
                            </td>

                            <td>
                                <a href="{{ route('faqs.edit', $faq->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            </td>
                            <td>
                                <form action="{{ route('faqs.destroy', $faq->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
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