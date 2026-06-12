<!doctype html>
<html 
    lang="en" data-layout="vertical" data-topbar="light" dir="rtl" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" 
    data-preloader="enable" data-theme="default" data-theme-colors="default" data-sidebar-visibility="show" data-layout-style="default" 
    data-bs-theme="light" data-layout-width="fluid" data-layout-position="fixed" data-body-image="none" 
>
{{-- data-sidebar-user-show --}}
<head>

    <meta charset="utf-8" />
    {{-- <title>Dashboard | Admin & Dashboard Template</title> --}}
    @yield('title')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('admin/assets/images/favicon.ico') }}">

    <link href="{{ asset('admin/assets/libs/jsvectormap/css/jsvectormap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/assets/libs/swiper/swiper-bundle.min.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"> --}}
    <script src="{{ asset('admin/assets/js/layout.js') }}"></script>
    <link href="{{ asset('admin/assets/css/bootstrap-rtl.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/assets/css/app-rtl.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/assets/css/select_2.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/css/custom-rtl.min.css') }}" rel="stylesheet" type="text/css">
    <style>
        .select2-container, .select2.select2-container {
            width: 595px !important;
        }
        .navbar-menu {
            background: #84BD5E;
            border-left: 1px solid #84BD5E;
            color: white;
            font-weight: bold;
            font-family: 'Arial', sans-serif;
        }
        :is([data-layout=vertical], [data-layout=semibox])[data-sidebar-size=sm] .navbar-brand-box,
        .bg-primary {
            background-color: #84BD5E !important;
        }
        .active>.page-link, .page-link.active {
            background-color: #84BD5E !important;
            border-color: white;
        }
        .navbar-menu .navbar-nav .nav-link,
        .navbar-menu .navbar-nav .nav-sm .nav-link {
            color: white;
            font-weight: bold;
        }
        .navbar-menu .navbar-nav .nav-link {
            font-size: 17px !important;
        }
        .navbar-menu .navbar-nav .nav-sm .nav-link {
            font-size: 13px !important;
        }
    </style>
    <style>
        .custom-select-sort {
            position: relative;
            width: 250px;
        }
    
        .custom-select-sort select {
            width: 100%;
            padding: 10px 30px 10px 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            background-color: #fff;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            cursor: pointer;
        }
    
        .custom-select-sort::after {
            content: '\25BC';
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            color: #777;
            pointer-events: none;
        }
    </style>
    <style>
        .add-button-crud {
            background-color: #84BD5E;
            color: white;
            font-size: 16px;
            padding: 5px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .add-button-crud:hover {
            color: #fff;
            background-color: #679748;
        }
        .plus-sign-crud {
            margin-left: 10px;
            font-size: 18px;
        }
        #scroll-horizontal thead {
            background-color: #F6F6F6;
        }
        .navbar-menu {
            border-top-left-radius: 48px;
            border-bottom-left-radius: 48px;
        }
        .select2-container, .select2.select2-container {
            width: 100% !important;
        }
    </style>
    @yield('css')

</head>

<body>

    <div id="layout-wrapper">

        @include('layouts.admin.navbar')
        @include('layouts.admin.sidebar')
        <div class="vertical-overlay"></div>

        <!-- Page Body Start -->
        <div class="main-content">

            @yield('content')
            @include('layouts.admin.footer')
            
        </div>

    </div>

    <!--start back-to-top-->
    <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top">
        <i class="ri-arrow-up-line"></i>
    </button>
    <!--end back-to-top-->

    <!--preloader-->
    <div id="preloader">
        <div id="status">
            <div class="spinner-border text-primary avatar-sm" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script src="{{ asset('admin/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
    <script src="{{ asset('admin/assets/js/plugins.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/jsvectormap/maps/world-merc.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/pages/dashboard-ecommerce.init.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="{{ asset('admin/assets/js/select_2.js') }}"></script>

    <!-- App js -->
    <script src="{{ asset('admin/assets/js/app.js') }}"></script>
    @yield('script')
</body>
</html>
