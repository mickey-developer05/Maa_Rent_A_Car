@php
    $current_route = Route::currentRouteName();
@endphp


<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">

    <div class="top-bar w-100 py-2">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6">
                    <p class="text-center text-lg-left text-white mb-0">{{ get_settings('slogan') }}</p>
                </div>

                <div class="col-lg-6 d-flex align-items-center justify-content-center justify-content-lg-end gap-3">
                    <p class="text-white mb-0"><span class="d-none d-md-inline-block">{{ translate('Contact') }} : </span><a href="tel:{{ get_settings('system_phone') }}" class="text-white">{{ get_settings('system_phone') }}</a> ({{ get_settings('time') }})</p>

                    {{-- <form action="{{ route('select.language') }}" method="post">@csrf
                        <select name="language" class="bg-transparent border-0 cursor-pointer m-0" id="language-selector">
                            <option value="">{{ translate('Select language') }}</option>
                            @foreach (get_languages() as $lang)
                                <option value="{{ $lang }}" @selected($lang == (session('language') ?? get_settings('language'))) class="text-capitalize">{{ ucfirst($lang) }}</option>
                            @endforeach
                        </select>
                    </form> --}}
                </div>
            </div>
        </div>
    </div>

    <div class="container align-items-center">

        <button class="navbar-toggler d-flex align-items-center gap-3 d-lg-none p-1" type="button" data-bs-toggle="collapse" data-bs-target="#main-nav" aria-controls="main-nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="oi oi-menu"></span>
        </button>

        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ get_image(get_settings('logo')) }}" alt="logo" width="60px">
        </a>

        <div class="collapse navbar-collapse order-4 order-lg-0" id="main-nav">
            <ul class="navbar-nav mx-auto align-items-lg-center">

                <li class="nav-item @if ($current_route == 'browse.vehicles' || $current_route == 'vehicle.show') active @endif">
                    <a href="{{ route('browse.vehicles') }}" class="nav-link">{{ translate('Vehicles') }}</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle js-dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ translate('Quotation') }}
                    </a>

                    <ul class="dropdown-menu">
                        @foreach (App\Models\Quotation::orderBy('order', 'asc')->get() as $quotation)
                            <li>
                                <a class="dropdown-item" href="{{ route('quotations', $quotation->slug) }}">
                                    {{ $quotation->menu_title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                <li class="nav-item @if ($current_route == 'map') active @endif">
                    <a href="{{ route('map') }}" class="nav-link">{{ translate('Map') }}</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle js-dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ translate('Division') }}
                    </a>

                    <ul class="dropdown-menu">
                        @foreach (App\Models\Division::orderBy('order', 'asc')->get() as $division)
                            <li>
                                <a class="dropdown-item" href="{{ route('divisional.rents', $division->slug) }}">
                                    {{ $division->menu_title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>
            </ul>
        </div>

        @auth
            <div class="e-dropdown d-flex">
                <span class="user-avatar" id="dropdownTrigger">
                    <img src="{{ get_image(auth()->user()->photo ?? 'user') }}" alt="user-avatar">
                </span>
                <div class="e-dropdown-menu" id="dropdownMenu">
                    <a class="e-dropdown-item" href="{{ route(auth()->user()->role . '.dashboard') }}">
                        <i class="fi fi-rr-dashboard"></i>
                        {{ translate('Dashboard') }}
                    </a>


                    <a class="e-dropdown-item" href="{{ route(auth()->user()->role . '.reservations') }}">
                        <i class="fi fi-rr-bookmark"></i>
                        {{ translate('Reservations') }}
                    </a>


                    <a class="e-dropdown-item" href="{{ route(auth()->user()->role . '.profile') }}">
                        <i class="fi fi-rr-clipboard-user"></i>
                        {{ translate('Profile') }}
                    </a>


                    <form action="{{ route('logout') }}" method="post">@csrf
                        <a href="{{ route('logout') }}" class="e-dropdown-item" onclick="event.preventDefault();this.closest('form').submit();">
                            <i class="fi fi-rr-power"></i>
                            <span>{{ translate('Logout') }}</span>
                        </a>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary rounded-pill">{{ translate('Login') }}</a>
        @endauth
    </div>
</nav>


@push('js')
    <script>
        $(document).ready(function() {
            $('#dropdownTrigger').click(function(event) {
                var $dropdownMenu = $('#dropdownMenu');
                $dropdownMenu.toggleClass('show');
                event.stopPropagation();
            });

            $(document).click(function(event) {
                var $dropdown = $('.e-dropdown');
                if (!$(event.target).closest($dropdown).length) {
                    $('#dropdownMenu').removeClass('show');
                }
            });
        });
    </script>
@endpush
