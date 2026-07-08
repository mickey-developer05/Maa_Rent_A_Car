@extends(APP)
@push('title', translate('Page Not Available'))

@section('include_links')
    <link rel="stylesheet" href="{{ asset('global/vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('website/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('website/css/custom.css') }}">
@endsection


@section('main_content')
    @include('website.navbar')
    <section class="breadcrumb-container">
        <img src="{{ asset('website/images/bg_1.jpg') }}" alt="section-banner" width="100%">

        <div class="ftco-animate pb-3">
            <h1 class="bread">@yield('code') @yield('message')</h1>
        </div>
    </section>

    <section class="ftco-section bg-light error-page">
        <div class="container-lg bg-white p-5">
            <div class="row">
                <div class="col-md-6 col-xl-4 offset-xl-4 offset-md-3">
                    <div class="img-container">
                        <img src="{{ asset('global/images/error.jpg') }}" class="img-fluid" alt="error-banner">
                    </div>

                    <p class="mb-0 fs-5 fw-medium text-dark text-center">
                        {{ translate('Ops!') }}
                        @yield('code')
                        @yield('message')
                    </p>

                    <p class="text-center">{{ translate('The page you requested is not available.') }}</p>

                    <p class="text-center">
                        <a href="{{ route('home') }}" class="btn btn-primary">{{ translate('Back To Home') }}</a>
                    </p>
                </div>
            </div>
        </div>
    </section>

    @include('website.footer')
@endsection
