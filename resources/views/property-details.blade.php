@extends('layouts.site')

@section('title', 'Property Details - EstateFlow')

@section('content')

  <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb"><a href="#">Home</a>  /  {{ $property_details->category->name }}</span>
          <h3>{{ $property_details->sub_category }}</h3>
        </div>
      </div>
    </div>
  </div>

  <div class="single-property section">
    <div class="container">
      <div class="row">
        <div class="col-lg-8">
          <div class="main-image">
            <div id="propertyCarousel" class="carousel slide" data-bs-ride="carousel" style="max-width:800px; margin:0 auto;">
              <div class="carousel-inner">
                @foreach($property_details->images as $key => $image)
                  <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                    <img src="{{ file_exists(public_path('storage/'.$image->image_path)) ? asset('storage/'.$image->image_path) : asset($image->image_path) }}" 
                      class="d-block w-100"
                      style="height:300px; object-fit:cover; border-radius:8px;"
                      alt="Property Image">
                  </div>
                @endforeach
              </div>
              
              <button class="carousel-control-prev" type="button" data-bs-target="#propertyCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#propertyCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
              </button>
              
              <div class="carousel-indicators">
                @foreach($property_details->images as $key => $image)
                  <button type="button" data-bs-target="#propertyCarousel" data-bs-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}"></button>
                @endforeach
              </div>
            </div>


          </div>
          <div class="main-content">
            <span class="category">{{ $property_details->category->name }}</span>
            <h4>{{ $property_details->address }}</h4>
            <p> {{ $property_details->description }}</p>
          </div> 
          <div class="accordion" id="accordionExample">
            @foreach($faqs as $index => $faq)
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading{{$faq->id}}">
                    <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{$faq->id}}" aria-expanded="{{ $index == 0 ? 'true' : 'false' }}" aria-controls="collapse{{$faq->id}}">
                      {!! $faq->question !!}
                    </button>
                  </h2>
                  <div id="collapse{{$faq->id}}" class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}" aria-labelledby="heading{{$faq->id}}" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                      {!! $faq->answer !!}
                    </div>
                  </div>
                </div>
            @endforeach
          </div>
        </div>
        <div class="col-lg-4">
          <div class="info-table">
            <ul>
              <li>
                <img src="{{ asset('assets/images/info-icon-01.png') }}" alt="" style="max-width: 52px;">
                <h4>{{ $property_details->area }} m2<br><span>Area</span></h4>
              </li>
              <li>
                <img src="{{asset('assets/images/info-icon-02.png')}}" alt="" style="max-width: 52px;">
                <h4>Contract<br><span>{{ $property_details->contact_status }}</span></h4>
              </li>
              <li>
                <img src="{{asset('assets/images/info-icon-03.png')}}" alt="" style="max-width: 52px;">
                <h4>Payment<br><span>{{ $property_details->payment }}</span></h4>
              </li>
              <li>
                <img src="{{asset('assets/images/info-icon-04.png')}}" alt="" style="max-width: 52px;">
                <h4>Safety<br><span>{{ $property_details->safety }}</span></h4>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="section best-deal">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <div class="section-heading">
            <h6>| Best Deal</h6>
            <h2>Find Your Best Deal Right Now!</h2>
          </div>
        </div>
        <div class="col-lg-12">
          <div class="tabs-content">
            <div class="row">
              <div class="nav-wrapper ">
                <ul class="nav nav-tabs" role="tablist">
                  @foreach($best_deals as $best_deal)
                  
                  <li class="nav-item" role="presentation">
                    <button class="nav-link @if ($loop->first && $loop->first) show active @endif" id="{{ str_replace(' ', '', $best_deal->name) }}-tab" data-bs-toggle="tab" data-bs-target="#{{ str_replace(' ', '', $best_deal->name) }}" type="button" role="tab" aria-controls="{{ str_replace(' ', '', $best_deal->name) }}" aria-selected="true">{{$best_deal->name}}</button>
                  </li>
                  <!-- <li class="nav-item" role="presentation">
                    <button class="nav-link" id="villa-tab" data-bs-toggle="tab" data-bs-target="#villa" type="button" role="tab" aria-controls="villa" aria-selected="false">Villa House</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="penthouse-tab" data-bs-toggle="tab" data-bs-target="#penthouse" type="button" role="tab" aria-controls="penthouse" aria-selected="false">Penthouse</button>
                  </li> -->
                  @endforeach
                </ul>
              </div>              
              <div class="tab-content" id="myTabContent">
                @foreach($best_deals as $best_deal)
                @foreach($best_deal->properties as $property)
                <div class="tab-pane fade  @if ($loop->parent->first && $loop->first) show active @endif" id="{{ str_replace(' ', '', $best_deal->name) }}" role="tabpanel" aria-labelledby="{{ str_replace(' ', '', $best_deal->name) }}-tab">
                  <div class="row">
                    <div class="col-lg-3">
                      <div class="info-table">
                        <ul>
                          
                          <li>Total Flat Space <span>{{ $property->area }} m2</span></li>
                          <li>Floor number <span>{{ $property->floor }}</span></li>
                          <li>Number of rooms <span>{{ $property->bedrooms }}</span></li>
                          <li>Parking Available <span>{{ $property->parking }}</span></li>
                          <li>Payment Process <span>{{ $property->payment }}</span></li>
                        </ul>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      @if($property->images->first())
                          <img src=" {{ file_exists(public_path('/storage/'.$property->images->first()->image_path)) ? asset('/storage/'.$property->images->first()->image_path) : asset($property->images->first()->image_path) }}" alt="{{ $property->name }}" style="width:100%; height:200px; object-fit:cover; border-radius:8px;" >

                          <!-- <img src="{{ asset($property->images->first()->image_path) }}" alt="{{ $property->name }}"> -->
                      @else
                          <img src="{{ asset('assets/images/deal-01.jpg') }}" alt="No image available">
                      @endif
                    </div>
                    <div class="col-lg-3">
                      <h4>Extra Info About Property</h4>
                      {{ $property->description }}
                      
                      <div class="icon-button">
                        <a href="property-details.html"><i class="fa fa-calendar"></i> Schedule a visit</a>
                      </div>
                    </div>
                  </div>
                </div>

                @endforeach
                @endforeach

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

@endsection