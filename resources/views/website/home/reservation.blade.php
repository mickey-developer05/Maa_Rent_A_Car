<section class="ftco-section ftco-no-pt bg-light">
    <div class="container">
        <div class="row no-gutters">

            <div class="col-md-12">
                <div class="row no-gutters mt-5">
                    <div class="col-md-4 d-flex">
                        <form action="{{ route('make.reservation') }}" method="post" class="request-form ftco-animate bg-primary w-100">@csrf
                            {{-- <h2 class="mb-3">{{ translate('Plan your trip') }}</h2> --}}
                            <div class="form-group">
                                <label for="pick-up-location" class="label">* {{ translate('Pick-up location') }}</label>
                                <select class="form-control select2" id="pick_up_location" name="pickup_location" required>
                                    <option value="">{{ translate('Select pickup location') }}</option>

                                    @foreach (cities() as $city)
                                        <option value="{{ $city }}">{{ $city }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="drop-off-location" class="label">* {{ translate('Drop-off location') }}</label>
                                <select class="form-control select2" id="drop_off_location" name="drop_location" required>
                                    <option value="">{{ translate('Select drop-off location') }}</option>

                                    @foreach (cities() as $city)
                                        <option value="{{ $city }}">{{ $city }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="d-flex">
                                <div class="form-group">
                                    <label for="pick-up-time" class="label">* {{ translate('Pick-up date') }}</label>
                                    <input type="datetime-local" class="form-control" name="pickup_time" placeholder="Date" required>
                                </div>
                            </div>
                            <div class="d-flex">
                                <div class="form-group">
                                    <label for="pick-up-time" class="label">* {{ translate('Contact Number') }}</label>
                                    <input type="tel" class="form-control" name="customer_phone" placeholder="01XXXXXXXXX" required>
                                </div>
                            </div>
                            <div class="form-group mb-0">
                                <input type="submit" value="{{ translate('Quick Reserve') }}" class="btn btn-secondary py-3 px-4">
                            </div>
                        </form>
                    </div>


                    <div class="col-md-8 d-flex align-items-center">
                        <div class="services-wrap w-100">
                            <h3 class="heading-section mb-4">{{ translate('Better Way to Rent Your Perfect Cars') }}</h3>
                            <div class="row d-flex mb-4">
                                <div class="col-md-4 d-flex align-self-stretch ftco-animate">
                                    <div class="services w-100 text-center">
                                        <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-route"></span></div>
                                        <div class="text w-100">
                                            <h3 class="heading mb-2">{{ translate('Choose Your Pickup Location') }}</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 d-flex align-self-stretch ftco-animate">
                                    <div class="services w-100 text-center">
                                        <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-handshake"></span></div>
                                        <div class="text w-100">
                                            <h3 class="heading mb-2">{{ translate('Select the Best Deal') }}</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 d-flex align-self-stretch ftco-animate">
                                    <div class="services w-100 text-center">
                                        <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-rent"></span></div>
                                        <div class="text w-100">
                                            <h3 class="heading mb-2">{{ translate('Reserve Your Rental Car') }}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p><a href="{{ route('vehicle.reservations') }}" class="btn btn-primary py-3 px-4">{{ translate('Reserve Your Perfect Car') }}</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
