@extends(APP)

@section('include_links')
    <link rel="stylesheet" href="{{ asset('global/fonts/public_sans/stylesheet.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/fonts/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/fonts/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/fonts/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/fonts/material.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/summernote/summernote-lite.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/quill/quill.snow.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/chosen/chosen.min.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/daterangepicker/daterangepicker.css') }}">

    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.css') }}" id="main-style-link">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style-preset.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/custom.css') }}">
@endsection


@section('main_content')
    @include('admin::loader')
    @include('admin::sidebar')
    @include('admin::header')

    <div class="pc-container">
        <div class="pc-content">
            @yield('content')
        </div>
    </div>
@endsection


@section('include_scripts')
    <script src="{{ asset('global/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('global/vendor/summernote/summernote-lite.js') }}"></script>
    <script src="{{ asset('global/vendor/quill/quill.min.js') }}"></script>
    <script src="{{ asset('global/vendor/chosen/chosen.jquery.min.js') }}"></script>
    <script src="{{ asset('global/vendor/daterangepicker/moment.min.js') }}"></script>
    <script src="{{ asset('global/vendor/daterangepicker/daterangepicker.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/jquery-ui.min.js"></script>

    <script src="{{ asset('backend/assets/js/plugins/choices.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/pages/dashboard-default.js') }}"></script>
    <script src="{{ asset('backend/assets/js/plugins/popper.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/plugins/simplebar.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/plugins/bootstrap.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/fonts/custom-font.js') }}"></script>
    <script src="{{ asset('backend/assets/js/pcoded.js') }}"></script>
    <script src="{{ asset('backend/assets/js/plugins/feather.min.js') }}"></script>
@endsection
