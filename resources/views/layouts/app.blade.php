<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @include('layouts.seo')

    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="">

    <meta name="handheldfriendly" content="true" />
    <meta name="MobileOptimized" content="width" />
    <meta name="referrer" content="no-referrer-when-downgrade">

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests" />

    <title>@stack('title') | {{ translate(config('app.name')) }}</title>
    <link rel="icon" href="{{ get_image(get_settings('favicon')) }}" type="image/x-icon">

    <link rel="stylesheet" href="{{ asset('global/flaticon/css/all/all.css') }}">
    <link rel="stylesheet" href="{{ asset('global/flaticon/css/bold/all.css') }}">
    <link rel="stylesheet" href="{{ asset('global/flaticon/css/brands/all.css') }}">
    <link rel="stylesheet" href="{{ asset('global/flaticon/css/regular/all.css') }}">
    <link rel="stylesheet" href="{{ asset('global/flaticon/css/solid/all.css') }}">
    <link rel="stylesheet" href="{{ asset('global/flaticon/css/thin/rounded.css') }}">
    <link rel="stylesheet" href="{{ asset('global/flaticon/css/thin/straight.css') }}">

    @yield('include_links')
    @stack('css')
</head>

<body>

    @yield('main_content')

    @yield('include_scripts')

    @include('config.toastr')
    @include('config.modal')
    @include('config.init_js_lib')
    @include('config.scripts')
    @include('config.ajax')
    @stack('js')

    <script src="https://unpkg.com/lucide@latest"></script>
</body>

</html>
