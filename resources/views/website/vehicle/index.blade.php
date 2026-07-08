@extends(WEBSITE)
@push('title', translate('Browse Vehicles'))

@section('content')
    <section class="breadcrumb-container">
        <img src="{{ asset('website/images/bg_1.jpg') }}" alt="" width="100%">

        <div class="ftco-animate pb-3">
            <p class="breadcrumbs">
                <span class="mr-2"><a href="{{ route('home') }}">{{ translate('Home') }} <i class="ion-ios-arrow-forward"></i></a></span>
                <span>{{ translate('Cars') }}</span>
            </p>

            <h1 class="bread">{{ translate('Choose Your Vehicle') }}</h1>
        </div>
    </section>

    <section class="ftco-section bg-light">
        <div class="container-lg">
            <div class="row">
                <div class="col-md-3">
                    @include('website::vehicle.filter')
                </div>
                <div class="col-md-9">
                    @if (count($vehicles) > 0)
                        <div class="row">
                            @foreach ($vehicles as $vehicle)
                                <div class="col-sm-6 col-md-6 col-lg-4">
                                    <div class="car-wrap rounded ftco-animate fadeInUp ftco-animated">
                                        <div class="img rounded d-flex align-items-end">
                                            <img src="{{ get_image($vehicle->thumbnail) }}" alt="vehicle-thumbnail">
                                        </div>

                                        <div class="text">
                                            <h2 class="mb-0">
                                                <a href="{{ route('vehicle.show', $vehicle->code) }}" class="ellipsis-2">
                                                    {{ "{$vehicle->model->title} {$vehicle->year}" }}
                                                </a>
                                            </h2>


                                            <div class="vehicle-rents mb-3">
                                                @foreach ($vehicle->rents as $rent)
                                                    <div class="d-flex">
                                                        <span class="cat">{{ $rent->period }}</span>
                                                        <p class="price ml-auto">{{ currency($rent->rent) }}</p>
                                                    </div>
                                                @endforeach
                                            </div>

                                            <p class="d-flex mb-0 d-block">
                                                <a href="{{ route('vehicle.reservations', ['vehicle' => $vehicle->code]) }}" class="btn btn-primary py-2 mr-1">{{ translate('Book now') }}</a>
                                                <a href="{{ route('vehicle.show', $vehicle->code) }}" class="btn btn-secondary py-2 ml-1">{{ translate('Details') }}</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            {{ $vehicles->links('pagination::default') }}
                        </div>
                    @else
                        @include('website::empty')
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
