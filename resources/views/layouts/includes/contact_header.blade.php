<header class="cus_header_h bg_contact">
    <!-- header -->
    <div id="" class="bg_nav">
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
    <!-- get in touch -->
    <section class="sec_pd bg_con_brown gettouch_ver_center">
      <div class="container">
        <div class="row">
          <!-- heading -->
          <div class="col-xxl-6 col-xl-6 col-lg-10 col-md-12 col-sm-12 m-auto m-auto mb-md-4">
            <div class="text-center">
              <div class="">
                <h1 class="animatable fadeInUp">Get in touch with Us</h1>
                <p class="animatable fadeInUp animated_delay">Have a query or feedback? We'd love to hear from you! Reach out to us through the contact information provided, and our friendly team will be delighted to assist you with reservations, inquiries, or any special requests</p>
              </div>
            </div>
          </div>
         <!-- heading -->

        </div>
        <div class="row branchName">
         </div>
         <div class="container">

</div>
      </div>
    </section>
  </header>
