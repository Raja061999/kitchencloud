<!DOCTYPE html>
<html lang="en">

<head>
    <title>Lets Dine</title>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover, user-scalable=no, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{csrf_token()}}">
    <link rel="shortcut icon" href="{{ asset('web_assets/images/about/other/round_unact.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,500&display=swap" rel="stylesheet">

    <style>
        @import url('{{ asset('web_assets/css/main/bootstrap.min.css') }}');
        @import url('{{ asset('web_assets/css/main/owl.carousel.min.css') }}');
        @import url('{{ asset('web_assets/css/main/owl.theme.default.min.css') }}');
        @import url('{{ asset('web_assets/css/main/animate.min.css') }}');
        @import url('{{ asset('web_assets/css/main/fonts.css') }}');
        @import url('{{ asset('web_assets/css/main/main.css') }}');
        @import url('{{ asset('web_assets/css/others/foodmenu_card.css') }}');
        @import url('{{ asset('web_assets/css/others/about.css') }}');
        @import url('{{ asset('web_assets/css/others/dinechar_global_sec.css') }}');
        @import url('{{ asset('web_assets/css/main/fog.css') }}'); /*no need for promotion page */
        @import url('{{ asset('web_assets/css/main/cus_scrollme.css') }}'); /*no need for promotion page */
        @import url('{{ asset('web_assets/css/others/gallery.css') }}'); /*no need for promotion page */
        @import url('{{ asset('web_assets/css/others/contact_us.css') }}'); /*no need for promotion page */
        @import url('{{ asset('web_assets/css/others/promotion.css') }}');
        @import url('{{ asset('web_assets/css/main/responsive.css') }}');
        @import url('{{asset('web_assets/css/main/flatpickr.css')}}');


        @if (!(request()->is('/')) && !(request()->is('web/gallery')) && !(request()->is('web/promotion')))
            @import url('{{ asset('web_assets/css/others/menu.css') }}');
        @endif

        @if (!(request()->is('web/menu') ) && !(request()->is('web/promotion') ))
              @import url('{{ asset('web_assets/css/others/index.css') }}');
        @endif
    </style>
    @stack('web_style')
    <script>
        var route_path = "{{url('/')}}";
        var root_path = "{{ URL::to('web_assets/') }}";
        var image_base_path = "{{ URL::to('public/storage/') }}";
        var web_assets_path = "{{URL::to('web_assets/')}}"
        var s3ImagePath = "{{$_ENV['IMAGE_URL']}}"
    </script>
    <script src="https://code.jquery.com/jquery-3.7.0.js" integrity="sha256-JlqSTELeR4TLqP0OG9dxM7yDPqX1ox/HfgiSLBj8+kM=" crossorigin="anonymous"></script>

</head>

<body class="cus_scroll smooth-scroll @if(request()->is('web/story') || request()->is('web/gallery-category') || request()->is('web/gallery') || request()->is('web/promotion') ) bg_body @endif">
    <!-- right side drawer for reservenow form -->
    <div class="set_rsnform_box rsnform_box">
    </div>
    <!-- Header Includes -->
    @if(request()->is('web/contact'))
        @include('layouts.includes.contact_header')
    @elseif(request()->is('web/about'))
        @include('layouts.includes.about_header')
    @else
        @include('layouts.includes.web_header')
    @endif
    <div class="main">
        @yield('main_content')
        <!-- End contact section-->
        @include('layouts.includes.web_footer')
        <!-- main end div -->
    </div>
    <script type="text/javascript" src="{{ asset('web_assets/js/main/jquery.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('web_assets/js/main/bootstrap.min.js') }}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.3/jquery.min.js"></script>
    <script type="text/javascript" src="{{ asset('web_assets/js/main/flatpickr.js') }}"></script>
    <script type="text/javascript" src="{{ asset('web_assets/js/main/main.js') }}"></script>
    <script type="text/javascript" src="{{ asset('web_assets/js/others/index.js') }}"></script>
    <script type="text/javascript" src="{{ asset('web_assets/js/others/about.js') }}"> </script>
    <script type="text/javascript" src="{{ asset('web_assets/js/others/promotion.js') }}"> </script>
    <script type="text/javascript" src="{{ asset('web_assets/js/others/gallery.js') }}"> </script>
    <script type="text/javascript" src="{{ asset('web_assets/js/others/menu.js') }}"></script>
    <script type="text/javascript" src="{{ asset('web_assets/js/others/contact.js') }}"></script>
    <script type="text/javascript" src="{{ asset('web_assets/js/others/specialmenu.js') }}"> </script>

    <!-- owl js -->
    <script type="text/javascript" src="{{ asset('web_assets/js/main/owl.carousel.js') }}"></script>
    <!-- others -->
    <script type="text/javascript" src="{{ asset('web_assets/js/main/jquery.scrollme.js') }}"></script>

    <script type="text/javascript" src="{{ asset('web_assets/js/main/category_mix.js') }}"></script>


    @stack('web_scripts')
    <script>
        function reqHandler(data,method,uri){
            return new Promise(function(resolve,reject){
                $.ajax({
                        url: uri,
                        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        type: method,
                        data: data,
                        contentType: 'application/json',
                        async: true,
                        success: function(response) {
                            resolve(response);
                        },
                        error: function(error) {
                            reject(error);
                        }
                    })
            })
        }
    </script>
</body>

</html>
