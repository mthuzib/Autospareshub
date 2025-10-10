<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Supervisor Portal')</title> {{-- Dynamically set title --}}

    <link rel="stylesheet" href="{{ asset('src/supervisor/assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('src/supervisor/assets/vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('src/supervisor/assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('src/supervisor/assets/vendors/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('src/supervisor/assets/vendors/font-awesome/css/font-awesome.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('src/supervisor/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('src/supervisor/assets/css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('src/supervisor/assets/images/favicon.png') }}" />

    {{-- You can add more head elements or scripts here, perhaps using another yield --}}
    @yield('head_styles')
    @yield('head_scripts')
</head>

<body>
    <div class="container-scroller">
        <div class="row p-0 m-0 proBanner" id="proBanner">
            <div class="col-md-12 p-0 m-0">
                <div class="card-body card-body-padding d-flex align-items-center justify-content-between">
                    <div class="ps-lg-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <p class="mb-0 font-weight-medium me-3 buy-now-text">Free 24/7 customer support, updates,
                                and more with this template!</p>
                            <a href="https://www.bootstrapdash.com/product/purple-bootstrap-admin-template/"
                                target="_blank" class="btn me-2 buy-now-btn border-0">Buy Now</a>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <a href="https://www.bootstrapdash.com/product/purple-bootstrap-admin-template/"><i
                                class="mdi mdi-home me-3 text-white"></i></a>
                        <button id="bannerClose" class="btn border-0 p-0">
                            <i class="mdi mdi-close text-white mr-0"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- partial:partials/_navbar.html -->
        @include('supervisor.layouts.components._navbar') {{-- Include the navbar component --}}
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_sidebar.html -->
           @include('supervisor.layouts.components._sidebar') {{-- Include the sidebar component --}}
            <!-- partial -->
            <!-- main-panel -->

            <div class="main-panel">
                <!-- content-wrapper -->
                @yield('content') {{-- Main content area where page-specific content will be injected --}}
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                @include('supervisor.layouts.components._footer') {{-- Include the footer component --}}
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>

    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="{{ asset('src/supervisor/assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="{{ asset('src/supervisor/assets/vendors/chart.js/chart.umd.js') }}"></script>
    <script src="{{ asset('src/supervisor/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="{{ asset('src/supervisor/assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('src/supervisor/assets/js/misc.js') }}"></script>
    <script src="{{ asset('src/supervisor/assets/js/settings.js') }}"></script>
    <script src="{{ asset('src/supervisor/assets/js/todolist.js') }}"></script>
    <script src="{{ asset('src/supervisor/assets/js/jquery.cookie.js') }}"></script>
    <!-- endinject -->
    @stack('scripts') {{-- Stack for additional scripts --}}
</body>

</html>
