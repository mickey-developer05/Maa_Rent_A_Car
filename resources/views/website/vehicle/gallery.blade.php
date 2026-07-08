@if (isset($vehicle->gallery) && count($vehicle->gallery) > 0)
    <div class="row">
        <div class="col-md-12">
            <h4 class="mt-5 mb-3">{{ translate('Vehicle Gallery') }}</h4>

            <div class="carousel-car owl-carousel">
                @foreach ($vehicle->gallery as $image)
                    <div class="item">
                        <div class="car-wrap rounded ftco-animate">
                            <div class="img rounded d-flex align-items-end">
                                <img src="{{ get_image($image) }}" alt="vehicle-thumbnail">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
