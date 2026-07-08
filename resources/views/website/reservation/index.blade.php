@extends(WEBSITE)
@push('title', translate('Vehicle Reservation'))

@php
    $selected_vehicle = \App\Models\Vehicle::where('code', request()->query('vehicle'))->first();
@endphp

<style>
    button {
        height: 52px
    }
</style>
@section('content')
    <section class="breadcrumb-container">
        <img src="{{ asset('website/images/bg_1.jpg') }}" alt="" width="100%">

        <div class="ftco-animate pb-3">
            <p class="breadcrumbs">
                <span class="mr-2"><a href="{{ route('home') }}">{{ translate('Home') }} <i class="ion-ios-arrow-forward"></i></a></span>
                <span>{{ translate('Vehicle Reservation') }}</span>
            </p>

            <h1 class="bread">{{ translate('Vehicle Reservation') }}</h1>
        </div>
    </section>



    <section class="ftco-section bg-light">
        <form action="{{ route('make.reservation') }}" method="post">@csrf
            <div class="container-lg">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">

                            <div class="card-header">
                                <h5 class="fw-semibold text-center">{{ translate('Trip Details') }}</h5>
                            </div>

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="pickup_location" class="form-label">* {{ translate('Pick-Up Location') }}</label>
                                            <select class="form-control select2" id="pickup_location" name="pickup_location" required>
                                                <option value="">{{ translate('Select a city') }}</option>

                                                @foreach (cities() as $city)
                                                    <option value="{{ $city }}">{{ $city }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="pickup_time" class="form-label">* {{ translate('Pick-Up Time') }}</label>
                                            <input type="datetime-local" id="pickup_time" class="form-control" name="pickup_time" required />
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="drop_location" class="form-label">* {{ translate('Drop Off Location') }}</label>
                                            <select class="form-control select2" id="drop_location" name="drop_location" required>
                                                <option value="">{{ translate('Select a city') }}</option>

                                                @foreach (cities() as $city)
                                                    <option value="{{ $city }}">{{ $city }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="drop_time" class="form-label">{{ translate('Drop Off Time') }}</label>
                                            <input type="datetime-local" id="drop_time" class="form-control" name="drop_time" />
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="vehicle_id" class="form-label">{{ translate('Available Cars') }}</label>

                                            <select class="form-control select2" name="vehicle_id" id="vehicle_id">
                                                <option value="">{{ translate('Select a car from list') }}</option>

                                                @foreach ($vehicles as $vehicle)
                                                    <option value="{{ $vehicle->id }}" @if (isset($selected_vehicle) && $selected_vehicle->code == $vehicle->code) selected @endif>
                                                        {{ $vehicle->model?->brand?->title }}
                                                        {{ $vehicle->model?->title }}
                                                        {{ $vehicle->year }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>


                                    {{-- <div class="col-md-5">
                                            <div class="mb-3">
                                                <label for="rent_id" class="form-label">{{ translate('Car Rent') }}</label>

                                                <select class="form-control" name="rent_id" id="rent_id">
                                                    @if (isset($selected_vehicle))
                                                        <option value="">{{ translate('Select car rent') }}</option>
                                                        @foreach ($selected_vehicle->rents as $rent)
                                                            <option value="{{ $rent->id }}">{{ "{$rent->period} - " }}{{ currency($rent->rent) }}</option>
                                                        @endforeach
                                                    @else
                                                        <option value="">{{ translate('Select a car first') }}</option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div> --}}

                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">

                            <div class="card-header">
                                <h5 class="fw-semibold text-center">{{ translate('Customer Details') }}</h5>
                            </div>

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="customer_name" class="form-label">{{ translate('Customer Name') }}</label>
                                            <input type="text" id="customer_name" class="form-control" name="customer_name" placeholder="Enter full name" />
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="customer_phone" class="form-label">* {{ translate('Customer Phone') }}</label>
                                            <input type="text" id="customer_phone" class="form-control" name="customer_phone" required placeholder="e.g. 017XXXXXXXX" />
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="customer_email" class="form-label">{{ translate('Customer Email') }}</label>
                                            <input type="text" id="customer_email" class="form-control" name="customer_email" placeholder="e.g. name@example.com" />
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="customer_address" class="form-label">{{ translate('Customer Address') }}</label>
                                            <input type="text" id="customer_address" class="form-control" name="customer_address" placeholder="Enter full address" />
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="purpose" class="form-label">{{ translate('Purpose') }}</label>
                                            <input type="text" id="purpose" class="form-control" name="purpose" placeholder="e.g. Business, Personal, Delivery" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 offset-md-3">
                        <button type="submit" class="btn btn-primary mb-3 w-100 mt-4">{{ translate('Confirm Reservation') }}</button>
                    </div>
                </div>
            </div>
        </form>
    </section>


    <section class="ftco-section bg-light pt-0">
        <div class="container-lg">
            <div class="row">

                <h3 class="head mt-4 mb-3 text-center fs-4 fw-semibold">{{ translate('Our Payment Options') }}</h3>

                @foreach (App\Models\PaymentOption::get() as $payment_option)
                    <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="gateway shadow-sm">
                            <div class="banner">
                                <img src="{{ get_image($payment_option->banner) }}" alt="{{ $payment_option->title }}">
                            </div>
                            <h4 class="fs-6 text-dark fw-medium text-center mt-3">{{ $payment_option->info }}</h4>
                            <h4 class="fs-6 text-dark fw-medium text-center">{{ $payment_option->optional_info }}</h4>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            $('select[name="vehicle_id"]').on('change', function() {
                let vehicle = $(this).val();

                if (vehicle) {
                    $.ajax({
                        type: "post",
                        url: "{{ route('get.vehicles.rents') }}",
                        data: {
                            vehicle_id: vehicle
                        },
                        success: function(response) {
                            if (response) {
                                $('select[name="rent_id"]').html(response);
                            }
                        }
                    });
                }
            });
        });
    </script>
@endpush
