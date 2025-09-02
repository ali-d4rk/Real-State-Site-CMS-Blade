  <header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <!-- ***** Logo Start ***** -->
                    <a href="/" class="logo">
                        @if($setting->logo && $setting->logo !== "#")
                        <div class="col-2 col-md-1 ">
                            <a href="/">
                                <img class="w-100 active"src=" {{ file_exists(public_path('/storage/'.$setting->logo)) ? asset('/storage/'.$setting->logo) : asset($setting->logo) }}" alt="" data-bs-target="#Gallerycarousel" data-bs-slide-to="0" >
                            </a>
                        </div>
                        @else
                        <!-- <h1>Villa</h1> -->
                        <div class="col-2 col-md-1 ">
                            <a href="/">
                                <img class="w-100 active" src="logo.png" data-bs-target="#Gallerycarousel" data-bs-slide-to="0">
                            </a>
                        </div>
                        @endif
                    </a>
                    <!-- ***** Logo End ***** -->
                    <!-- ***** Menu Start ***** -->
                    <ul class="nav">
                      <li><a href=" {{ route('home') }}" class="{{ Route::is('home') ? 'active' : '' }}">Home</a></li>
                      <li><a href=" {{ route('properties') }} " class="{{ Route::is('properties') ? 'active' : '' }}" >Properties</a></li>
                      <li><a href=" {{ route('contact_us') }} " class="{{ Route::is('contact_us') ? 'active' : '' }}" >Contact Us</a></li>
                      <li><a href="{{ route('contact_us') }}"><i class="fa fa-calendar"  ></i> Schedule a visit</a></li>
                  </ul>   
                    <a class='menu-trigger'>
                        <span>Menu</span>
                    </a>
                    <!-- ***** Menu End ***** -->
                </nav>
            </div>
        </div>
    </div>
  </header>