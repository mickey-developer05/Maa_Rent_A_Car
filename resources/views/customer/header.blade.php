<header class="pc-header">
    <div class="header-wrapper">
        <div class="me-auto pc-mob-drp">
            <ul class="list-unstyled">

                <li class="pc-h-item pc-sidebar-collapse" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{ translate('Hide Menu') }}">
                    <button type="button" class="pc-head-link ms-0 border-0 bg-white" id="sidebar-hide">
                        <i class="ti ti-menu-2"></i>
                    </button>
                </li>


                <li class="pc-h-item pc-sidebar-collapse" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{ translate('View Website') }}">
                    <a href="{{ route('home') }}" class="pc-head-link ms-0" id="sidebar-hide">
                        <i class="ti ti-world"></i>
                    </a>
                </li>

                <li class="pc-h-item pc-sidebar-popup">
                    <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>

                <li class="d-flex align-items-center">
                    <form action="{{ route('select.language') }}" method="post">@csrf
                        <select name="language" class="form-control w-130" id="language-selector">
                            <option value="">{{ translate('Select language') }}</option>
                            @foreach (get_languages() as $lang)
                                <option value="{{ $lang }}" @selected($lang == (session('language') ?? get_settings('language'))) class="text-capitalize">{{ $lang }}</option>
                            @endforeach
                        </select>
                    </form>
                </li>
            </ul>
        </div>
        <!-- [Mobile Media Block end] -->
        <div class="ms-auto">
            <ul class="list-unstyled">
                <li class="dropdown pc-h-item header-user-profile">
                    <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" data-bs-auto-close="outside" aria-expanded="false">
                        <span class="me-2">{{ auth()->user()->name }}</span>
                        <img src="{{ get_image(auth()->user()->photo ?? 'user') }}" alt="user-image" class="user-avtar">
                    </a>
                    <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
                        <div class="dropdown-item flex-column border-bottom">
                            <h6>{{ auth()->user()->name }}</h6>
                            <span>{{ auth()->user()->email }}</span>
                        </div>
                        <a href="{{ route('customer.profile') }}" class="dropdown-item">
                            <i class="ti ti-edit-circle"></i>
                            <span>{{ translate('My Profile') }}</span>
                        </a>
                        <form action="{{ route('logout') }}" method="post">@csrf
                            <a href="{{ route('logout') }}" class="dropdown-item" onclick="event.preventDefault();this.closest('form').submit();">
                                <i class="ti ti-power"></i>
                                <span>{{ translate('Logout') }}</span>
                            </a>
                        </form>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</header>
