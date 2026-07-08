@extends(APP)

@section('include_links')
    <link rel="stylesheet" href="{{ asset('global/vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('website/css/open-iconic-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('website/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('website/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('website/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('website/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('website/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('website/css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('website/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('website/css/jquery.timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('website/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('website/css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/leaflet/lib/leaflet/leaflet.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/leaflet/leaflet-routing-machine.css') }}">

    <link rel="stylesheet" href="{{ asset('website/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('website/css/custom.css') }}">
@endsection


@section('main_content')
    @include('website.navbar')
    @yield('content')
    @include('website.footer')

    <!-- loader -->
    <div id="ftco-loader" class="show fullscreen">
        <svg class="circular" width="48px" height="48px">
            <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
            <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00" />
        </svg>
    </div>
@endsection


@section('include_scripts')
    <script src="{{ asset('global/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('global/vendor/jquery/jquery-migrate.min.js') }}"></script>
    <script src="{{ asset('website/js/jquery.easing.1.3.js') }}"></script>
    <script src="{{ asset('website/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('website/js/jquery.stellar.min.js') }}"></script>
    <script src="{{ asset('website/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('website/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('website/js/popper.min.js') }}"></script>
    <script src="{{ asset('website/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('website/js/aos.js') }}"></script>
    <script src="{{ asset('website/js/jquery.animateNumber.min.js') }}"></script>
    <script src="{{ asset('website/js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('website/js/jquery.timepicker.min.js') }}"></script>
    <script src="{{ asset('website/js/scrollax.min.js') }}"></script>
    <script src="{{ asset('global/vendor/select2/select2.min.js') }}"></script>
    <script src="{{ asset('global/vendor/leaflet/lib/leaflet/leaflet.js') }}"></script>
    <script src="{{ asset('global/vendor/leaflet/leaflet-routing-machine.js') }}"></script>
    <script src="{{ asset('website/js/main.js') }}"></script>
@endsection
