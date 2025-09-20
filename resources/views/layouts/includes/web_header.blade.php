<header class="@if(request()->is('web/menu')) cus_header_h pos_relative  @else @if(request()->is('web/gallery') || request()->is('web/story') || request()->is('web/gallery-category*') || request()->is('web/promotion') ) cus_header_h @else bg_main_banner @endif @endif">
    @if(!(request()->is('web/menu')) && !(request()->is('web/gallery')) && !(request()->is('web/story')) && !(request()->is('web/gallery-category*')) && !(request()->is('web/promotion') ) && !(request()->is('web/privacy-policy') ))
    <div id="back"></div>
    <div id="front"></div>
    @endif
    <div id="" class="bg_nav @if(request()->is('web/menu')) bg_nav fixed-top @endif">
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
    @if (!request()->is('/'))
        </header>
    @endif
