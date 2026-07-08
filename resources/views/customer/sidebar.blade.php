@php
    $current_route = Route::currentRouteName();
@endphp

<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header justify-content-center mt-2">
            <a href="{{ route('customer.dashboard') }}" class="b-brand text-primary">
                <img src="{{ get_image(get_settings('logo')) }}" class="img-fluid logo-lg" alt="logo">
            </a>
        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                <li class="pc-item @if ($current_route == 'customer.dashboard') active @endif">
                    <a href="{{ route('customer.dashboard') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                        <span class="pc-mtext">{{ translate('Dashboard') }}</span>
                    </a>
                </li>


                <li class="pc-item @if ($current_route == 'customer.vehicle.reservations') active @endif">
                    <a href="{{ route('customer.vehicle.reservations') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-bookmark"></i></span>
                        <span class="pc-mtext">{{ translate('Reservations') }}</span>

                        @php
                            $pending_reservation = App\Models\Reservation::where('user_id', auth()->user()->id)
                                ->where('status', 0)
                                ->count();
                        @endphp

                        @if ($pending_reservation)
                            <span class="badge bg-light-danger rounded-pill">{{ $pending_reservation }}</span>
                        @endif
                    </a>
                </li>


                <li class="pc-item @if ($current_route == 'customer.profile') active @endif">
                    <a href="{{ route('customer.profile') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-user"></i></span>
                        <span class="pc-mtext">{{ translate('My Profile') }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
