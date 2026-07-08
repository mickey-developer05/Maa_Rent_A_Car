@php
    $current_route = Route::currentRouteName();
@endphp

<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header justify-content-center mt-1">
            <a href="{{ route('customer.dashboard') }}" class="b-brand text-primary">
                <img src="{{ get_image(get_settings('logo')) }}" class="img-fluid logo-lg" alt="logo">
            </a>
        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                <li class="pc-item @if ($current_route == 'admin.dashboard') active @endif">
                    <a href="{{ route('admin.dashboard') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                        <span class="pc-mtext">{{ translate('Dashboard') }}</span>
                    </a>
                </li>


                <li class="pc-item @if ($current_route == 'admin.vehicles.brands') active @endif">
                    <a href="{{ route('admin.vehicles.brands') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-brand-codesandbox"></i></span>
                        <span class="pc-mtext">{{ translate('VH Brands') }}</span>
                    </a>
                </li>


                <li class="pc-item @if ($current_route == 'admin.vehicles' || $current_route == 'admin.vehicles.create' || $current_route == 'admin.vehicles.edit') active @endif">
                    <a href="{{ route('admin.vehicles') }}" class="pc-link ">
                        <span class="pc-micon"><i class="ti ti-car"></i></span>
                        <span class="pc-mtext">{{ translate('Vehicles') }}</span>
                    </a>
                </li>


                {{-- <li class="pc-item @if ($current_route == 'admin.vehicles.rents') active @endif">
                    <a href="{{ route('admin.vehicles.rents') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-report-money"></i></span>
                        <span class="pc-mtext">{{ translate('VH Rents') }}</span>
                    </a>
                </li> --}}


                <li class="pc-item @if ($current_route == 'admin.drivers') active @endif">
                    <a href="{{ route('admin.drivers') }}" class="pc-link ">
                        <span class="pc-micon"><i class="ti ti-steering-wheel"></i></span>
                        <span class="pc-mtext">{{ translate('Drivers') }}</span>
                    </a>
                </li>


                <li class="pc-item @if ($current_route == 'admin.destination.rents') active @endif">
                    <a href="{{ route('admin.destination.rents') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-report-money"></i></span>
                        <span class="pc-mtext">{{ translate('Destination Rents') }}</span>
                    </a>
                </li>


                <li class="pc-item @if ($current_route == 'admin.reservations' || $current_route == 'admin.reservations.preview' || $current_route == 'admin.reservations.create' || $current_route == 'admin.reservations.edit') active @endif">
                    <a href="{{ route('admin.reservations') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-bookmark"></i></span>
                        <span class="pc-mtext">{{ translate('Reservations') }}</span>

                        @php
                            $pending_reservation = App\Models\Reservation::where('status', 0)->count();
                            $on_trip = App\Models\Reservation::where('status', 1)->count();
                        @endphp

                        @if ($pending_reservation)
                            <span class="badge bg-light-danger rounded-pill">{{ $pending_reservation }}</span>
                        @endif

                        @if ($on_trip)
                            <span class="badge bg-light-primary rounded-pill">{{ $on_trip }}</span>
                        @endif
                    </a>
                </li>


                <li class="pc-item pc-hasmenu @if ($current_route == 'admin.expenses' || $current_route == 'admin.expenses.labels') pc-trigger active @endif">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-chart-pie"></i></span>
                        <span class="pc-mtext">{{ translate('Expenditure') }}</span>
                        <span class="pc-arrow"><i class="ti ti-chevron-right"></i></span>
                    </a>

                    <ul class="pc-submenu" style="display: block; box-sizing: border-box;">
                        <li class="pc-item @if ($current_route == 'admin.expenses') active @endif"><a class="pc-link" href="{{ route('admin.expenses') }}">{{ translate('Daily Expense') }}</a></li>
                        <li class="pc-item @if ($current_route == 'admin.expenses.labels') active @endif"><a class="pc-link" href="{{ route('admin.expenses.labels') }}">{{ translate('Expense Labels') }}</a></li>
                    </ul>
                </li>


                <li class="pc-item @if ($current_route == 'admin.reports') active @endif">
                    <a href="{{ route('admin.reports') }}" class="pc-link ">
                        <span class="pc-micon"><i class="ti ti-calculator"></i></span>
                        <span class="pc-mtext">{{ translate('Reports') }}</span>
                    </a>
                </li>


                <li class="pc-item @if ($current_route == 'admin.our.services') active @endif">
                    <a href="{{ route('admin.our.services') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-basket"></i></span>
                        <span class="pc-mtext">{{ translate('Our Services') }}</span>
                    </a>
                </li>


                <li class="pc-item pc-hasmenu @if ($current_route == 'admin.quotations' || $current_route == 'admin.quotations.create' || $current_route == 'admin.quotations.manage' || $current_route == 'admin.quotations.edit' || $current_route == 'admin.quotation.management') pc-trigger active @endif">
                    <a href="{{ route('admin.quotations') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-list-search"></i></span>
                        <span class="pc-mtext">{{ translate('Quotations') }}</span>
                    </a>
                </li>


                <li class="pc-item @if ($current_route == 'admin.divisions' || $current_route == 'admin.divisions.create' || $current_route == 'admin.divisions.edit' || $current_route == 'admin.divisions.manage') active @endif">
                    <a href="{{ route('admin.divisions') }}" class="pc-link ">
                        <span class="pc-micon"><i class="ti ti-map-pin"></i></span>
                        <span class="pc-mtext">{{ translate('Division Menu') }}</span>
                    </a>
                </li>


                {{-- <li class="pc-item @if ($current_route == 'admin.ads' || $current_route == 'admin.ads.create' || $current_route == 'admin.ads.edit') active @endif">
                    <a href="{{ route('admin.ads') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-ad"></i></span>
                        <span class="pc-mtext">{{ translate('Ads') }}</span>
                    </a>
                </li> --}}


                <li class="pc-item @if ($current_route == 'admin.blogs' || $current_route == 'admin.blogs.create' || $current_route == 'admin.blogs.edit') active @endif">
                    <a href="{{ route('admin.blogs') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-news"></i></span>
                        <span class="pc-mtext">{{ translate('Blogs') }}</span>
                    </a>
                </li>


                <li class="pc-item @if ($current_route == 'admin.profile') active @endif">
                    <a href="{{ route('admin.profile') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-user"></i></span>
                        <span class="pc-mtext">{{ translate('My Profile') }}</span>
                    </a>
                </li>


                <li class="pc-item pc-hasmenu ">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-settings"></i></span>
                        <span class="pc-mtext">{{ translate('Settings') }}</span>
                        <span class="pc-arrow"><i class="ti ti-chevron-right"></i></span>
                    </a>

                    <ul class="pc-submenu" style="display: block; box-sizing: border-box;">
                        <li class="pc-item"><a class="pc-link" href="{{ route('admin.settings') }}">{{ translate('System Settings') }}</a></li>
                        <li class="pc-item"><a class="pc-link" href="{{ route('admin.home.sliders') }}">{{ translate('Home Sliders') }}</a></li>
                        <li class="pc-item"><a class="pc-link" href="{{ route('admin.website.settings') }}">{{ translate('Website Settings') }}</a></li>
                        <li class="pc-item"><a class="pc-link" href="{{ route('admin.payment.options') }}">{{ translate('Payment Options') }}</a></li>
                        <li class="pc-item"><a class="pc-link" href="{{ route('admin.about.settings') }}">{{ translate('About Settings') }}</a></li>
                        {{-- <li class="pc-item"><a class="pc-link" href="{{ route('admin.smtp.settings') }}">{{ translate('SMTP Settings') }}</a></li> --}}
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
