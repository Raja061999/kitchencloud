@extends('layouts.web.web')
{{-- @push('page_dependancy_csses')
    <style>
        @import url('{{ asset('web_assets/css/main/bootstrap.min.css') }}');
        @import url('{{ asset('web_assets/css/main/owl.carousel.min.css') }}');
        @import url('{{ asset('web_assets/css/main/owl.theme.default.min.css') }}');
        @import url('{{ asset('web_assets/css/main/animate.min.css') }}');
        @import url('{{ asset('web_assets/css/main/fonts.css') }}');
        @import url('{{ asset('web_assets/css/others/foodmenu_card.css') }}');
        @import url('{{ asset('web_assets/css/others/dinechar_global_sec.css') }}');
        @import url('{{ asset('web_assets/css/main/fog.css') }}');
        @import url('{{ asset('web_assets/css/others/index.css') }}');
        @import url('{{ asset('asset/css/main/cus_scrollme.css') }}');
        @import url('{{ asset('asset/css/main/responsive.css') }}');
    </style>
@endpush --}}
@section('main_content')
    <section class="mq_bnr_ver_center pos_relative" style="">
        <div class="container banner_pd ">
            <div class="row align-items-center">
                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 ">
                    <div class="banner_col_wd col_radius pos_relative">
                        <div class="animate__animated animate__fadeInDown animate__delay-1s hidden leaf_left">
                            <img src="{{ asset('web_assets/images/logo/banner_icon/bnr_icon2.png') }}"
                                class="floatanim1 icon_wd" alt="" />
                        </div>
                        <div class="animate__animated animate__fadeInDown  animate__delay-2s hidden chili_center">
                            <img src="{{ asset('web_assets/images/logo/banner_icon/bnr_icon3.png') }}"
                                class="floatanim2 icon_wd" alt="" />
                        </div>
                        <h3 class="primary_color animatable fadeInUp">We serve the best</h3>
                        <p class="fs_18 animatable fadeInUp animated_delay custom_justify">Embark on a culinary adventure with us where every dish is a top-tier masterpiece, crafted from the freshest ingredients. We're dedicated to creating unforgettable dining experiences in Dubai's trendy urban hub. Whether it's a celebration or a casual gathering, Let’s Dine awaits as your destination for delectable moments.</p>
                        <button type="button"
                            class="reservenow btn common_btn mt-xl-3  animatable fadeInUp animated_delay1"
                            type="button">Reserve</button>
                        <div
                            class="d-flex mq-df mt-xl-5 mt-3 align-items-xl-end align-items-center animatable fadeInUp animated_delay2">
                            <div class="location me-xl-5 me-0 me-2">
                                <div calss="loc">
                                    <img src="{{ asset('/web_assets/images/logo/location.png') }}" alt=""
                                        class="me-2 mq_soc_icon" loading="lazy" />
                                </div>
                                <address class="fs_18 mb-0 ">
                                    <address class="mb-0">
                                        {{ $openings->address }}
                                       </address>
                                </address>
                            </div>
                            <div class="ms-md-2 ms-0 mt-md-0 mt-3">

                                {{-- @forelse($data as $media)


                                    <a href="{{ $media->link }}" class="me-2">
                                        <img src="{{ asset('web_assets/images/logo/'.$media->name.'.png') }}" alt=""
                                            loading="lazy" class="mq_soc_icon" />
                                            <div>{{$media->name}}</div>
                                    </a> --}}

                                {{-- <a href="#" class="me-2 ">
                                    <img src="{{ asset('web_assets/images/logo/instagram.png') }} " alt=""
                                        loading="lazy" class="mq_soc_icon" />
                                </a>
                                <a href="#" class="">
                                    <img src="{{ asset('web_assets/images/logo/whatsapp.png') }}" alt=""
                                        loading="lazy" class="mq_soc_icon" />
                                </a> --}}

                                {{-- @empty  --}}

                                <a href="https://www.facebook.com/" class="me-2 ">
                                    <img src="{{ asset('web_assets/images/logo/facebook.png') }} " alt=""
                                        loading="lazy" class="mq_soc_icon" />
                                </a>

                                <a href="https://www.instagram.com/" class="me-2 ">
                                    <img src="{{ asset('web_assets/images/logo/instagram.png') }} " alt=""
                                        loading="lazy" class="mq_soc_icon" />
                                </a>
                                <a href="https://web.whatsapp.com/" class="">
                                    <img src="{{ asset('web_assets/images/logo/whatsapp.png') }}" alt=""
                                        loading="lazy" class="mq_soc_icon" />
                                </a>
                               {{-- @endforelse  --}}

                            </div>
                        </div>
                        <div class="animate__animated animate__fadeInDown hidden animate__delay-0.9s chili_left">
                            <img src="{{ asset('web_assets/images/logo/banner_icon/bnr_icon4.png') }}"
                                class="floatanim3 icon_wd" alt="" />
                        </div>
                        <div class="animate__animated animate__fadeInDown hidden animate__delay-1s leaf_center">
                            <img src="{{ asset('web_assets/images/logo/banner_icon/bnr_icon5.png') }}"
                                class="floatanim4 icon_wd" alt="" />
                        </div>
                    </div>
                </div>
                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 mt-lg-0 mt-4 pos_relative"
                    style="overflow: hidden;">
                    <div class="animate__animated animate__fadeInDown hidden leaf_right">
                        <img src="{{ asset('web_assets/images/logo/banner_icon/bnr_icon2.png') }}"
                            class="floatanim5 icon_wd" alt="" />
                    </div>
                    <div class="circle b_food">
                        <img src="{{ asset('web_assets/images/main/banner-right1.png') }}" class="img pntr_ev_non" />
                    </div>
                </div>
            </div>
        </div>
        <div class="cover-gradient-bottom"
            style="z-index: -1;position: absolute;right: 0;bottom: 0;left: 0px;top: 0;background-image: linear-gradient(180deg,rgb(40 44 56 / 0%),rgb(40 44 56 / 0%) 80%,#111111);">
        </div>

    </section>
    </header>

    <!-- Start About section -->
    <section>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="about_first animatable fadeInUp">
                        <h3 class="about_header">Our Story</h3>
                        <p class="about_para">Nestled in Dubai's vibrant heart, Let’s Dine exudes contemporary elegance amid iconic streets. With farm-to-table care, we craft flavors for unforgettable memories in this legendary town.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="about_first animatable fadeInUp animated_delay">
                        <h3 class="about_header">Our Mission</h3>
                        <p class="about_para">To tantalize your taste buds with exceptional flavors sourced from the finest ingredients, where every meal is a celebration of culinary artistry and unforgettable dining experiences.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="about_first animatable fadeInUp animated_delay1">
                        <h3 class="about_header">Our Vision</h3>
                        <p class="about_para">To redefine the art of dining by seamlessly blending exquisite cuisine, exceptional service, and a captivating ambience for a memorable gastronomic journey, fostering appreciation for fine dining.</p>
                    </div>
                </div>
            </div>
            <div class="row more_about">
                <div class="col-md-4">
                </div>
                <div class="col-md-4">
                    <a class="btn btn-default mt-5 common_btn common_btn_center"  href="{{ route('about') }}">Read more</a>
                </div>
                <div class="col-md-4">
                </div>
            </div>
        </div>
    </section>
    <!-- end About section -->
    <!-- Start leaf section -->
    <section style="overflow: hidden;;">
        <div class="">
            <div class="row">
                <div id="separation_leaf">
                </div>
            </div>
        </div>
    </section>


    <section id="weekend" class="sec_pd">
        <div class="container">
            <div class="row">
                <div class="wk_offer">
                    <div style="width: 100%;text-align: center;overflow: hidden;">
                        <img src="{{ asset('web_assets/images/others/left.webp') }}"
                            class="wk_img mt-md-0 img_offer_effect weekend_offer_hover" alt="" />
                    </div>
                    <div style="width: 100%;text-align: center;overflow: hidden;">
                        <img src="{{ asset('web_assets/images/others/right.webp') }}"
                            class="wk_img mt-md-0 mt-3 weekend_offer_hover" alt="" />
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4"></div>
                <div class="col-md-4"><a href="{{ route('promotion') }}" class="btn btn-default mt-5 common_btn common_btn_center">Explore more</a></div>
                <div class="col-md-4"></div>
            </div>


        </div>
    </section>

    <!-- Start Our special menu  section-->
    <section id="special" class="sec_pd">
        <div class="container">
            <div class="col-xxl-5 col-xl-5 col-lg-10 col-md-10 col-sm-12 m-auto ">
                <div class="title_div text-center animatable fadeInUp">
                    <div class="title_text title_font">
                        <h1>Our Special Menu</h1>
                    </div>
                </div>
                <div class="title_div text-center animatable fadeInUp animated_delay ">
                    <div class="title_text title_font">
                        <p class="main_head_sub_para mb-5">Every dish we create is extraordinary, but here's what truly sets us apart.</p>
                    </div>
                </div>
            </div>

            <!--Special Menu-->
            <div class="row justify-content-center g-0 special_menu1"></div>
            <div class="row more_about">
                <div class="col-md-4">
                </div>
                <div class="col-md-4">
                    <a  href="{{ route('menu') }}" class="btn common_btn common_btn_center mt-5">View more</a>
                </div>
                <div class="col-md-4">
                </div>
            </div>
        </div>
    </section>

    <!-- scroll me our gallery -->
    <section id="ourgllary" class="sec_pd bg_our-gallery pos_relative" style="overflow: hidden;">
        <!-- spoon -->
        <div class="scrollme overflow_effect">
            <div class="animateme left_spoon" data-when="view" data-from="0.75" data-to="0.1" data-easing="linear"
                data-rotatex="-20" data-rotatey="20" data-rotatez="-20" data-translatex="-600" data-translatey="0"
                style="">
                <img src="{{ asset('web_assets/images/home/ourgallery/spoon2.webp') }}"
                    class="img-fluid pntr_ev_non" />
            </div>
        </div>
        <div class="scrollme overflow_effect">
            <div class="animateme right_spoon" data-when="view" data-from="0.75" data-to="0.1" data-easing="linear"
                data-rotatex="-20" data-rotatey="20" data-rotatez="-20" data-translatex="500" data-translatey="0"
                style="">
                <img src="{{ asset('web_assets/images/home/ourgallery/spoon1.webp') }}"
                    class="img-fluid pntr_ev_non" />
            </div>
        </div>
        <div class="container text-center ">
            <!-- heading -->
            <div class="col-xxl-6 col-xl-6 col-lg-10 col-md-12 col-sm-12 m-auto m-auto animatable fadeInUp">
                <div class="animatable fadeInUp animated_delay ">
                    <div class="">
                        <h1>Our Gallery</h1>
                    </div>
                </div>
                <div class="animatable fadeInUp">
                    <div class=" ">
                        <p class="main_head_sub_para">Feast Your Eyes: Culinary Artistry on Display</p>
                    </div>
                </div>
            </div>
            <!-- heading -->
            <div class="col-xxl-7 col-lg-7 col-md-12 col-sm-12 m-auto">
                <div class=" plain clearfix scrollme overflow_effect" style="">
                    <div class="row g-0 full_col_div_height">
                        <div class="col-4 col-md-4 ">
                            <div class="animateme scroll_left_img" data-when="view" data-from="0.1" data-to="0.75"
                                data-easing="linear" data-rotatex="0" data-rotatey="0" data-rotatez="0"
                                data-translatex="-200" data-translatey="0" style="z-index: 1;">
                                <img src="{{ asset('web_assets/images/home/ourgallery/1.png') }}" style=""
                                    class="img-fluid pntr_ev_non">
                            </div>
                        </div>
                        <div class="col-4 col-md-4 ">
                            <div class=" animateme scroll_center_img" data-when="view" data-from="0.1" data-to="0.75"
                                data-easing="linear" data-rotatex="0" data-rotatey="0" data-rotatez="0"
                                data-translatex="0" data-translatey="-200" style="">
                                <img src="{{ asset('web_assets/images/home/ourgallery/2.png') }}" style=""
                                    class="img-fluid">
                            </div>
                        </div>
                        <div class="col-4 col-md-4 ">
                            <div class="animateme scroll_right_img" data-when="view" data-from="0.1" data-to="0.75"
                                data-easing="linear" data-rotatex="0" data-rotatey="0" data-rotatez="0"
                                data-translatex="200" data-translatey="0" style="">
                                <img src="{{ asset('web_assets/images/home/ourgallery/3.png') }}" style=""
                                    class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <a href="{{ route('gallery') }}" class="btn common_btn common_btn_center">View more</a>


            <div class="col-xxl-6 col-xl-6 col-lg-10 col-md-12 col-sm-12 m-auto m-auto mt-5 mb-5">
                <div class="title_div text-center animatable fadeInUp">
                    <div class="title_text title_font">
                        <h1>Customers Feedback</h1>
                    </div>
                </div>
                <div class="tag title_div text-center animatable fadeInUp animated_delay">
                    <div class="title_text ">
                        <p class="main_head_sub_para">We take full responsibility for your experience and value your feedback. Discover what our satisfied customers say!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Start Customers Feedback section-->
    <section class=" bg_brown bg_customerfb pos_relative">
        <!-- <div class="top_wave_animation"></div> -->
        <div class="container-fluid" style="overflow: hidden;">
            <div class="row " id="">
                <div class="owl-carousel owl-theme customer_feedback" id="feedback_data" style="">
                    <!-- card1 -->
                    @foreach ( $home_data as $homefeedback )
                    <div class="item">
                        <div class="card text-dark fb_cuscard text-start">
                            <div class="quot_img">
                                <img src="{{ asset('web_assets/images/logo/quot.png') }}" class="img-fluid" />
                            </div>
                            <div class="d-flex justify-content-between">

                                    <div class="item">
                                        <div class="fb_sm_subhd mt-2"> {{$homefeedback->name}} <span
                                                class="spn-text"></span></div>

                                    </div>
                                    <div class="profile_img">
                                        <img src="{{ asset('web_assets/images/logo/profile_img.png') }}" />
                                    </div>
                            </div>
                            <p class="pchat-div fb_discription mt-2">{{$homefeedback->text}}</p>
                        </div>
                    </div>
                    @endforeach
                    <!-- card2 -->
                    {{-- <div class="item">
                        <div class="card text-dark fb_cuscard text-start" srtyle="">
                            <div class="quot_img">
                                <img src="{{ asset('web_assets/images/logo/quot.png') }}" class="img-fluid" />
                            </div>
                            <div class="d-flex justify-content-between">
                                <div class="">
                                    <div class="fb_sm_subhd mt-2">Breeza Quix - <span class="spn-text">Zantania</span>
                                    </div>
                                    <div class="fb_title mt-2">Good Food Quality</div>
                                </div>
                                <div class="profile_img">
                                    <img src="{{ asset('web_assets/images/logo/profile_img.png') }}" />
                                </div>
                            </div>
                            <p class="fb_discription mt-2">I have been playing Dream11 since 2017, and one thing I can say for sure is practice matters if you want to win big. I take a lot of time to study teams and players, and this time my hard work helped me win Rs.50 Lakhs</p>
                            </div>
                        </div> --}}

                    </div>
                    <hr class="writeus_separation" style="color:#633613;">
                </div>
            </div>

        </section>
    <!-- End Customers Feedback section-->

          <!-- Start Contact section-->
          <section class="sec_pd brown_greadient con_sec_pd pos_relative">
                  <!--start write us  -->

                  <div class="container mt-3 mb-5 writeus_pos">
                    <div class="col-xxl-8 col-xl-8 col-lg-8 col-md-12 col-sm-12 m-auto m-auto">
                      <div class="title_div text-center animatable fadeInUp">
                        <div class="title_text title_font"><h1>Write to us</h1></div>
                      </div>
                      <div class="tag title_div text-center animatable fadeInUp animated_delay">
                        <div class="title_text ">
                          <p class="main_head_sub_para text-black mb-5">A diverse family united, serving worldwide families quality food with love and excellence.</p>
                        </div>
                      </div>
                    </div>

                      <div class="row">
                        <div class="col-xxl-8 col-xl-8 col-lg-8 col-md-12 m-auto">
                          <div class="card contact_card">

                            <form  id="writeus_form" >
                            @csrf
                            <div class="input_name cus-form-group mb-5">
                                  <input
                                    type="text"
                                    class="form-control cus_input bdr_less_input p-0 validate-required"
                                    id="name"
                                    placeholder=""
                                    name="name"
                                    autocomplete="off"
                                    maxlength=21
                                    oninput="this.value = this.value.replace(/[^A-Za-z\s]+/, '');"
                                    >
                                  <label
                                    for="name"
                                    class="bdr_less_input_label">Full Name <span class="text-danger">*</span>
                                  </label>
                                  <div id="nameFeedback" class="text-danger">
                                    <p> </p>
                                  </div>
                                </div>

                                <div class="input_name cus-form-group mb-5">
                                  <input
                                    type="email"
                                    class="form-control cus_input bdr_less_input p-0 validate-required"
                                    id="email"
                                    placeholder=""
                                    name="email"
                                    autocomplete="off"
                                    maxlength=50
                                    oninput="this.value=this.value.replace(/[^A-Za-z0-9\s@._-]+/, '');"
                                    >
                                  <label
                                    for="email"
                                    class="bdr_less_input_label">Enter your Email <span class="text-danger">*</span>
                                  </label>
                                  <div id="emailFeedback" class="text-danger"> </div>
                                </div>

                            <div class="cus-form-group mt-5">
                                <textarea class="form-control cus_textarea_black cus_textarea  bdr_less_textarea p-0 validate-required" id="comment" name="comment" maxlength=250 ></textarea>
                                  <label for="comment" class="bdr_less_textarea_label">What do you want to say <span class="text-danger">*</span></label>
                                  <div id="commentFeedback" class="text-danger"></div>

                                </div>
                                <button type="submit" class="btn common_btn submit_btn common_btn_center mt-5 spinner_button "  id="click" >Submit</button>
                            </form>
                          </div>
                        </div>
                      </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- end write us  -->
        <!-- contact -->
        <div class="">
            <div class="row g-0" id="">
                <div class=" col-xxl-9  col-xl-9 col-lg-12 col-md-12 col-sm-12 ms-auto align-self-center bg_brown"
                    style=" position: relative;">
                    <div class="con_dflex">
                        <div class="" style="">
                            <div class="con_character">
                                <img src="{{ asset('web_assets/images/main/dinechar.webp') }}"
                                    class="img-fluid mq_dinechar-wd " style="margin: 0 auto;display: table;">
                                <!-- bolls top moving animation -->
                                <ul class="circles">
                                    <li>
                                        <img src="{{ asset('web_assets/images/home/contact/instagram.png') }}" />
                                    </li>
                                    <li>
                                        <img src="{{ asset('web_assets/images/home/contact/facebook.png') }}" />
                                    </li>
                                    <li>
                                        <img src="{{ asset('web_assets/images/home/contact/whatsapp.png') }}" />
                                    </li>
                                    <li>
                                        <img src="{{ asset('web_assets/images/home/contact/youtube.png') }}" />
                                    </li>
                                    <li>
                                        <img src="{{ asset('web_assets/images/home/contact/instagram.png') }}" />
                                    </li>
                                    <li>
                                        <img src="{{ asset('web_assets/images/home/contact/instagram.png') }}" />
                                    </li>
                                    <li>
                                        <img src="{{ asset('web_assets/images/home/contact/facebook.png') }}" />
                                    </li>
                                    <li>
                                        <img src="{{ asset('web_assets/images/home/contact/facebook.png') }}" />
                                    </li>
                                    <li>
                                        <img src="{{ asset('web_assets/images/home/contact/whatsapp.png') }}" />
                                    </li>
                                    <!-- <li>
                                                                      <img src="{{ asset('web_assets/images/home/contact/youtube.png') }}"/>
                                                                  </li> -->
                                </ul>
                                <!-- bolls top moving animation -->
                            </div>

                        </div>
                        <div class="contact mt-5 mq_cus_center">
                            <div class="con_sec col-xxl-10 col-xl-10 col-lg-9 col-md-9 col-sm-12">
                                <h2 class="primary_color animatable fadeInUp">Connect with us</h2>
                                <p class="main_head_sub_para animatable fadeInUp animated_delay custom_justify">We’re always thinking of you, so why not visit our heaven? We are just one click away!!!</p>
                            </div>
                            <hr class="separation">
                            <div>
                                <div class="contact_details">
                                    <div class="con_details_item ">
                                        <img src="{{ asset('web_assets/images/logo/location.png') }}"
                                            alt="" loading="lazy" class="mq_soc_icon">
                                        <address class="mb-0">
                                            {{-- Lamxania Bekh, <br>Kaylakh Atalisia --}}
                                            {{ $branch->address ?? ''}}
                                        </address>
                                    </div>
                                    <div class="con_details_item">
                                        <img src="{{ asset('web_assets/images/logo/location.png') }}"
                                            alt="" loading="lazy" class="mq_soc_icon">
                                        <address class="mb-0">
                                            {{-- Lamxania Bekh, <br>Kaylakh Atalisia --}}
                                            {{ $branch->address ?? ''}}
                                        </address>
                                    </div>
                                    <div class="con_details_item">
                                        <a href="mailto:{{ $branch->email ?? ''}}">
                                            <img src="{{ asset('web_assets/images/logo/sms.png') }}" alt=""
                                                loading="lazy" class="mq_soc_icon">
                                            <address class="mb-0">
                                                {{-- Lamxania Bekh, <br>Kaylakh Atalisia --}}
                                                {{ $branch->email ?? ''}}
                                            </address>
                                        </a>
                                    </div>
                                    <div class="con_details_item">
                                        <a href="tel:{{ $branch->phone ?? 'Phone Number Not Updated'}}">
                                            <img src="{{ asset('web_assets/images/logo/phone.png') }}" alt=""
                                                loading="lazy" class="mq_soc_icon">
                                            <address class="mb-0">
                                                {{-- Lamxania Bekh, <br>Kaylakh Atalisia --}}
                                                {{ $branch->phone ?? 'Phone Number Not Updated'}}

                                            </address>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <hr class="separation ">
                            <div class="con_social_icon pb-5 pt-3">
                                {{-- @forelse($socialdata as $media)


                                <a href="{{ $media->link }}" class="me-2">
                                  <img src="{{ asset('web_assets/images/logo/'.$media->name.'.png') }}" alt=""
                                      loading="lazy" class="mq_soc_icon" />

                              </a>
                              @empty --}}

                              <a href="https://www.facebook.com/" class="me-2 ">
                                  <img src="{{ asset('web_assets/images/logo/ft_facebook.png ') }} " alt=""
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
                </div>
            </div>
        </div>
    </section>
     {{-- <img src="{{ asset('web_assets/images/main/fog/fog2.png') }}" alt="">  --}}
     <script>
        // var route = {{ asset('web_assets/images/main/fog/fog2.png') }};
        //console.log(route);
        $(function() {
            var isCommentValidate;
            var isNameValidate;
            var isEmailValidate;
            // $('.nameValidation').on('keyup', function (event) {
            //     var isNameValidate = nameValidation($(this).val());
            //     console.log(isNameValidate);
            //     console.log("isNameValidate = ",isNameValidate);

            // });
            //   $('.isEmailValidate').on('keyup', function (event) {
            //     var isEmailValidate = isEmailValidate(event)
            //     console.log("isEmailValidate = ",isEmailValidate);
            // })
// Add a keyup event listener for the comment textarea
        // $("#comment").on("keyup", function (event) {
        //     var comment = event.target.value;
        //     var commentErrorMessage = "";
        //     isCommentValidate=true;

        // var inputValue = $(this).val();
        // inputValue = inputValue.replace(/\s{2,}/g, ' ');
        // $(this).val(inputValue);


        //     if (comment === "") {
        //         commentErrorMessage = "Please enter a comment.";
        //         isCommentValidate=false;
        //     }else if (/^\s+$/.test(comment)) {
        //         commentErrorMessage = "Please enter a valid command.";
        //         isCommentValidate=false;
        //     }

        //     // Append the error message to the respective div
        //     $("#comment-error").text(commentErrorMessage);
        // });

        // // Check if the page is being refreshed
        // if (performance.navigation.type === 1) {
        //     // Page is being refreshed, so clear the textarea
        //     $("#comment").val("");
        // }
            $("#writeus_form").submit(function(event) {
                event.preventDefault();
                const button = $(this).find('button')
                let form_data = $(this).serialize();
                setLoader(button ,true,"Submitting")
                 $.ajax({
                    type: 'POST',
                    url: '{{route('admin.homefeedback')}}',
                    data: form_data,

                    success: function (response) {
                    console.log('AJAX request successful:', response);
                    if(response){
                        $('#click').prop('disabled', true);
                        $('#click').text("Submitted");
                        $('#writeus_form')[0].reset();
                        setLoader(button ,false,"Submitted","Submit");
                    }

                    },
                    error: function (err) {
                        console.log(err.responseJSON.errors)
                           var errors = err.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        // $('#' + key).addClass('border-danger');
                        $('#' + key + 'Feedback').html(value[0]);
                    });
                    setLoader(button ,false,"Failed" ,"Submit")
                    }
                });

            })


//             $("#writeus_form").submit(function(event) {

//                 event.preventDefault();

//                 const button = $(this).find('button')
//                 var formData = $(this).serialize();
//                 // setLoader(button ,true,"Submitting")
//                 setLoader(button ,true,"Submitting")
//                 $.ajax({
//                     type: 'POST',
//                     url: '{{route('admin.homefeedback')}}',
//                     data: formData,

//                     success: function (response) {
//                     console.log('AJAX request successful:', response);
//                     if(response){
//                         $('#click').prop('disabled', true);
//                         $('#click').text("Submitted");
//                         $('#writeus_form')[0].reset();
//                         setLoader(button ,false,"Submitted","Submit");
//                     }

//                     },
//                     error: function (xhr, status, error) {
//                     console.error('AJAX request failed:', error);
//                     setLoader(button ,false,"Failed" ,"Submit")
//                     }
//                 });


//   });
  function setLoader( btn,status,text,resetText){
  btn.prop("disabled",status);
  btn.text(text);
  setTimeout(() => {
  btn.text(resetText);

  }, 2000);
   btn.toggleClass("loading",status)

}
$('#click').on('click' ,(event) =>  triggerInput(event.target))

function triggerInput(ele) {
var form = $(ele).closest('form');
var inputs = form.find('input:not(:hidden), textarea:not(:hidden)');

// 2. Loop through all input elements and trigger the keyup event on each input field
inputs.each(function () {
    var element = $(this);
    console.log(element)
    $(element).trigger('keyup')
    // inputElement.trigger('keyup');
});
}

});


    </script>
@endsection

@push('web_styles')
    <style>
        #front {
            /* background: url(asset/images/main/clouds/cloud2.png) repeat 35% 35%; */
            background: url('{{ asset('web_assets/images/main/fog/fog2.png') }}') repeat 35% 35% !important;
            /* position: fixed; */
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            opacity: 1;
            -webkit-animation-name: backgroundAnimate;
            -webkit-animation-duration: 300s;
            -webkit-animation-timing-function: linear;
            -webkit-animation-iteration-count: infinite;
            -moz-animation-name: backgroundAnimate;
            -moz-animation-duration: 300s;
            -moz-animation-timing-function: linear;
            -moz-animation-iteration-count: infinite;
            -o-animation-name: backgroundAnimate;
            -o-animation-duration: 300s;
            -o-animation-timing-function: linear;
            -o-animation-iteration-count: infinite;
            animation-name: backgroundAnimate;
            animation-duration: 30s;
            animation-timing-function: linear;
            animation-iteration-count: infinite;
            background-size: cover;
            z-index: -1;
        }
    </style>
@endpush
