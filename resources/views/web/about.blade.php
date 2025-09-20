@extends('layouts.web.web')
@section('main_content')
        <section class="sec_pd" style="overflow: hidden;">
      <div class="" >
          <div class="row">
            <div id="separation_leaf">
            </div>
          </div>
      </div>
    </section>
    <!-- start founter -->
    <section class="sec_pd ">
      <div class="container">
        <div class="row">
          <div class="col-md-4 pe-md-5 pos_relative">
            <div>
              <img src="{{asset('web_assets/images/about/other/founder.png')}}" class="img-fluid pntr_ev_non" loading="lazy"/>
            </div>
            <div class="abt_boll">
              <img src="{{asset('web_assets/images/about/other/boll.png')}}" class="img-fluid pntr_ev_non" loading="lazy"/>
            </div>
          </div>
          <div class="col-md-8 align-self-center mq_mbv_mt ">
            <div class="animatable fadeInUp">
              <p class="custom_justify">I want to take you behind the scenes and share the story of how our restaurant came to life. As the visionary behind this establishment, my passion for food and a deep-rooted love for creating exceptional dining experiences have been the driving force. My culinary journey has been a lifelong adventure, filled with exploration, experimentation, and a relentless pursuit of perfection. With a background steeped in the art of cooking and a fervent desire to bring something unique to the dining scene, Let’s Dine was born. I am glad to share the inspirations that have shaped our menu, the dedication that goes into every dish, and the ethos that guides us. You'll discover the fusion of flavors, cultures, and stories that make our restaurant an unforgettable destination.</br></br>
              Join me as we explore the carefully crafted menu, the sustainability practices we uphold, and the inviting atmosphere we've designed for your pleasure. This isn't just a restaurant; it's an embodiment of my passion and a promise to create lasting memories for you, our valued patrons. I look forward to sharing the gastronomic adventure with you and hope you'll find as much delight in savoring our creations as I do in crafting them. Thank you for being an essential part of our culinary narrative.</p>
                <div class="d-flex align-items-baseline" style="gap: 1rem">
                    <h3 class="mb-3 primary_color">
                     Alton Brown</h3>
                      <div class="designation">Founder</div>
                </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- start what we have -->
    <section id="" class="sec_pd">
      <div class="container">
        <!-- heading -->
        <div class="col-xxl-6 col-xl-6 col-lg-10 col-md-12 col-sm-12 m-auto m-auto mb-5 ">
          <div class="title_div text-center animatable fadeInUp">
            <div class="title_text title_font"><h1>What we have</h1></div>
          </div>
          <div class="tag title_div text-center animatable fadeInUp animated_delay">
            <div class="title_text ">
              <p class="main_head_sub_para">A culinary haven</p>
            </div>
          </div>
        </div>
        <!-- heading -->
        <div class="row">
          <div class="video_h">
            <video autoplay loop muted class="wd_video">
              <source src="{{asset('web_assets/images/about/video/video2.mp4')}}" type="video/mp4">
            </video>
          </div>
        </div>
       <a href="{{ route('story') }}">
        <button class="btn btn-default mt-5 common_btn common_btn_center">Explore more</button>
       </a>

      </div>
    </section>
    <!-- start Meet our crew -->
    <section id="" class="sec_pd light_brown_greadient" style="">
      <div class="container">
        <!-- heading -->
        <div class="col-xxl-6 col-xl-6 col-lg-10 col-md-12 col-sm-12 m-auto m-auto mb-5 animatable fadeInUp">
          <div class="title_div text-center animatable fadeInUp">
            <div class="title_text title_font">
              <h1>Meet out crew</h1>
            </div>
          </div>
          <div class="tag title_div text-center animatable fadeInUp animated_delay">
            <div class="title_text ">
              <p class="main_head_sub_para">An ode to our team</p>
            </div>
          </div>
        </div>
        <!-- heading -->
        <div class="row" id="chef_profile_list">

          <div class="col-xxl-8 col-lg-8 col-lg-10 col-md-12 col-sm-12 mb-5 mbv_anim_sec animatable  fadeInLeft me-auto">
            <div class="">
              <!-- Row -->
              <div class="row g-0">
                <div class="col-md-4 order-first" style="">
                  <div style="margin: 0 auto;display: table;">
                    <img src="{{asset('web_assets/images/about/other/chef.png')}}" class="img-fluid w-100 chef_img" loading="lazy"/>
                  </div>
                </div>
                <div class="col-md-8 align-self-center">
                  <div class="chef_details chef_shadow_left">
                    <div class="d-flex align-items-baseline" style="gap: 1rem">
                        <h3 class="mb-3 primary_color">
                         Bobby Flay</h3>
                           <div class="designation">Head Chef</div>
                    </div>
                    <p class="mb-0 custom_justify">Hey! I'm Bobby Flay. I am the head chef of Let's Dine. I have been a food connoisseur since the age of 23. Advanced culinary techniques and team management are my areas of specialty. I am well-versed in preparing Indian and Mexican dishes. I look forward to delighting you with my dishes.</p>
                  </div>
                </div>
              </div>
              <!-- Row -->
            </div>
          </div>
          <div class="col-xxl-8 col-lg-8 col-lg-10 col-md-12 col-sm-12 mb-5 mbv_anim_sec animatable  fadeInRight ms-auto">
            <div class="">
              <!-- Row -->
              <div class="row g-0">
                <div class="col-md-4 order-md-1" style="">
                  <div style="margin: 0 auto;display: table;">
                    <img src="{{asset('web_assets/images/about/other/chef.png')}}" class="img-fluid w-100 chef_img" loading="lazy"/>
                  </div>
                </div>
                <div class="col-md-8 align-self-center">
                  <div class="chef_details chef_shadow_right">
                    <div class="d-flex align-items-baseline" style="gap: 1rem">
                        <h3 class="mb-3 primary_color">
                         Gordon Ramsay</h3>
                           <div class="designation">Head Chef</div>
                    </div>
                    <p class="mb-0 custom_justify">Hey! I'm Gordon Ramsay. I am the head chef of Let's Dine. I have been a food connoisseur since the age of 23. Advanced culinary techniques and team management are my areas of specialty. I am well-versed in preparing Indian and Mexican dishes. I look forward to delighting you with my dishes.</p>
                  </div>
                </div>
              </div>
              <!-- Row -->
            </div>
          </div>
          <div class="col-xxl-8 col-lg-8 col-lg-10 col-md-12 col-sm-12 mb-5 mbv_anim_sec animatable  fadeInLeft me-auto">
            <div class="">
              <!-- Row -->
              <div class="row g-0">
                <div class="col-md-4 order-first" style="">
                  <div style="margin: 0 auto;display: table;">
                    <img src="{{asset('web_assets/images/about/other/chef.png')}}" class="img-fluid w-100 chef_img" loading="lazy"/>
                  </div>
                </div>
                <div class="col-md-8 align-self-center">
                  <div class="chef_details chef_shadow_left">
                    <div class="d-flex align-items-baseline" style="gap: 1rem">
                        <h3 class="mb-3 primary_color">
                         Thomas Keller</h3>
                           <div class="designation">Head Chef</div>
                    </div>
                    <p class="mb-0 custom_justify">Hey! I'm Thomas Keller. I am the head chef of Let's Dine. I have been a food connoisseur since the age of 23. Advanced culinary techniques and team management are my areas of specialty. I am well-versed in preparing Indian and Mexican dishes. I look forward to delighting you with my dishes.</p>
                  </div>
                </div>
              </div>
              <!-- Row -->
            </div>
          </div>
          <div class="col-xxl-8 col-lg-8 col-lg-10 col-md-12 col-sm-12 mb-5 mbv_anim_sec animatable  fadeInRight ms-auto">
            <div class="">
              <!-- Row -->
              <div class="row g-0">
                <div class="col-md-4 order-md-1" style="">
                  <div style="margin: 0 auto;display: table;">
                    <img src="{{asset('web_assets/images/about/other/chef.png')}}" class="img-fluid w-100 chef_img" loading="lazy"/>
                  </div>
                </div>
                <div class="col-md-8 align-self-center">
                  <div class="chef_details chef_shadow_right">
                    <div class="d-flex align-items-baseline" style="gap: 1rem">
                        <h3 class="mb-3 primary_color">
                         Andrew Zimmeren</h3>
                           <div class="designation">Head Chef</div>
                    </div>
                    <p class="mb-0 custom_justify">Hey! I'm Andrew Zimmeren. I am the head chef of Let's Dine. I have been a food connoisseur since the age of 23. Advanced culinary techniques and team management are my areas of specialty. I am well-versed in preparing Indian and Mexican dishes. I look forward to delighting you with my dishes.</p>
                  </div>
                </div>
              </div>
              <!-- Row -->
            </div>
          </div>

        </div>
      </div>
    </section>
@endsection
