<!DOCTYPE html>
<html lang="en">


<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title> @yield('title')</title>
    <!-- favicons Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('img/kazibu.png') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/kazibu.png') }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/kazibu.png') }}" />
    <meta name="description" content="Zeinet HTML 5 Template " />

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('frontend/vendors/bootstrap/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/animate/animate.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/animate/custom-animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/fontawesome/css/all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/jarallax/jarallax.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/jquery-magnific-popup/jquery.magnific-popup.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/nouislider/nouislider.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/nouislider/nouislider.pips.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/odometer/odometer.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/swiper/swiper.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/zeinet-icons/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/vendors/zeinet-icons-two/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/vendors/tiny-slider/tiny-slider.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/reey-font/stylesheet.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/owl-carousel/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/owl-carousel/owl.theme.default.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/bxslider/jquery.bxslider.css')  }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/bootstrap-select/css/bootstrap-select.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/vegas/vegas.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendors/timepicker/timePicker.css') }}" />

    <!-- template styles -->
    <link rel="stylesheet" href="{{ asset('frontend/css/zeinet.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/zeinet-color-1.css') }}" />
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.fbAsyncInit = function() {
            FB.init({
                xfbml: true,
                version: 'v17.0'
            });
        };
    </script>

    @yield('styles')
</head>
    <body class="custom-cursor">

        <div class="custom-cursor__cursor"></div>
        <div class="custom-cursor__cursor-two"></div>

        <div class="preloader">
            <div class="preloader__image"></div>
        </div>
        <!-- /.preloader -->
        <div id="fb-root"></div>
        @yield('content')
        <!-- Your Messenger Chat Plugin -->
        <div class="fb-customerchat"
            attribution="setup_tool"
            page_id="116319363610666">
        </div>
        <a href="#" data-target="html" class="scroll-to-target scroll-to-top"><i class="zeinet-icons-two-arrow-up"></i></a>

        <script src="{{ asset('frontend/vendors/jquery/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/jarallax/jarallax.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/jquery-ajaxchimp/jquery.ajaxchimp.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/jquery-appear/jquery.appear.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/jquery-circle-progress/jquery.circle-progress.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/jquery-magnific-popup/jquery.magnific-popup.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/jquery-validate/jquery.validate.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/nouislider/nouislider.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/odometer/odometer.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/swiper/swiper.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/tiny-slider/tiny-slider.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/wnumb/wNumb.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/wow/wow.js') }}"></script>
        <script src="{{ asset('frontend/vendors/isotope/isotope.js') }}"></script>
        <script src="{{ asset('frontend/vendors/countdown/countdown.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/owl-carousel/owl.carousel.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/bxslider/jquery.bxslider.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/bootstrap-select/js/bootstrap-select.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/vegas/vegas.min.js') }}"></script>
        <script src="{{ asset('frontend/vendors/jquery-ui/jquery-ui.js') }}"></script>
        <script src="{{ asset('frontend/vendors/timepicker/timePicker.js') }}"></script>
        <script src="{{ asset('frontend/vendors/circleType/jquery.circleType.js') }}"></script>
        <script src="{{ asset('frontend/vendors/circleType/jquery.lettering.min.js') }}"></script> 
        <script src="{{ asset('admin/js/select2.min.js') }}"></script>

        <!-- template js -->
        <script src="{{ asset('frontend/js/zeinet.js') }}"></script>
        @yield('scripts')
    </body>
</html>