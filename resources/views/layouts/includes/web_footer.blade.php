<footer id="foot_nav" class="footer sec_pd">
    <div class="container">
      <div class="row">
        <div class="col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-12 mt-xl-0 mt-4">
          <div>
            <ul class="ft_ul mb-0 text-center text-md-start">
                <li>
                  <span><img src="{{asset('/web_assets/images/header/logo.webp')}}" class="ft-logo"/></span>
                </li>
            </ul>
            <div class="footer_social mt-lg-5 mt-4 mb-4 text-center text-md-start">
              {{-- @forelse($socialmedia as $media)
                                  <a href="{{$media->link}}">
                                  <img src="{{asset('web_assets/images/logo/ft_'.$media->name.'.png')}}" class="ft_soc me-3" loading="lazy" alt=""/>
                                 </a>
                                 --}}


                                {{-- @empty --}}
                                <a href="https://www.facebook.com/" class="me-2 ">
                                    <img src="{{ asset('web_assets/images/logo/ft_facebook.png') }} " alt=""
                                        loading="lazy" class="mq_soc_icon" />
                                </a>

                                <a href="https://www.instagram.com/" class="me-2 ">
                                    <img src="{{ asset('web_assets/images/logo/ft_instagram.png') }} " alt=""
                                        loading="lazy" class="mq_soc_icon" />
                                </a>
                                <a href="https://web.whatsapp.com/" class="">
                                    <img src="{{ asset('web_assets/images/logo/ft_whatsapp.png') }}" alt=""
                                        loading="lazy" class="mq_soc_icon" />
                                </a>
                                {{-- @endforelse --}}


            </div>
          </div>
        </div>
        <div class="col-xxl-4 col-xl-4 col-lg-6 col-md-6 col-sm-12 mt-xl-0 mt-4">
          <div>
            <h4 class="ft_title mb-3">Explore</h4>
            <ul class="ft_ul mb-0 li_twocol">
              <li id="" class="reservenow ft_link">Reserve Now</li>
              <li id="" class="ft_link"><a href="{{ route('gallery') }}">Gallery</a></li>
              <li id="" class="ft_link"><a href="{{ route('menu') }}">Our Menu</a></li>
              <li id="about" class="ft_link"><a href="{{ route('about') }}">About</a></li>
              <li id="contact" class="ft_link"><a href="{{ route('contact') }}">Contact Us</a></li>
              <li id="privacy" class="ft_link"><a href="{{ route('privacy-policy') }}">Privacy policy</a></li>
              <li id="terms" class="ft_link"><a href="{{ route('terms-conditions') }}">Terms & conditions</a></li>
            </ul>
          </div>
        </div>
        <div class="col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-12 mt-xl-0 mt-4">
          <div>
            <h4 class="ft_title mb-3">Opening Hours</h4>
            <ul class="ft_ul mb-0">

                <li>
                <p class="mb-2"><b>Weekdays</b></p>
                <div><span class="me-3">Mon - Fri</span>{{$openings->weekday_op_time ?? ''}} - {{$openings->Weekday_cl_time ?? ''}}</div>

              </li>
              <li>
                <p class="mb-2"><b>Weekends</b></p>
                <div> <span class="me-3">Sat - Sun</span>{{$openings->Weekend_op_time ?? ''}} - {{$openings->Weekend_cl_time ?? ''}}</div>

              </li>
            </ul>
          </div>
        </div>
        <div class="col-xxl-2 col-xl-2 col-lg-6 col-md-6 col-sm-12 mt-xl-0 mt-4">
          <div>
            <h4 class="ft_title mb-3">Address</h4>
            <ul class="ft_ul mb-0">
              <li>
                <p class="mb-2"><b>Headquarters</b></p>
                  <address class="mb-0">
                 {{ $openings->address }}
                </address>
              </li>
            </ul>
          </div>
        </div>
        <hr class="copyright_sep">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-7 m-auto" id="copyright">
          <p class="text-center mute_text mb-0" style="font-size: 14px;">{{!isset($copyright->company_name) ? "" : "$copyright->company_name"}} © Copyright {{ !isset($copyright->year) ? "" : "$copyright->year"}}. All rights reserved </p>
        </div>
      </div>
    </div>
  </footer>
