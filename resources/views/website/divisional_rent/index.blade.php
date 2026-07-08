@extends(WEBSITE)
@push('title', $division->menu_title)

@section('content')
    <section class="breadcrumb-container">
        <img src="{{ asset('website/images/bg_1.jpg') }}" alt="" width="100%">

        <div class="ftco-animate pb-3">
            <p class="breadcrumbs">
                <span class="mr-2"><a href="{{ route('home') }}">{{ translate('Home') }} <i class="ion-ios-arrow-forward"></i></a></span>
                <span>{{ translate('Divisional Rents') }} <i class="ion-ios-arrow-forward"></i></span>
            </p>

            <h1 class="bread">{{ $division->menu_title }}</h1>
        </div>
    </section>


    <div class="container-md my-5">
        <h5 class="text-center mb-4 border py-3 fw-semibold"># {{ $division->section_title }}</h5>

        <p class="d-flex justify-content-between">
            <span class="text-primary fw-semibold">{{ translate('Reference') }}: {{ $division->reference }}</span>
            <span class="text-primary fw-semibold">{{ translate('Date') }}: {{ $division->date }}</span>
        </p>

        @php
            $vehicles = App\Models\Vehicle::with('model.brand')
                ->whereHas('divisionalRents', function ($query) use ($division) {
                    $query->where('division_id', $division->id);
                })
                ->get();
        @endphp

        @if ($vehicles->count())
            <div class="table-responsive">
                <table class="table table-bordered text-center min-w-1000">
                    <thead>
                        <tr>
                            <th rowspan="2" class="border-bottom-0">{{ translate('Sl No') }}</th>
                            <th rowspan="2" class="min-w-300 border-bottom-0">{{ translate('District Name') }}</th>

                            @foreach ($vehicles as $vehicle)
                                <th class="border-bottom-0 min-w-300" colspan="2">{{ "{$vehicle->model?->brand?->title} {$vehicle->model?->title} {$vehicle->year}" }}</th>
                            @endforeach
                        </tr>

                        <tr>
                            @foreach ($vehicles as $vehicle)
                                <th class="border-bottom-0">{{ translate('Drop') }}</th>
                                <th class="border-bottom-0">{{ translate('Round') }}</th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $cities = App\Models\City::whereHas('divisionRents', function ($query) use ($division) {
                                $query->where('division_id', $division->id);
                            })->get();
                        @endphp

                        @foreach ($cities as $key => $city)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $city->title }}</td>

                                @foreach ($vehicles as $vehicle)
                                    @php
                                        $rent = $city->divisionRents->firstWhere('vehicle_id', $vehicle->id);
                                    @endphp
                                    <td>{{ $rent->drop_price ?? '-' }}</td>
                                    <td>{{ $rent->round_price ?? '-' }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <h6 class="text-center">{{ translate('Rents are not added yet.') }}</h6>
        @endif


        <div class="alert alert-warning my-4 border-4 border-top-0 border-bottom-0 border-end-0 rounded-0 border-warning" role="alert">
            <h5 class="alert-heading fw-medium mb-4">{{ translate('Terms & Conditions') }}</h5>
            {!! $division->terms_conditions !!}
        </div>

        @if ($division->regarding_name && $division->regarding_description)
            <div class="alert alert-secondary border-0 p-3" role="alert">
                <p class="alert-heading mb-3">{{ translate('Best Regards') }}</p>
                <p class="mb-0 fs-16 fw-semibold">{{ $division->regarding_name }}</p>
                <p>{{ $division->regarding_email }}</p>
                <p class="mb-0">{{ $division->regarding_description }}</p>
            </div>
        @endif

    </div>
@endsection
