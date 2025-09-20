@extends('layouts.web.web')
@section('main_content')
 <!-- start carousel-->
 <section class="sec_pd ">
    <div class="container-fluid">
      <div class="row">
          <div class="owl-carousel owl-theme promotion_carousel" id="promotion_carousel">
            <!-- item1 -->
            <div class="item">
              <div class="" srtyle="">
                <img src="{{asset('web_assets/images/promotion/slider/slide1.webp')}}" class="img-fluid"/>
              </div>
            </div>
             <!-- item2 -->
            <div class="item">
              <div class="" srtyle="">
                <img src="{{asset('web_assets/images/promotion/slider/slide2.webp')}}" class="img-fluid"/>
              </div>
            </div>
             <!-- item3 -->
            <div class="item">
              <div class="" srtyle="">
                <img src="{{asset('web_assets/images/promotion/slider/slide3.webp')}}" class="img-fluid"/>
              </div>
            </div>
          </div>
      </div>
    </div>
  </section>

  <!-- start leaf section -->
  <section>
    <div class="" >
        <div class="row">
            <div id="separation_leaf">
            </div>
        </div>
    </div>
  </section>
  <section class="sec_pd pb-0">
    <div class="container">
      <!-- heading -->
      <div class="col-xxl-6 col-xl-6 col-lg-10 col-md-12 col-sm-12 m-auto m-auto mb-4">
        <div class="text-center">
          <div class="animatable fadeInUp">
            <h1>Events</h1>
          </div>
        </div>
        <div class="text-center animatable fadeInUp animated_delay">
          <div class=" ">
            <p class="main_head_sub_para mb-0">Delve into the Sensory Extravaganza!</p>
          </div>
        </div>
      </div>
      <!-- heading -->
    </div>
  </section>
  <!-- start event -->
  <div id="event">
    <section class="sec_pd mt-md-4">
      <div class="container">
        <div class="row gx-5">
          <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-12 col-sm-12 align-self-center pt-md-0 mt-3 animatable fadeInUp ">
            <div class="">
              <h3 class="primary_color text-center text-md-start">DJ night</h3>
              <p class="abt_discription text-center text-md-start">Dance like no one's watching! Experience the finest Dubai nightlife with our DJ music party! Join us at Let's Dine for a night of exciting music and an amazing atmosphere. Our Dubai-based restaurant transforms into a frenetic dance floor as famous DJs perform the newest tunes, creating a memorable atmosphere. Enjoy great meals and artisan beverages while dancing to the music, enjoying the ideal combination of gourmet and entertainment. Book your table now for an incredible night of music, dancing, and fun. Gulf's very own DJ music party scene awaits you!</p>
            </div>
          </div>
          <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-12 col-sm-12 align-self-center  pt-md-0 mt-3">
            <div class="">
              <video autoplay loop muted class="col_video">
                <source src="{{asset('web_assets/images/about/video/video1.mp4')}}" type="video/mp4">
              </video>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="sec_pd mt-md-4">
      <div class="container">
        <div class="row gx-5">
          <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-12 col-sm-12 align-self-center  pt-md-0 mt-3">
            <div class="">
              <video autoplay loop muted class="col_video">
                <source src="{{asset('web_assets/images/about/video/video2.mp4')}}" type="video/mp4">
              </video>
            </div>
          </div>
          <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-12 col-sm-12 align-self-center pt-md-0 mt-3 animatable fadeInUp ">
            <div class="">
              <h3 class="primary_color text-center text-md-start">New Year's Eve Gala</h3>
              <p class="abt_discription text-center text-md-start">In the city of skyscrapers famous for nightlife, hop on to celebrate the New Year in style at the New Year's Eve celebration at our Dubai-based restaurant! Enjoy the stunning fireworks display against the skyline as the clock strikes midnight. Our New Year's Eve celebration includes great music, amazing cuisine, and distinctive drinks for an unforgettable evening. Reserve your registration today to ensure your position at Dubai's most coveted New Year celebration. Don't miss this chance to ring in the New Year in sumptuous Dubai style.</p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="sec_pd mt-md-4">
      <div class="container">
        <div class="row gx-5">
          <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-12 col-sm-12 align-self-center pt-md-0 mt-3 animatable fadeInUp ">
            <div class="">
              <h3 class="primary_color text-center text-md-start">Birthday/Anniversary party</h3>
              <p class="abt_discription text-center text-md-start">Fasten your seat belts as we take you to the next age of your life, offering you an appropriate venue to make your celebration special, whether it's a milestone birthday or a beloved anniversary. Our skilled staff will create a customized experience that includes magnificent cuisine, stunning decorations, and impeccable service. Under the dome of architectural grandeur, make memorable experiences with your loved ones. Book your event today, and let us assist you in crafting a celebration to be remembered for years to come.</p>
            </div>
          </div>
          <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-12 col-sm-12 align-self-center  pt-md-0 mt-3">
            <div class="">
              <video autoplay loop muted class="col_video">
                <source src="{{asset('web_assets/images/about/video/video3.mp4')}}" type="video/mp4">
              </video>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="sec_pd mt-md-4">
      <div class="container">
        <div class="row gx-5">
          <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-12 col-sm-12 align-self-center  pt-md-0 mt-3">
            <div class="">
              <video autoplay loop muted class="col_video">
                <source src="{{asset('web_assets/images/about/video/video2.mp4')}}" type="video/mp4">
              </video>
            </div>
          </div>
          <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-12 col-sm-12 align-self-center pt-md-0 mt-3 animatable fadeInUp ">
            <div class="">
              <h3 class="primary_color text-center text-md-start">Food Festival</h3>
              <p class="abt_discription text-center text-md-start">Come and rejuvenate your taste buds at our Food Festival gala! Immerse yourself in a gourmet experience unlike any other, where cuisines from all over the world merge in one spot. Join us for a culinary spectacle showcasing a variety of scrumptious meals, gourmet delicacies, and unique cuisines. Enjoy live culinary demos, gastronomic classes, and themed dining experiences. With the backdrop of Dubai's rich culture, this event offers a memorable gastronomic trip. Now is the time to reserve your table!</p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
  <!-- Start Our special offer -->
  <section class="sec_pd">
    <div class="container">
      <div class="col-xxl-6 col-xl-6 col-lg-10 col-md-12 col-sm-12 m-auto">
        <div class="title_div text-center">
          <div class="title_text title_font animatable fadeInUp">
            <h1> Our Special offers</h1>
          </div>
        </div>
        <div class="title_div text-center animatable fadeInUp animated_delay">
          <div class="title_text title_font">
            <p class="main_head_sub_para">Sailors of our Ship Serving through our ocean of good food!</p>
          </div>
        </div>
      </div>
      <!-- <div id="special_offer" class="special_menu_grid">
      </div> -->
      <div class="row justify-content-center g-0">
        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-sm-6">
          <div class="special_one">
            <div class="offer_per">
                <img src="{{asset('web_assets/images/home/spacialmenu/offerbadge.png')}}" class="sp_img" alt="Special" loading="lazy" />
                <div class="offer_tag">
                <p class="offer_percent">
                25<sub>%</sub>
                </p>
                <p class="offer_percent1">Off</p>
                </div>
            </div>
            <div class="special_menu">
                <img src="{{asset('web_assets/images/home/spacialmenu/m1.png')}}" alt="Special" class="menu_img" loading="lazy"/>
            </div>
            <div class="menu_header">
                <div class="menu_title">
                    <p class="menu_head">Kung Pao Shrimp</p>
                    <div class="ratings">
                        <img src="{{asset('web_assets/images/home/spacialmenu/star.png')}}" alt="">
                        <p class="menu_para"> 4.5</p>
                    </div>
                </div>

                <div class="menu_desc">
                    <p class="menu_desc_list">Pepperoni is an American variety of spicy salami made from cured pork</p>
                </div>

                <div class="menu_title">
                    <p class="menu_head">$250</p>
                </div>
            </div>
          </div>
        </div>
        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-sm-6">
          <div class="special_one">
            <div class="offer_per">
                <img src="{{asset('web_assets/images/home/spacialmenu/offerbadge.png')}}" class="sp_img" alt="Special" loading="lazy" />
                <div class="offer_tag">
                <p class="offer_percent">
                25<sub>%</sub>
                </p>
                <p class="offer_percent1">Off</p>
                </div>
            </div>
            <div class="special_menu">
                <img src="{{asset('web_assets/images/home/spacialmenu/m1.png')}}" alt="Special" class="menu_img" loading="lazy"/>
            </div>
            <div class="menu_header">
                <div class="menu_title">
                    <p class="menu_head">Kung Pao Shrimp</p>
                    <div class="ratings">
                        <div class="ratings">
                            <img src="{{asset('web_assets/images/home/spacialmenu/star.png')}}" alt="">
                            <p class="menu_para"> 4.5</p>
                        </div>
                    </div>
                </div>

                <div class="menu_desc">
                    <p class="menu_desc_list">Pepperoni is an American variety of spicy salami made from cured pork</p>
                </div>

                <div class="menu_title">
                    <p class="menu_head">$250</p>
                </div>
            </div>
          </div>
        </div>
        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-sm-6">
          <div class="special_one">
            <div class="offer_per">
                <img src="{{asset('web_assets/images/home/spacialmenu/offerbadge.png')}}" class="sp_img" alt="Special" loading="lazy" />
                <div class="offer_tag">
                <p class="offer_percent">
                25<sub>%</sub>
                </p>
                <p class="offer_percent1">Off</p>
                </div>
            </div>
            <div class="special_menu">
                <img src="{{asset('web_assets/images/home/spacialmenu/m1.png')}}" alt="Special" class="menu_img" loading="lazy"/>
            </div>
            <div class="menu_header">
                <div class="menu_title">
                    <p class="menu_head">Kung Pao Shrimp</p>
                    <div class="ratings">
                        <img src="{{asset('web_assets/images/home/spacialmenu/star.png')}}" alt="">
                        <p class="menu_para"> 4.5</p>
                    </div>
                </div>

                <div class="menu_desc">
                    <p class="menu_desc_list">Pepperoni is an American variety of spicy salami made from cured pork</p>
                </div>

                <div class="menu_title">
                    <p class="menu_head">$250</p>
                </div>
            </div>
          </div>
        </div>
        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-sm-6">
          <div class="special_one">
            <div class="offer_per">
                <img src="{{asset('web_assets/images/home/spacialmenu/offerbadge.png')}}" class="sp_img" alt="Special" loading="lazy" />
                <div class="offer_tag">
                <p class="offer_percent">
                25<sub>%</sub>
                </p>
                <p class="offer_percent1">Off</p>
                </div>
            </div>
            <div class="special_menu">
                <img src="{{asset('web_assets/images/home/spacialmenu/m1.png')}}" alt="Special" class="menu_img" loading="lazy"/>
            </div>
            <div class="menu_header">
                <div class="menu_title">
                    <p class="menu_head">Kung Pao Shrimp</p>
                    <div class="ratings">
                        <img src="{{asset('web_assets/images/home/spacialmenu/star.png')}}" alt="">
                        <p class="menu_para"> 4.5</p>
                    </div>
                </div>

                <div class="menu_desc">
                    <p class="menu_desc_list">Pepperoni is an American variety of spicy salami made from cured pork</p>
                </div>

                <div class="menu_title">
                    <p class="menu_head">$250</p>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- start we serve the best -->
  <section class="sec_pd">
    <div class="container">
      <!-- heading -->
      <div class="col-xxl-8 col-xl-8 col-lg-10 col-md-12 col-sm-12 m-auto m-auto mb-5 mt-5">
        <div class="text-center animatable fadeInUp">
          <div class="">
            <h1>For our valuable Subscribers</h1>
          </div>
        </div>
        <div class="text-center animatable fadeInUp animated_delay">
          <div class=" ">
            <p class="main_head_sub_para">Sailors of our Ship Serving through our ocean of good food!</p>
          </div>
        </div>
      </div>
      <!-- heading -->
      <div class="col-xxl-10 col-lg-12 col-xl-12 col-md-12 col-sm-12 m-auto">
        <div class="value_subscribe pos_relative">
          <div class="col_center_shadow">
          </div>
          <div class="table_col_bg">
            <div class="row">
              <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 col-sm-12">
                <div class="table_col_pd table_overflow">
                   <div class="col-md-11 m-auto pos_pad">
                    <div class="row g-0 bg_hurry">
                      <div class="col col-md-3 align-self-center">
                        <img src="{{asset('web_assets/images/promotion/others/dine_subscribe.png')}}" alt="" loading="lazy" class="img-fluid pos_top"/>
                      </div>
                      <div class="col col-md-5 align-self-center">
                        <img src="{{asset('web_assets/images/promotion/others/hurryn.png')}}" alt="" loading="lazy" class="img-fluid"/>
                      </div>
                      <div class="col col-md-4 align-self-center ">
                        <div class="">
                          <div class="subscri_off">
                            <div class="d-flex align-items-center justify-content-center">
                              <div class="subscri_per_number">50</div>
                              <div class="subscri_percent">
                                <div class="">%</div>
                                <div class="primary_color">off</div>
                              </div>
                            </div>
                              <p class="mb-0 primary_color fs_small text-center">Grab your Plate now</p>
                            </div>
                          </div>
                      </div>

                    </div>
                   </div>

                  <div class="table_cus_pad" >
                    <table class="table text-white">
                      <tbody class="price_table" id="subscribe_table_left">
                        <tr>
                          <td>
                            <div class="menu_name primary_color">Mexican Fried Chicken</div>
                            <div class="menu_disc ">bathed in green chile, topped with </div>
                          </td>
                          <td>
                            <div class="price">$ 70</div>
                            <div>
                              <del class="del_price">$ 120</del>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <div class="menu_name primary_color">Mexican Fried Chicken</div>
                            <div class="menu_disc ">bathed in green chile, topped with </div>
                          </td>
                          <td>
                            <div class="price">$ 70</div>
                            <div>
                              <del class="del_price">$ 120</del>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <div class="menu_name primary_color">Mexican Fried Chicken</div>
                            <div class="menu_disc ">bathed in green chile, topped with </div>
                          </td>
                          <td>
                            <div class="price">$ 70</div>
                            <div>
                              <del class="del_price">$ 120</del>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <div class="menu_name primary_color">Mexican Fried Chicken</div>
                            <div class="menu_disc ">bathed in green chile, topped with </div>
                          </td>
                          <td>
                            <div class="price">$ 70</div>
                            <div>
                              <del class="del_price">$ 120</del>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <div class="menu_name primary_color">Mexican Fried Chicken</div>
                            <div class="menu_disc ">bathed in green chile, topped with </div>
                          </td>
                          <td>
                            <div class="price">$ 70</div>
                            <div>
                              <del class="del_price">$ 120</del>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <div class="menu_name primary_color">Mexican Fried Chicken</div>
                            <div class="menu_disc ">bathed in green chile, topped with </div>
                          </td>
                          <td>
                            <div class="price">$ 70</div>
                            <div>
                              <del class="del_price">$ 120</del>
                            </div>
                          </td>
                        </tr>
                      </tbody>
                   </table>
                  </div>
                </div>
              </div>
              <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 col-sm-12">
                <div class="table_col_pd">
                  <div class="table_cus_pad table_overflow">
                    <table class="table text-white">
                      <tbody class="price_table" id="subscribe_table_right">
                        <tr>
                          <td>
                            <div class="menu_name primary_color">Mexican Fried Chicken</div>
                            <div class="menu_disc ">bathed in green chile, topped with </div>
                          </td>
                          <td>
                            <div class="price">$ 70</div>
                            <div>
                              <del class="del_price">$ 120</del>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <div class="menu_name primary_color">Mexican Fried Chicken</div>
                            <div class="menu_disc ">bathed in green chile, topped with </div>
                          </td>
                          <td>
                            <div class="price">$ 70</div>
                            <div>
                              <del class="del_price">$ 120</del>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <div class="menu_name primary_color">Mexican Fried Chicken</div>
                            <div class="menu_disc ">bathed in green chile, topped with </div>
                          </td>
                          <td>
                            <div class="price">$ 70</div>
                            <div>
                              <del class="del_price">$ 120</del>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <div class="menu_name primary_color">Mexican Fried Chicken</div>
                            <div class="menu_disc ">bathed in green chile, topped with </div>
                          </td>
                          <td>
                            <div class="price">$ 70</div>
                            <div>
                              <del class="del_price">$ 120</del>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <div class="menu_name primary_color">Mexican Fried Chicken</div>
                            <div class="menu_disc ">bathed in green chile, topped with </div>
                          </td>
                          <td>
                            <div class="price">$ 70</div>
                            <div>
                              <del class="del_price">$ 120</del>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <div class="menu_name primary_color">Mexican Fried Chicken</div>
                            <div class="menu_disc ">bathed in green chile, topped with </div>
                          </td>
                          <td>
                            <div class="price">$ 70</div>
                            <div>
                              <del class="del_price">$ 120</del>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <div class="menu_name primary_color">Mexican Fried Chicken</div>
                            <div class="menu_disc ">bathed in green chile, topped with </div>
                          </td>
                          <td>
                            <div class="price">$ 70</div>
                            <div>
                              <del class="del_price">$ 120</del>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <div class="menu_name primary_color">Mexican Fried Chicken</div>
                            <div class="menu_disc ">bathed in green chile, topped with </div>
                          </td>
                          <td>
                            <div class="price">$ 70</div>
                            <div>
                              <del class="del_price">$ 120</del>
                            </div>
                          </td>
                        </tr>
                      </tbody>
                   </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- sart let's keep in touch -->
  <section class="sec_pd bg_letskeep con_sec_pd pos_relative mq_dic_space" style="padding: 7rem 0 10rem 0;">
    <!-- contact -->
    <div class="">
      <div class="row g-0" id="">
        <!-- <div class="col-md-2">
        </div> -->
        <div class=" col-xxl-9  col-xl-9 col-lg-12 col-md-12 col-sm-12 ms-auto align-self-center bg_brown" style=" position: relative;">
          <div class="con_dflex mq_subscribe">
            <div class="" style="">
              <div class="con_character">
                  <img src="{{asset('web_assets/images/main/dinechar.webp')}}" class="img-fluid mq_dinechar-wd" loding="lazy" alt="" style="margin: 0 auto;display: table;">
                    <!-- bolls top moving animation -->
                    <ul class="circles">
                      <li>
                          <img src="{{asset('web_assets/images/home/contact/instagram.png')}}"/>
                      </li>
                      <li>
                          <img src="{{asset('web_assets/images/home/contact/facebook.png')}}"/>
                      </li>
                      <li>
                          <img src="{{asset('web_assets/images/home/contact/whatsapp.png')}}"/>
                      </li>
                      <li>
                          <img src="{{asset('web_assets/images/home/contact/youtube.png')}}"/>
                      </li>
                      <li>
                          <img src="{{asset('web_assets/images/home/contact/instagram.png')}}"/>
                      </li>
                      <li>
                          <img src="{{asset('web_assets/images/home/contact/facebook.png')}}"/>
                      </li>
                      <li>
                          <img src="{{asset('web_assets/images/home/contact/whatsapp.png')}}"/>
                      </li>
                      <li>
                          <img src="{{asset('web_assets/images/home/contact/youtube.png')}}"/>
                      </li>
                  </ul>
                  <!-- bolls top moving animation -->
              </div>
            </div>
            <div class="contact">
              <div class="con_sec">
                <h2 class="primary_color animatable fadeInUp">Let’s Keep in touch</h2>
                <p class="main_head_sub_para animatable fadeInUp animated_delay">Subscribe to keep up with fresh offers in varities foods and liquors.</p>
              </div>
              <form class="d-flex mq_fdir align-items-center mt-5">
                <div class="">
                  <input type="email" class="form-control keeptouch_form_control rounded-pill me-2 auto" autocomplete="off" id="email" placeholder="Enter Your Email" name="email">
                </div>
                <button type="submit" class="btn common_btn ms-3 mt-xl-0 mt-3">Subscribe</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
