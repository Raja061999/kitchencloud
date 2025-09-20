@extends('layouts.web.web')
@section('main_content')
        <!-- start carousel-->
    <section class="sec_pd">
      <div class="container-fluid">
        <div class="row">
            <div class="owl-carousel owl-theme gallery_carousel" id="gallery_carousel">
              <!-- item1 -->
              <div class="item">
                <div class="" srtyle="">
                  <img src="{{asset('web_assets/images/gallery/slider/slide1.webp')}}" class="img-fluid"/>
                </div>
                <div class="event_overlay">
                  <div class="event_details">
                    <div class="event_title">Event Name</div>
                    <div class="event_year">2023</div>
                  </div>
                </div>
              </div>
              <!-- item2 -->
              <div class="item">
                <div class="" srtyle="">
                  <img src="{{asset('web_assets/images/gallery/slider/slide2.webp')}}" class="img-fluid"/>
                </div>
                <div class="event_overlay">
                  <div class="event_details">
                    <div class="event_title">Event Name</div>
                    <div class="event_year">2023</div>
                  </div>
                </div>
              </div>
              <!-- item3 -->
              <div class="item">
                <div class="" srtyle="">
                  <img src="{{asset('web_assets/images/gallery/slider/slide3.webp')}}" class="img-fluid"/>
                </div>
                <div class="event_overlay">
                  <div class="event_details">
                    <div class="event_title">Event Name</div>
                    <div class="event_year">2023</div>
                  </div>
                </div>
              </div>

            </div>
        </div>
      </div>
    </section>

    <!-- start leaf section -->
    <section style="overflow: hidden;">
      <div class="" >
          <div class="row">
              <div id="separation_leaf">
              </div>
          </div>
      </div>
    </section>
    <!-- gallery -->
    <section class="sec_pd">
      <div class="container" >
          <div class="row">
            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 align-self-center order-lg-1 order-md-1 order-sm-1">
              <div class=" plain clearfix scrollme overflow_effect" style="">
                <div class="row g-0 half_col_div_height">
                  <div class="col-4 col-md-4 ">
                    <div class="animateme scroll_left_img"
                          data-when="view"
                          data-from="0.1"
                          data-to="0.75"
                          data-easing="linear"
                          data-rotatex="0"
                          data-rotatey="0"
                          data-rotatez="0"
                          data-translatex="-200"
                          data-translatey="0"
                          style="z-index: 1;">
                      <img src="{{asset('web_assets/images/home/ourgallery/1.png')}}" loading="lazy" class="img-fluid pntr_ev_non" alt="">
                    </div>
                  </div>
                  <div class="col-4 col-md-4 ">
                    <div class=" animateme scroll_center_img"
                        data-when="view"
                        data-from="0.1"
                        data-to="0.75"
                        data-easing="linear"
                        data-rotatex="0"
                        data-rotatey="0"
                        data-rotatez="0"
                        data-translatex="0"
                        data-translatey="-200"
                        style="">
                        <img src="{{asset('web_assets/images/home/ourgallery/2.png')}}" loading="lazy" class="img-fluid pntr_ev_non" alt="">
                    </div>
                  </div>
                  <div class="col-4 col-md-4 ">
                    <div class="animateme scroll_right_img"
                        data-when="view"
                        data-from="0.1"
                        data-to="0.75"
                        data-easing="linear"
                        data-rotatex="0"
                        data-rotatey="0"
                        data-rotatez="0"
                        data-translatex="200"
                        data-translatey="0"
                        style="">
                        <img src="{{asset('web_assets/images/home/ourgallery/3.png')}}" loading="lazy" class="img-fluid pntr_ev_non" alt="">
                    </div>
                  </div>
                </div>
              </div>
            </div>
              <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 align-self-center mq_mbv_mt order-lg-2 order-md-2 order-sm-2 mt-lg-0 mt-4">
                <div class="g_col_wd-right animatable fadeInUp">
                  <h1>Gallery</h1>
                  <p class="custom_justify">Our restaurant's gallery is a sensory experience, encompassing the very core of culinary inventiveness. It tells the story of our journey to gourmet excellence through engaging photos. Each image tells a story of zeal and creativity, from the vibrant colours of locally sourced ingredients to the accuracy of our chef's expertise.</p>
                </div>
              </div>
          </div>

            <a  href="{{route('gallery-category',['type'=>'0'])}}" class="btn btn-default mt-4 common_btn common_btn_center">View more</a>

      </div>
    </section>
     <!-- Celebration -->
    <section class="sec_pd">
      <div class="container" >
          <div class="row">
            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 align-self-center order-lg-1 order-md-2 order-sm-2 mt-lg-0 mt-4">
              <div class="g_col_wd-left animatable fadeInUp">
                <h1>Celebration</h1>
                <p class="custom_justify">Our unique private dinner service is ideal for individuals searching for a more personal setting, such as a family gathering, a get-together with friends, or a private celebration. We will assist you in planning a meal that meets your preferences, and we promise that with a dedicated crew on hand to care for you and your guests' every need.</p>
              </div>
            </div>
            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 align-self-center mq_mbv_mt order-lg-1 order-md-1 order-sm-1 mt-lg-0 mt-4">
              <div class=" plain clearfix scrollme overflow_effect" style="">
                <div class="row g-0 half_col_div_height">
                  <div class="col-4 col-md-4 ">
                    <div class="animateme scroll_left_img"
                          data-when="view"
                          data-from="0.1"
                          data-to="0.75"
                          data-easing="linear"
                          data-rotatex="0"
                          data-rotatey="0"
                          data-rotatez="0"
                          data-translatex="-200"
                          data-translatey="0"
                          style="z-index: 1;">
                      <img src="{{asset('web_assets/images/home/ourgallery/1.png')}}" loading="lazy" class="img-fluid pntr_ev_non" alt="">
                    </div>
                  </div>
                  <div class="col-4 col-md-4 ">
                    <div class=" animateme scroll_center_img"
                        data-when="view"
                        data-from="0.1"
                        data-to="0.75"
                        data-easing="linear"
                        data-rotatex="0"
                        data-rotatey="0"
                        data-rotatez="0"
                        data-translatex="0"
                        data-translatey="-200"
                        style="">
                        <img src="{{asset('web_assets/images/home/ourgallery/2.png')}}" loading="lazy" class="img-fluid pntr_ev_non" alt="">
                    </div>
                  </div>
                  <div class="col-4 col-md-4 ">
                    <div class="animateme scroll_right_img"
                        data-when="view"
                        data-from="0.1"
                        data-to="0.75"
                        data-easing="linear"
                        data-rotatex="0"
                        data-rotatey="0"
                        data-rotatez="0"
                        data-translatex="200"
                        data-translatey="0"
                        style="">
                        <img src="{{asset('web_assets/images/home/ourgallery/3.png')}}" loading="lazy" class="img-fluid pntr_ev_non" alt="">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

            <a href="{{route('gallery-category',['type'=>$galleries->where('category','Celebration')->first()->id ?? '0'])}}" class="btn btn-default mt-4 common_btn common_btn_center">View more</a>

      </div>
    </section>

    <!-- start event -->
    <!-- start carousel-->
    <section class="sec_pd ">
      <div class="container-fluid">
        <!-- heading -->
        <div class="col-xxl-6 col-xl-6 col-lg-10 col-md-12 col-sm-12 m-auto m-auto mb-5 ">
          <div class="text-center">
            <div class="animatable fadeInUp">
              <h1>Events</h1>
            </div>
          </div>
          <div class="text-center">
            <div class="animatable fadeInUp animated_delay">
              <p class="main_head_sub_para mb-0 ">Indulge in exquisite international flavors expertly crafted by our talented chefs. Our events promise a sensory extravaganza, featuring live music, stunning decor, and a welcoming atmosphere.</p>
            </div>
          </div>
        </div>
      <!-- heading -->
        <div class="row">
            <div class="owl-carousel owl-theme gallery_carousel" id="event_carousel">
              <!-- item1 -->
              <div class="item">
                <div class="" srtyle="">
                  <img src="{{asset('web_assets/images/gallery/slider/slide1.webp')}}" class="img-fluid"/>
                </div>
                <div class="event_block" hidden>
                  <div class="event_name">DJ Music with Dance</div>
                  <div class="event_discription">Our commitment to using only the freshest and highest quality ingredients ensures that we serve the best meals. we believe that dining should be an experience</div>
                </div>
              </div>
              <!-- item2 -->
              <div class="item">
                <div class="" srtyle="">
                  <img src="{{asset('web_assets/images/gallery/slider/slide1.webp')}}" class="img-fluid"/>
                </div>
                <div class="event_block" hidden>
                  <div class="event_name">DJ Music with Dance</div>
                  <div class="event_discription">Our commitment to using only the freshest and highest quality ingredients ensures that we serve the best meals. we believe that dining should be an experience</div>
                </div>
              </div>
              <!-- item3 -->
              <div class="item">
                <div class="" srtyle="">
                  <img src="{{asset('web_assets/images/gallery/slider/slide1.webp')}}" class="img-fluid"/>
                </div>
                <div class="event_block" hidden>
                  <div class="event_name">DJ Music with Dance</div>
                  <div class="event_discription">Our commitment to using only the freshest and highest quality ingredients ensures that we serve the best meals. we believe that dining should be an experience</div>
                </div>
              </div>
            </div>
        </div>
      </div>
    </section>
    <a href="{{route('gallery-category',['type'=>$galleries->where('category','Events')->first()->id ?? '0'])}}" class="btn btn-default mt-4 common_btn common_btn_center">View more</a>
    <!-- Ambience -->
    <section class="sec_pd">
      <div class="container" >
          <div class="row">
            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 align-self-center order-lg-1 order-md-1 order-sm-1 mt-lg-0 mt-4">
              <div class=" plain clearfix scrollme overflow_effect" style="">
                <div class="row g-0 half_col_div_height">
                  <div class="col-4 col-md-4 ">
                    <div class="animateme scroll_left_img"
                          data-when="view"
                          data-from="0.1"
                          data-to="0.75"
                          data-easing="linear"
                          data-rotatex="0"
                          data-rotatey="0"
                          data-rotatez="0"
                          data-translatex="-200"
                          data-translatey="0"
                          style="z-index: 1;">
                      <img src="{{asset('web_assets/images/home/ourgallery/1.png')}}" loading="lazy" class="img-fluid pntr_ev_non" alt="">
                    </div>
                  </div>
                  <div class="col-4 col-md-4 ">
                    <div class=" animateme scroll_center_img"
                        data-when="view"
                        data-from="0.1"
                        data-to="0.75"
                        data-easing="linear"
                        data-rotatex="0"
                        data-rotatey="0"
                        data-rotatez="0"
                        data-translatex="0"
                        data-translatey="-200"
                        style="">
                        <img src="{{asset('web_assets/images/home/ourgallery/2.png')}}" loading="lazy" class="img-fluid pntr_ev_non" alt="">
                    </div>
                  </div>
                  <div class="col-4 col-md-4 ">
                    <div class="animateme scroll_right_img"
                        data-when="view"
                        data-from="0.1"
                        data-to="0.75"
                        data-easing="linear"
                        data-rotatex="0"
                        data-rotatey="0"
                        data-rotatez="0"
                        data-translatex="200"
                        data-translatey="0"
                        style="">
                        <img src="{{asset('web_assets/images/home/ourgallery/3.png')}}" loading="lazy" class="img-fluid pntr_ev_non" alt="">
                    </div>
                  </div>
                </div>
              </div>
            </div>
              <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 align-self-center mq_mbv_mt order-lg-2 order-md-2 order-sm-2 mt-lg-0 mt-4">
                <div class="g_col_wd-right animatable fadeInUp">
                  <h1>Ambience</h1>
                  <p class="custom_justify">Step inside our restaurant, where elegance and warmth coexist in perfect harmony. Soft, ambient lighting creates an intimate and inviting ambience by casting a subtle glow. Rich hardwood furniture and soft, comfy chairs convey elegance and comfort. Our restaurant's environment provides the ideal backdrop for unforgettable moments, whether you desire a calm hideaway or a bustling social setting.</p>
                </div>
              </div>
          </div>

            <a href="{{route('gallery-category',['type'=>$galleries->where('category','Ambience')->first()->id ?? '0'])}}" class="btn btn-default mt-4 common_btn common_btn_center">View more</a>

      </div>
    </section>
     <!-- Happy Customer -->
    <section class=" sec_pd light_brown_greadient">
      <div class="container" >
          <div class="row">
            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 align-self-center order-lg-1 order-md-2 order-sm-2 mt-lg-0 mt-4">
              <div class="g_col_wd-left animatable fadeInUp">
                <h1>Happy Customer</h1>
                <p class="custom_justify">Our satisfied customers' eyes glitter with contentment as they leave our restaurant with a smile. They rave about the excellent service, complimenting our attentive personnel for anticipating their every need. Our restaurant has gained not just their hunger but also their hearts, ensuring that they will be devoted customers for many years to come.</p>
              </div>
            </div>
            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 align-self-center mq_mbv_mt order-lg-1 order-md-1 order-sm-1 mt-lg-0 mt-4">
              <div class=" plain clearfix scrollme overflow_effect" style="">
                <div class="row g-0 half_col_div_height">
                  <div class="col-4 col-md-4 ">
                    <div class="animateme scroll_left_img"
                          data-when="view"
                          data-from="0.1"
                          data-to="0.75"
                          data-easing="linear"
                          data-rotatex="0"
                          data-rotatey="0"
                          data-rotatez="0"
                          data-translatex="-200"
                          data-translatey="0"
                          style="z-index: 1;">
                      <img src="{{asset('web_assets/images/home/ourgallery/1.png')}}" loading="lazy" class="img-fluid pntr_ev_non" alt="">
                    </div>
                  </div>
                  <div class="col-4 col-md-4 ">
                    <div class=" animateme scroll_center_img"
                        data-when="view"
                        data-from="0.1"
                        data-to="0.75"
                        data-easing="linear"
                        data-rotatex="0"
                        data-rotatey="0"
                        data-rotatez="0"
                        data-translatex="0"
                        data-translatey="-200"
                        style="">
                        <img src="{{asset('web_assets/images/home/ourgallery/2.png')}}" loading="lazy" class="img-fluid pntr_ev_non" alt="">
                    </div>
                  </div>
                  <div class="col-4 col-md-4 ">
                    <div class="animateme scroll_right_img"
                        data-when="view"
                        data-from="0.1"
                        data-to="0.75"
                        data-easing="linear"
                        data-rotatex="0"
                        data-rotatey="0"
                        data-rotatez="0"
                        data-translatex="200"
                        data-translatey="0"
                        style="">
                        <img src="{{asset('web_assets/images/home/ourgallery/3.png')}}" loading="lazy" class="img-fluid pntr_ev_non" alt="" >
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

            <a href="{{route('gallery-category',['type'=>$galleries->where('category','Happy customer')->first()->id ?? '0'])}}" class="btn btn-default mt-4 common_btn common_btn_center">View more</a>

      </div>
    </section>
@endsection
