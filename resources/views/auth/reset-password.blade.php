{{-- <x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}


@extends(APP)
@push('title', translate('Reset Password'))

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
                        <form action="{{ route('password.store') }}" method="post">@csrf
                            <input type="hidden" name="token" value="{{ $request->route('token') }}">
                            <input type="hidden" name="email" value="{{ old('email', $request->email) }}" required>

                            <div class="d-flex justify-content-between align-items-end mb-4">
                                <h3 class="mb-0"><b>{{ translate('Reset Password') }}</b></h3>
                                <a href="{{ route('login') }}" class="link-primary">{{ translate('Go To Login') }}</a>
                            </div>

                            <div class="form-group mb-3">
                                <label for="new-password" class="form-label">{{ translate('New Password') }}</label>
                                <input type="text" name="password" class="form-control" id="new-password" placeholder="{{ translate('New Password') }}" required autofocus autocomplete="new-password">
                            </div>

                            <div class="form-group mb-3">
                                <label for="confirm-password" class="form-label">{{ translate('Confirm Password') }}</label>
                                <input type="text" name="password_confirmation" class="form-control" id="confirm-password" placeholder="{{ translate('Confirm Password') }}" required autocomplete="new-password">
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary">{{ translate('Update Password') }}</button>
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
