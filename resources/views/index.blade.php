@extends('layouts.site')

@section('title', 'EstateFlow - Real Estate ')

@section('content')


   @if(session('success'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.addEventListener('load', function () {
            setTimeout(function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: '{{ session('success') }}',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#f35525',
                });
            }, 500);
        });
    </script>
  @endif
  @if($errors->any())
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <script>
          window.addEventListener('load', function () {
              setTimeout(function () {
                  Swal.fire({
                      icon: 'error',
                      title: 'Send Error, Please Resend Again',
                      html: `{!! implode('<br>', $errors->all()) !!}`,
                      confirmButtonText: 'OK',
                      confirmButtonColor: '#f35525',
                  });
              }, 500);
          });
      </script>
  @endif


  <div class="main-banner">
    <div class="owl-carousel owl-banner">
      @foreach($sliders as $slider)
        <div class="item item-{{ $loop->iteration }}" style="background-image: url('{{ asset('storage/' . $slider->background) }}'); background-size: cover; background-position: center;">
        <div class="header-text">
          <span class="category">{{$slider->city}}, <em>{{$slider->country}}</em></span>
          <h2>{{$slider->title}}</h2>
        </div>
      </div>
      @endforeach

    </div>
  </div>

  <div class="featured section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <div class="left-image">
            <img src=" {{ file_exists(public_path('/storage/'.$features->image)) ? asset('/storage/'.$features->image) : asset($features->image) }}" alt="">
            <a href="/"><img src="assets/images/featured-icon.png" alt="" style="max-width: 60px; padding: 0px;"></a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="section-heading">
            <h6>| Featured</h6>
            <h2> {{ $features->hook }}</h2>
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
        <div class="col-lg-3">
          <div class="info-table">
            <ul>
              <li>
                <img src="assets/images/info-icon-01.png" alt="" style="max-width: 52px;">
                <h4> {{$features_spc[0]->description}} <br><span>Total Flat Space</span></h4>
              </li>
              <li>
                <img src="assets/images/info-icon-02.png" alt="" style="max-width: 52px;">
                <h4>Contract<br><span> {{$features_spc[1]->description}} </span></h4>
              </li>
              <li>
                <img src="assets/images/info-icon-03.png" alt="" style="max-width: 52px;">
                <h4>Payment<br><span> {{$features_spc[2]->description}} </span></h4>
              </li>
              <li>
                <img src="assets/images/info-icon-04.png" alt="" style="max-width: 52px;">
                <h4>Safety<br><span> {{$features_spc[3]->description}} </span></h4>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="video section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 offset-lg-4">
          <div class="section-heading text-center">
            <h6>| Video View</h6>
            <h2>Get Closer View & Different Feeling</h2>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="video-content">
    <div class="container">
      <div class="row">
        <div class="col-lg-10 offset-lg-1">
          <!-- <div class="video-frame">
            <img src="assets/images/video-frame.jpg" alt="">
            <a href="https://youtube.com" target="_blank"><i class="fa fa-play"></i></a>
          </div> -->

          <div class="video-frame d-flex justify-content-center">
            @if(isset($video->video))
              @if(Storage::disk('public')->exists($video->video))
                <video  playsinline controls style="width: 100%; max-width: 900px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.3);">                  <source src="{{ asset('storage/' . $video->video) }}" type="video/mp4">
                  Your browser does not support HTML video.
                </video>
              @else
                <div style="width: 100%; max-width: 900px;">
                  {!! $video->video !!}
                </div>
              @endif
            @endif
          </div>

        </div>
      </div>
    </div>
  </div>

  <div class="fun-facts">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="wrapper">
            <div class="row">

              <!-- Before Component -->

              <!-- <div class="col-lg-4">
                <div class="counter">
                  <h2 class="timer count-title count-number" data-to="34" data-speed="1000"></h2>
                   <p class="count-text ">Buildings<br>Finished Now</p>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="counter">
                  <h2 class="timer count-title count-number" data-to="12" data-speed="1000"></h2>
                  <p class="count-text ">Years<br>Experience</p>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="counter">
                  <h2 class="timer count-title count-number" data-to="24" data-speed="1000"></h2>
                  <p class="count-text ">Awwards<br>Won 2023</p>
                </div>
              </div> -->


              <!-- After Component -->
              <x-key-points datato="{{$achievements[0]['num']}}" word1="{{$achievements[0]['title']}}" />
              <x-key-points datato="{{$achievements[1]['num']}}" word1="{{$achievements[1]['title']}}" />
              <x-key-points datato="{{$achievements[2]['num']}}" word1="{{$achievements[2]['title']}}" />


            </div>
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
                          <img src="{{ asset($property->images->first()->image_path) }}" alt="{{ $property->name }}">
                      @else
                          <img src="{{ asset('assets/images/deal-01.jpg') }}" alt="No image available">
                      @endif
                    </div>
                    <div class="col-lg-3">
                      <h4>Extra Info About Property</h4>
                      {{ $property->description }}
                      
                      <div class="icon-button">
                        <a href="{{ route('contact_us') }}"><i class="fa fa-calendar"></i> Schedule a visit</a>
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

  <div class="properties section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 offset-lg-4">
          <div class="section-heading text-center">
            <h6>| Properties</h6>
            <h2>We Provide The Best Property You Like</h2>
          </div>
        </div>
      </div>
      <div class="row">
        @foreach($properties as $property)
        <div class="col-lg-4 col-md-6"> 
          <div class="item">
            <a href="{{ route('property_details',$property->id) }}">
                      @if($property->images->first())
                          <img src=" {{ file_exists(public_path('/storage/'.$property->images->first()->image_path)) ? asset('/storage/'.$property->images->first()->image_path) : asset($property->images->first()->image_path) }}" alt="{{ $property->name }}">
                      @else
                          <img src="{{ asset('assets/images/deal-01.jpg') }}" alt="No image available">
                      @endif
            </a>
            <span class="category">{{ $property->sub_category }}</span>
            <h6>${{ $property->price }}</h6>
            <h4><a href="{{ route('property_details',$property->id) }}">{{ $property->address }}</a></h4>
            <ul>
              <li>Bedrooms: <span>{{ $property->bedrooms }}</span></li>
              <li>Bathrooms: <span>{{ $property->bathrooms }}</span></li>
              <li>Area: <span>{{ $property->area }}m2</span></li>
              <li>Floor: <span>{{ $property->floor }}</span></li>
              <li>Parking: <span>{{ $property->parking }}</span></li>
            </ul>
            <div class="main-button">
              <a href="{{ route('property_details',$property->id) }}">Schedule a visit</a>
            </div>
          </div>
        </div>
        @endforeach


      </div>
    </div>
  </div>

  <div class="contact section">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 offset-lg-4">
          <div class="section-heading text-center">
            <h6>| Contact Us</h6>
            <h2>Get In Touch With Our Agents</h2>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="contact-content">
    <div class="container">
      <div class="row">
        <div class="col-lg-7">
          <div id="map">
            @if($setting->google_location)
                  {!!$setting->google_location!!}
            @else
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12469.776493332698!2d-80.14036379941481!3d25.907788681148624!2m3!1f357.26927939317244!2f20.870722720054623!3f0!3m2!1i1024!2i768!4f35!3m3!1m2!1s0x88d9add4b4ac788f%3A0xe77469d09480fcdb!2sSunny%20Isles%20Beach!5e1!3m2!1sen!2sth!4v1642869952544!5m2!1sen!2sth" width="100%" height="500px" frameborder="0" style="border:0; border-radius: 10px; box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.15);" allowfullscreen=""></iframe>
            @endif
          </div>
          <div class="row">
            <div class="col-lg-6">
              <div class="item phone">
                <img src="assets/images/phone-icon.png" alt="" style="max-width: 52px;">
                <h6>{{$setting->phone}}<br><span>Phone Number</span></h6>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="item email">
                <img src="assets/images/email-icon.png" alt="" style="max-width: 52px;">
                <h6>{{$setting->email}}<br><span>Business Email</span></h6>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-5">
          <form id="contact-form" action="{{ route('contact_us.store') }}" method="post">
            @csrf

            @if(session('success'))
                <div class="alert alert-success text-center">
                  {{ session('success') }}
                </div>
            @endif


            <div class="row">
              <div class="col-lg-12">
                <fieldset>
                  <label for="full_name">Full Name</label>
                  @error('full_name')
                    <div class="alert alert-danger text-center">{{ $message }}</div>
                  @enderror
                  <input type="full_name" name="full_name" id="name" placeholder="Your Name..." value="{{ old('full_name') }}"   autocomplete="on" required>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="email">Email Address</label>
                  @error('email')
                    <div class="alert alert-danger text-center">{{ $message }}</div>
                  @enderror
                  <input type="text" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="Your E-mail..." value="{{ old('email') }}" required="">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="subject">Subject</label>
                  @error('subject')
                      <div class="alert alert-danger text-center">{{ $message }}</div>
                  @enderror
                  <input type="subject" name="subject" id="subject" placeholder="Subject..." value="{{ old('subject') }}" autocomplete="on" >
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <label for="message">Message</label>
                  @error('message')
                    <div class="alert alert-danger text-center">{{ $message }}</div>
                  @enderror
                  <textarea name="message" id="message" placeholder="Your Message">{{ old('message') }}</textarea>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" class="orange-button">Send Message</button>
                </fieldset>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>



@endsection

