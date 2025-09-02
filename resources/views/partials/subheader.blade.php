  <div class="sub-header">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 col-md-8">
          <ul class="info">
            <li><i class="fa fa-envelope"></i> {{$setting->email}} </li>
            <li><i class="fa fa-map"></i> {{$setting->location}} </li>
          </ul>
        </div>
        <div class="col-lg-4 col-md-4">
          <ul class="social-links">
            <li><a href="{{$setting->social_facebook}}" target="_blank" ><i class="fab fa-facebook"></i></a></li>
            <li><a href="{{$setting->social_x}}" target="_blank" ><i class="fab fa-twitter"></i></a></li>
            <li><a href="{{$setting->social_linkedin}}" target="_blank" ><i class="fab fa-linkedin"></i></a></li>
            <li><a href="{{$setting->social_instagram}}" target="_blank" ><i class="fab fa-instagram"></i></a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>