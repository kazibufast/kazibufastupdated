<!DOCTYPE html>
<html lang="zxx">

<head>
    
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title> @yield('title') - {{ env('APP_NAME') }}</title>

    <link rel="icon" href="{{ asset('img/kazibufast.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('admin/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/themify-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/swiper.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/select2.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/nice-select.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/gijgo.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/tagsinput.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/jquery.dataTables.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/responsive.dataTables.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/buttons.dataTables.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/morris.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/material-icons.css') }}" />

    <link rel="stylesheet" href="{{ asset('admin/css/metisMenu.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/default.css') }}" id="colorSkinCSS">
    @yield('styles')
</head>
<body class="crm_body_bg">

 @include('layouts.sidebar')



    <section class="main_content dashboard_part">
        @include('layouts.header')
        <div class="main_content_iner ">
            <div class="container-fluid plr_30 body_white_bg pt_30">
                <div class="row justify-content-center">
                    
                    @yield('content')
                    
                </div>
            </div>
        </div>

        @include('layouts.footer')
    </section>

    <script src="{{ asset('admin/js/jquery-3.4.1.min.js') }}"></script>
    <script src="{{ asset('admin/js/popper.min.js') }}"></script>
    <script src="{{ asset('admin/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('admin/js/metisMenu.js') }}"></script>
    <script src="{{ asset('admin/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('admin/js/Chart.min.js') }}"></script>
    <script src="{{ asset('admin/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('admin/js/swiper.min.js') }}"></script>
    <script src="{{ asset('admin/js/select2.min.js') }}"></script>
    <script src="{{ asset('admin/js/gijgo.min.js') }}"></script>
    <script src="{{ asset('admin/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('admin/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('admin/js/buttons.flash.min.js') }}"></script>
    <script src="{{ asset('admin/js/jszip.min.js') }}"></script>
    <script src="{{ asset('admin/js/pdfmake.min.js') }}"></script>
    <script src="{{ asset('admin/js/vfs_fonts.js') }}"></script>
    <script src="{{ asset('admin/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('admin/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('admin/js/chart2.min.js') }}"></script>
    <script src="{{ asset('admin/js/jquery.barfiller.js') }}"></script>
    <script src="{{ asset('admin/js/tagsinput.js') }}"></script>
    <script src="{{ asset('admin/js/apexcharts.js') }}"></script>
    <script src="{{ asset('admin/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('admin/js/jquery.PrintArea.js') }}"></script>
    <script src="{{ asset('admin/js/custom.js') }}"></script>
    <!-- <script src="{{ asset('admin/js/active_chart.js') }}"></script>
    <script src="{{ asset('admin/js/radial_active.js') }}"></script>
    <script src="{{ asset('admin/js/stackbar.js') }}"></script>
    <script src="{{ asset('admin/js/area_chart.js') }}"></script>
    <script src="{{ asset('admin/js/bar_active_1.js') }}"></script>
    <script src="{{ asset('admin/js/chartjs_active.js') }}"></script> -->

    <script>

        $('#logout').click(function(e){
            e.preventDefault();
            swal({
                title: "Confirmation",
                text: "Are you sure you want to logout?",
                icon: "warning",
                buttons: ["No", "Yes"],
                dangerMode: false,
            })
            .then((willLogout) => {
                if (willLogout){

                    $('#logout-form').submit();
                    
                }
            });
        });

    </script>
    @yield('scripts')
    
</body>
</html>