<section class="ftco-section ftco-no-pt bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12 heading-section text-center ftco-animate mb-5">
                <span class="subheading">{{ translate('What we offer') }}</span>
                <h2 class="mb-2">{{ translate('Featured Vehicles') }}</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="carousel-car owl-carousel">
                    @foreach ($vehicles as $key => $vehicle)
                        <div class="item">
                            <div class="car-wrap rounded ftco-animate">
                                <div class="img rounded d-flex align-items-end">
                                    <img src="{{ get_image($vehicle->thumbnail) }}" alt="vehicle-thumbnail">
                                </div>
                                <div class="text">
                                    <h2 class="mb-0">
                                        <a href="{{ route('vehicle.show', $vehicle->code) }}">
                                            {{ "{$vehicle->model->brand->title} {$vehicle->model->title} {$vehicle->year}" }}
                                        </a>
                                    </h2>

                                    <div class="d-flex mb-3">
                                        <span class="cat">{{ translate('Price Range') }}</span>
                                        <p class="price ml-auto">
                                            {{ currency($vehicle->rents->min('rent')) }} -
                                            {{ currency($vehicle->rents->max('rent')) }}
                                        </p>
                                    </div>

                                    <p class="d-flex mb-0 d-block">
                                        <a href="{{ route('vehicle.reservations', ['vehicle' => $vehicle->code]) }}" class="btn btn-primary py-2 mr-1">{{ translate('Book now') }}</a>
                                        <a href="{{ route('vehicle.show', $vehicle->code) }}" class="btn btn-secondary py-2 ml-1">{{ translate('Details') }}</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
