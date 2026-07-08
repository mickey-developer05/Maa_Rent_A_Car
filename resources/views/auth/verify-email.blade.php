@extends(APP)
@push('title', translate('Verify Email'))

@section('include_links')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.css') }}" id="main-style-link">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style-preset.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/custom.css') }}">
@endsection


@section('main_content')
    <div class="auth-main">
        <div class="auth-wrapper v3">
            <div class="auth-form">

                <div class="auth-header">
                    <a href="{{ route('home') }}" class="logo-container">
                        <img src="{{ get_image(get_settings('logo')) }}" width="100%" alt="img">
                    </a>
                </div>

                <div class="card my-5">
                    <div class="card-body">

                        <div class="mb-4">
                            <h3 class="mb-3"><b>{{ translate('Verify Email') }}</b></h3>
                            <p>{{ translate('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}</p>
                        </div>

                        @if (session('status') == 'verification-link-sent')
                            <div class="mb-2 font-medium text-sm text-green-600 dark:text-green-400">
                                {{ translate('Verification link has been sent to the email you provided during registration.') }}
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-8">
                                <form action="{{ route('verification.send') }}" class="w-100" method="post">@csrf
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">{{ translate('Resend Verification Email') }}</button>
                                    </div>
                                </form>
                            </div>

                            <div class="col-4">
                                <form action="{{ route('logout') }}" class="w-100" method="post">@csrf
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-danger">{{ translate('Logout') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="auth-footer row">
                    <div class="col-auto my-1">
                        <ul class="list-inline footer-link mb-0">
                            <li class="list-inline-item"><a href="{{ route('home') }}">{{ translate('Home') }}</a></li>
                            <li class="list-inline-item"><a href="{{ route('privacy.policy') }}">{{ translate('Privacy Policy') }}</a></li>
                            <li class="list-inline-item"><a href="{{ route('about.us') }}">{{ translate('About Us') }}</a></li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection


@section('include_scripts')
    <script src="{{ asset('global/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/plugins/bootstrap.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/fonts/custom-font.js') }}"></script>
    <script src="{{ asset('backend/assets/js/pcoded.js') }}"></script>
    <script src="{{ asset('backend/assets/js/custom.js') }}"></script>
@endsection
