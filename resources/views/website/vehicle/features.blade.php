<div class="row justify-content-center">
    <div class="col-sm d-flex align-self-stretch ftco-animate">
        <div class="media block-6 services">
            <div class="media-body py-md-4">
                <div class="d-flex mb-3 align-items-center">
                    <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-pistons"></span></div>
                    <div class="text">
                        <h3 class="heading mb-0 pl-3">
                            {{ translate('Transmission') }}
                            <span class="text-uppercase">{{ $vehicle->transmission ?? 'N/A' }}</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm d-flex align-self-stretch ftco-animate">
        <div class="media block-6 services">
            <div class="media-body py-md-4">
                <div class="d-flex mb-3 align-items-center">
                    <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-car-seat"></span></div>
                    <div class="text">
                        <h3 class="heading mb-0 pl-3">
                            {{ translate('Seating Capacity') }}
                            <span>{{ $vehicle->seating_capacity }} {{ translate('Seat') }}</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm d-flex align-self-stretch ftco-animate">
        <div class="media block-6 services">
            <div class="media-body py-md-4">
                <div class="d-flex mb-3 align-items-center">
                    <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-diesel"></span></div>
                    <div class="text">
                        <h3 class="heading mb-0 pl-3">
                            {{ translate('Fuel') }}
                            <span class="text-uppercase">{{ $vehicle->fuel ?? 'N/A' }}</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
