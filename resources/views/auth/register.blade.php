@extends(APP)
@push('title', translate('Register'))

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
                        <form action="{{ route('register') }}" method="post">@csrf

                            <div class="d-flex justify-content-between align-items-end mb-4">
                                <h3 class="mb-0"><b>{{ translate('Register') }}</b></h3>
                                <a href="{{ route('login') }}" class="link-primary">{{ translate('Already have an account') }}</a>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">{{ translate('Name') }}</label>
                                <input type="name" name="name" class="form-control" placeholder="User Name">
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">{{ translate('Email Address') }}</label>
                                <input type="email" name="email" class="form-control" placeholder="Email Address">
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">{{ translate('Password') }}</label>
                                <input type="password" name="password" class="form-control" placeholder="Password">
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">{{ translate('Confirm Password') }}</label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password">
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary">{{ translate('Register') }}</button>
                            </div>
                        </form>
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
