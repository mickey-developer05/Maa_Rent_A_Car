@extends(ADMIN)
@push('title', translate('Dashboard'))

@section('content')
    <div class="row">
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-2 f-w-400 text-muted">{{ translate('Total Vehicles') }}</h6>
                    <h4 class="mb-3">
                        <span class="badge bg-light-primary ">
                            {{ App\Models\Vehicle::count() }}
                            {{ translate('Vehicles') }}
                        </span>
                    </h4>
                </div>
            </div>
        </div>


        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-2 f-w-400 text-muted">{{ translate('Total Customers') }}</h6>
                    <h4 class="mb-3">
                        <span class="badge bg-light-primary ">
                            {{ App\Models\User::whereNot('role', 'admin')->count() }}
                            {{ translate('Customers') }}
                        </span>
                    </h4>
                </div>
            </div>
        </div>


        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-2 f-w-400 text-muted">{{ translate('Total Reservations') }}</h6>
                    <h4 class="mb-3">
                        <span class="badge bg-light-primary ">
                            {{ App\Models\Reservation::whereNot('status', 0)->count() }}
                            {{ translate('Reservations') }}
                        </span>
                    </h4>
                </div>
            </div>
        </div>


        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-2 f-w-400 text-muted">{{ translate('Total Reviews') }}</h6>
                    <h4 class="mb-3">
                        <span class="badge bg-light-primary ">
                            {{ App\Models\Review::count() }}
                            {{ translate('Reviews') }}
                        </span>
                    </h4>
                </div>
            </div>
        </div>
    </div>
@endsection
