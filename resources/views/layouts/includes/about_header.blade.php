<header class="bg_abthdr_greadient" >
    <div id="" class="bg_nav mq_hdr_align" style="">
      <nav class="navbar navbar-expand-lg ">
        <div class="container nav_con_bg p-lg-0">
          <a href="{{ route('home') }}" class="navbar-brand p-md-0"><img src="{{asset('/web_assets/images/header/logo.webp')}}" class="logo"></a>
          <button class="navbar-toggler collapsed humber_btn" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="icon-bar top-bar"></span>
            <span class="icon-bar middle-bar"></span>
            <span class="icon-bar bottom-bar"></span>
         </button>

         <div class="collapse navbar-collapse nav-list" id="mynavbar">
            <div class="overlay"></div>
                <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item main_menu">
                    <a href="{{ route('home') }}" class="nav-link mainmenu_text {{(request()->is('Home') || request()->is('/')) ? 'nav-active' : ''}}">Home</a>
                </li>
                <li class="nav-item main_menu">
                    <a href="{{ route('gallery') }}" class="nav-link mainmenu_text {{request()->is('web/gallery*') ? 'nav-active' : ''}}">Gallery</a>
                </li>
                <li class="nav-item main_menu">
                    <a href="{{ route('menu') }}" class="nav-link mainmenu_text {{request()->is('web/menu*') ? 'nav-active' : ''}}">Our Menu</a>
                </li>
                <li class="nav-item main_menu">
                    <a href="{{ route('about') }}" class="nav-link mainmenu_text {{request()->is('web/about*') ? 'nav-active' : ''}}">About</a>
                </li>
                <li class="nav-item main_menu">
                    <a href="{{ route('contact') }}" class="nav-link mainmenu_text {{request()->is('web/contact*') ? 'nav-active' : ''}}">Contact Us</a>
                </li>
                <li class="nav-item main_menu me-0">
                    <button class="btn online_order_btn reservenow dull_btn" type="button">Reserve Now</button>
                </li>
                </ul>

            </div>
        </div>
      </nav>
    </div>
    <section id="ourstory" class="sec_pd  pos_relative start_sec_mt" >
      <!-- contact -->
      <div class="">
        <div class="row g-0" id="">
          <div class=" col-xxl-9  col-xl-10 col-lg-12 col-md-12 col-sm-12 ms-auto align-self-center bg_black" style=" position: relative;">
            <div class="con_dflex container p-0">
              <div class="" style="">
                <div class="con_character ">
                    <img src="{{asset('web_assets/images/main/dinechar.webp')}}" class="img-fluid mr-8 mq_dinechar-wd pntr_ev_non" loading="lazy" style="margin: 0 auto;display: table;">
                </div>
              </div>
              <div class="our_story animatable fadeInUp">
                <div class="our_sec ps-xl-5">
                  <h3 class="primary_color m-xl-5 pl-3">Our story</h3>
                  <p class="ourstory_sub_para m-xl-5 pl-3">Since our inception in 2018, our mission has gone beyond serving meals. The urge to offer unrelenting dedication to our valued visitors made us engage in a culinary adventure to craft exceptional dining experiences. Step inside a realm of tranquility and refinement, where you can fully savor each moment of your culinary voyage. Inside our establishment, visionary chefs create a symphony of flavors with the freshest ingredients and imported quality spices, resulting in a wide range of global-inspired cuisine. Every element, from the artfully designed decor to the plush furnishings, conspires to create an ambience where indulgence knows no bounds. To all the fellow gourmet explorers who want to relish every meticulously created element, Let's Dine will be your best pick. Join us to elevate your dining experience beyond the ordinary, embarking on an adventure that inscribes unforgettable memories in your life's tapestry.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section id="" class="sec_pd">
      <div class="container">
        <div class="col-md-12">
          <div class="row">
            <div class="col-xxl-4 col-xl-4 col-lg-12 col-md-12 col-sm-12"></div>
            <div class="col-xxl-8 col-xl-8 col-lg-12 col-md-12 col-sm-12">
              <div class="row our_item_sec">
                <div class="col-md-6 align-self-center our_item">
                  <div class="col_hd primary_color our_item_in">
                    <h3>
                      <span class="tabimg"><img src="{{asset('web_assets/images/about/other/round_act.png')}}"/></span>ur Mission
                    </h3>
                    <div id="column1" class="column">
                      <p class="testp custom_justify">At Let’s Dine, our mission is to tantalize your taste buds with exceptional flavors, sourced from the finest ingredients. We're dedicated to creating a welcoming haven where every meal is a celebration of culinary artistry and unforgettable dining experiences, making your visit a cherished memory</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-6 align-self-center our_item">
                  <div class="col_hd our_item_in">
                    <h3>
                      <span class="tabimg"><img src="{{asset('web_assets/images/about/other/round_unact.png')}}"/></span>ur Vision
                    </h3>
                    <div id="column2" class="column">
                      <p class="testp custom_justify">At Let’s Dine, our vision is to redefine the art of dining by seamlessly blending exquisite cuisine, exceptional service, and captivating ambience. We aim to create a culinary destination where every guest is treated to a memorable gastronomic journey, leaving them with a lasting appreciation for the pleasures of fine dining</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          </div>

        </div>
      </div>
    </section>

  </header>
