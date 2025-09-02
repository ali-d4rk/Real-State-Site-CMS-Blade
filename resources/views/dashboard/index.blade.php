@extends('dashboard.layouts.app')

@section('title', 'Dashboard - Mazer Admin Dashboard')

@section('content')
<div class="page-heading">
    <h3>Profile Statistics</h3>
</div>
<div class="page-content">
    <section class="row">
        <div class="col-12 col-lg-9">
            <div class="row">
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div
                                    class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start"
                                >
                                    <div class="stats-icon purple mb-2">
                                        <i class="iconly-boldCategory"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">
                                        Categories
                                    </h6>
                                    <h6 class="font-extrabold mb-0">{{ $count['categories'] }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div
                                    class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start"
                                >
                                    <div class="stats-icon blue mb-2">
                                        <i class="iconly-boldHome"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Properties</h6>
                                    <h6 class="font-extrabold mb-0">{{ $count['properties'] }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div
                                    class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start"
                                >
                                    <div class="stats-icon green mb-2">
                                        <i class="iconly-boldMessage"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Contacts</h6>
                                    <h6 class="font-extrabold mb-0">{{ $count['contacts'] }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div
                                    class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start"
                                >
                                    <div class="stats-icon red mb-2">
                                        <i class="iconly-boldInfo-Circle"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">FAQs</h6>
                                    <h6 class="font-extrabold mb-0">{{ $count['faqs'] }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">

                
                <div class="col-12 col-xl-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Latest Contacts</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-lg">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Subject</th>
                                            <th>Message</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recent_messages as $message)

                                        <tr>
                                            <td>{{$message->full_name}}</td>
                                            <td>{{$message->subject}}</td>
                                            <td>{{$message->message}}</td>
                                            <td>{{$message->created_at}}</td>
                                        </tr>

                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-6">

                </div>
            </div>
        </div>
        <div class="col-12 col-lg-3">
            <div class="card">
                <div class="card-header">
                    <h4>Categories</h4>
                </div>
                <div class="card-body">
                    @foreach($categories as $category )
                    <div class="row">
                        <div class="col-7">
                            <div class="d-flex align-items-center">
                                <svg
                                    class="bi text-primary"
                                    width="32"
                                    height="32"
                                    fill="blue"
                                    style="width: 10px"
                                >
                                    <use
                                        xlink:href="{{ asset('admin_assets/static/images/bootstrap-icons.svg#circle-fill') }}"
                                    />
                                </svg>
                                <h5 class="mb-0 ms-3">{{$category->name}}</h5>
                            </div>
                        </div>
                        <div class="col-5">
                            <h5 class="mb-0 text-end">{{ $category->properties->count() }}</h5>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

    </section>
</div>

@endsection

@section('script')
    <!-- Need: Apexcharts -->
    <script src="{{ asset('admin_assets/extensions/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('admin_assets/static/js/pages/dashboard.js') }}"></script>
@endsection