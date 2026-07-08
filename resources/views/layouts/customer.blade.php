@extends(APP)

@section('include_links')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
    <link rel="stylesheet" href="{{ asset('backend/assets/fonts/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/fonts/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/fonts/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/fonts/material.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/summernote/summernote.min.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.css') }}" id="main-style-link">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style-preset.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/custom.css') }}">
@endsection

@section('main_content')
    @include('customer::loader')
    @include('customer::sidebar')
    @include('customer::header')

    <div class="pc-container">
        <div class="pc-content">
            @yield('content')
        </div>
    </div>
@endsection



@section('include_scripts')
    <script src="{{ asset('global/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('global/vendor/summernote/summernote.min.js') }}"></script>
    <script src="{{ asset('global/vendor/daterangepicker/moment.min.js') }}"></script>
    <script src="{{ asset('global/vendor/daterangepicker/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/plugins/apexcharts.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/pages/dashboard-default.js') }}"></script>
    <script src="{{ asset('backend/assets/js/plugins/popper.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/plugins/simplebar.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/plugins/bootstrap.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/fonts/custom-font.js') }}"></script>
    <script src="{{ asset('backend/assets/js/pcoded.js') }}"></script>
    <script src="{{ asset('backend/assets/js/plugins/feather.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/custom.js') }}"></script>
@endsection
