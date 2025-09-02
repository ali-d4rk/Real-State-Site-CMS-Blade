@extends('layouts.site')

@section('title', 'Properties - EstateFlow')

@section('content')
  <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="#">Home</a> / Properties</span>
          <h3>Properties</h3>
        </div>
      </div>
    </div>
  </div>

  <div class="section properties">
    <div class="container">
      <ul class="properties-filter">
        <li>
          <a class="is_active" href="#!" data-filter="*">Show All</a>
        </li>
        @foreach($categories as $category)
        <li>
          <a href="#!" data-filter=".{{$category->id}}">{{$category->name}}</a>
        </li>
        @endforeach
      </ul>
      <div class="row properties-box">
        @foreach($properties as $property)
        <div class="col-lg-4 col-md-6 align-self-center mb-30 properties-items col-md-6 {{ $property->category->id }}">
          <div class="item">
            <a href="{{ route('property_details',$property->id) }}">
              <img src=" {{ file_exists(public_path('/storage/'.$property->images->first()->image_path)) ? asset('/storage/'.$property->images->first()->image_path) : asset($property->images->first()->image_path) }}" alt="" style="width:100%; height:200px; object-fit:cover; border-radius:8px;" >
              <!-- <img src="{{ 'storage'.asset($property->images->first()->image_path ?? 'assets/images/default.jpg') }}" alt="Property"> -->
            </a>
            <span class="category">{{ $property->sub_category }}</span>
            <h6>${{ $property->price }}</h6>
            <h4><a href="{{ route('property_details',$property->id) }}">{{ $property->address }}</a></h4>
            <ul>
              <li>Bedrooms: <span>{{ $property->bedrooms }}</span></li>
              <li>Bathrooms: <span>{{ $property->bathrooms }}</span></li>
              <li>Area: <span>{{ $property->area }}m2</span></li>
              <li>Floor: <span>{{ $property->floor }}</span></li>
              <li>Parking: <span>{{ $property->parking }} spots</span></li>
            </ul>
            <div class="main-button">
              <a href="{{ route('property_details',$property->id) }}">Schedule a visit</a>
            </div>
          </div>
        </div>
        @endforeach
      </div>

      <div class="row">
        <div class="col-lg-12">
          <ul class="pagination">
            {{ $properties->links() }}
          </ul>
        </div>
      </div>

      
    </div>
  </div>

@endsection