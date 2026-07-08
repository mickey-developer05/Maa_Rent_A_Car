@extends(ADMIN)
@push('title', translate('New Reservations'))

@section('content')
    <div class="page-header p-0 m-0 min-h-0">
        <div class="page-block">
            <div class="page-header-title">
                <h5 class="d-flex justify-content-between align-items-center mb-3">
                    <span>{{ translate('New Reservations') }}</span>

                    <div>
                        <a href="{{ route('admin.reservations') }}" class="btn btn-primary">{{ translate('Go Back') }}</a>
                        <button type="submit" form="reservation-form" class="btn btn-success">{{ translate('Save Reservation') }}</button>
                    </div>
                </h5>
            </div>
        </div>
    </div>


    <form action="{{ route('admin.reservations.store') }}" method="post" id="reservation-form">
        @csrf

        <div class="row g-4 mt-0">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header d-flex align-items-center">
                        <h6 class="mb-0">{{ translate('Booking Information') }}</h6>
                    </div>

                    <div class="card-body">
                        <div class="mb-1">
                            <div class="row mt-0 g-3">
                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label for="booking_date" class="form-label required">{{ translate('Booking Date & Time') }}</label>
                                        <input type="datetime-local" id="booking_date" name="booking_date" value="{{ now()->format('Y-m-d H:i') }}" class="form-control" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label for="status" class="form-label required">{{ translate('Booking Status') }}</label>
                                        <select id="status" name="status" class="form-control chosen-select" required>
                                            <option value="pending">{{ translate('Pending') }}</option>
                                            <option value="confirmed">{{ translate('Confirmed') }}</option>
                                            <option value="ongoing">{{ translate('Ongoing') }}</option>
                                            <option value="completed">{{ translate('Completed') }}</option>
                                            <option value="cancelled">{{ translate('Cancelled') }}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label for="vehicle_id" class="form-label required">{{ translate('Assigned Vehicle') }}</label>
                                        <select id="vehicle_id" name="vehicle_id" class="form-control chosen-select" required>
                                            <option value="">{{ translate('Select vehicle') }}</option>
                                            @foreach ($vehicles as $vehicle)
                                                <option value="{{ $vehicle->id }}">
                                                    {{ $vehicle->model?->brand?->title }}
                                                    {{ $vehicle->model?->title }}
                                                    {{ $vehicle->year }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label for="driver_id" class="form-label required">{{ translate('Assigned Driver') }}</label>
                                        <select id="driver_id" name="driver_id" class="form-control chosen-select" required>
                                            <option value="">{{ translate('Select driver') }}</option>
                                            @foreach ($drivers as $driver)
                                                <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-1">
                            <h6 class="border-bottom pb-2 mb-3">{{ translate('Customer Information') }}</h6>
                            <div class="row g-3 mt-0">
                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label for="customer_name" class="form-label required">{{ translate('Customer Name') }}</label>
                                        <input type="text" id="customer_name" name="customer_name" class="form-control" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label for="customer_phone" class="form-label required">{{ translate('Phone') }}</label>
                                        <input type="text" id="customer_phone" name="customer_phone" class="form-control" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label for="customer_email" class="form-label">{{ translate('Email') }}</label>
                                        <input type="email" id="customer_email" name="customer_email" class="form-control">
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="form-group mb-0">
                                        <label for="customer_address" class="form-label">{{ translate('Address') }}</label>
                                        <input type="text" id="customer_address" name="customer_address" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-1">
                            <h6 class="border-bottom pb-2 mb-3">{{ translate('Payment Information') }}</h6>
                            <div class="row g-3 mt-0">
                                <div class="col-md-4">
                                    <div class="form-group mb-0">
                                        <label for="trip_rent" class="form-label required">{{ translate('Trip Rent') }}</label>
                                        <input type="number" id="trip_rent" name="trip_rent" class="form-control" required>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group mb-0">
                                        <label for="payment_status" class="form-label required">{{ translate('Payment Status') }}</label>
                                        <select id="payment_status" name="payment_status" class="form-control chosen-select" required>
                                            <option value="unpaid">{{ translate('Unpaid') }}</option>
                                            <option value="partial">{{ translate('Partial') }}</option>
                                            <option value="paid">{{ translate('Paid') }}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group mb-0">
                                        <label for="payment_method" class="form-label required">{{ translate('Payment Method') }}</label>
                                        <select id="payment_method" name="payment_method" class="form-control chosen-select" required>
                                            <option value="">{{ translate('Choose a payment method') }}</option>
                                            <option value="cash">{{ translate('Cash') }}</option>
                                            <option value="card">{{ translate('Card') }}</option>
                                            <option value="bkash">{{ translate('Bkash') }}</option>
                                            <option value="nagad">{{ translate('Nagad') }}</option>
                                            <option value="rocket">{{ translate('Rocket') }}</option>
                                            <option value="others">{{ translate('Others') }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-1">
                            <h6 class="border-bottom pb-2 mb-3">{{ translate('Agent Commission') }}</h6>
                            <div class="form-check mb-3">
                                <input class="form-check-input toggle-section" type="checkbox" id="apply_commission" value="1" data-target="#commissionFields">
                                <label class="form-check-label" for="apply_commission">{{ translate('Apply Commission') }}</label>
                            </div>
                            <div id="commissionFields" class="d-none">
                                <div class="row g-3 mt-0">
                                    <div class="col-md-4">
                                        <label for="agent_name" class="form-label required">{{ translate('Agent Name') }}</label>
                                        <input type="text" id="agent_name" name="agent_name" class="form-control" placeholder="{{ translate('Agent Name') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="agent_phone" class="form-label required">{{ translate('Agent Phone') }}</label>
                                        <input type="tel" id="agent_phone" name="agent_phone" class="form-control" placeholder="{{ translate('Phone Number') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="agent_commission" class="form-label required">{{ translate('Agent Commission') }}</label>
                                        <input type="number" id="agent_commission" name="agent_commission" class="form-control" placeholder="{{ translate('Amount') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h6 class="border-bottom pb-2 mb-3">{{ translate('External Vendor') }}</h6>
                            <div class="form-check mb-3">
                                <input class="form-check-input toggle-section" type="checkbox" id="use_vendor" value="1" data-target="#borrowFields">
                                <label class="form-check-label" for="use_vendor">{{ translate('Use External Vendor') }}</label>
                            </div>
                            <div id="borrowFields" class="d-none">
                                <div class="row g-3 mt-0">
                                    <div class="col-md-6">
                                        <div class="form-group mb-0">
                                            <label for="vendor_name" class="form-label required">{{ translate('Vendor Name') }}</label>
                                            <input type="text" id="vendor_name" name="vendor_name" class="form-control" placeholder="{{ translate('Vendor Name') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-0">
                                            <label for="vehicle_info" class="form-label required">{{ translate('Vehicle Info') }}</label>
                                            <input type="text" id="vehicle_info" name="vendor_vehicle_info" class="form-control" placeholder="{{ translate('Vehicle Info') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-0">
                                            <label for="number_plate" class="form-label required">{{ translate('Number Plate') }}</label>
                                            <input type="text" id="number_plate" name="vendor_number_plate" class="form-control" placeholder="{{ translate('Plate Number') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-0">
                                            <label for="driver_number" class="form-label required">{{ translate('Driver Number') }}</label>
                                            <input type="text" id="driver_number" name="vendor_driver_number" class="form-control" placeholder="{{ translate('Driver Contact') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-0">
                                            <label for="vendor_cost" class="form-label required">{{ translate('Vendor Cost') }}</label>
                                            <input type="number" id="vendor_cost" name="vendor_cost" class="form-control" placeholder="{{ translate('Vendor Cost') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h6 class="mb-0">{{ translate('Trip Details') }}</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="pickup_location" class="form-label required">{{ translate('Pickup Location') }}</label>
                            <select name="pickup_location" id="pickup_location" class="chosen-select">
                                <option value="">{{ translate('Select a city') }}</option>

                                @foreach (cities() as $city)
                                    <option value="{{ $city }}">{{ $city }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="pickup_time" class="form-label required">{{ translate('Pickup Time') }}</label>
                            <input type="datetime-local" id="pickup_time" name="pickup_time" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="drop_location" class="form-label required">{{ translate('Drop Location') }}</label>
                            <select name="drop_location" id="drop_location" class="chosen-select">
                                <option value="">{{ translate('Select a city') }}</option>

                                @foreach (cities() as $city)
                                    <option value="{{ $city }}">{{ $city }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="drop_time" class="form-label">{{ translate('Drop Time') }}</label>
                            <input type="datetime-local" id="drop_time" name="drop_time" class="form-control">
                        </div>
                        <div>
                            <label for="trip_notes" class="form-label">{{ translate('Notes') }}</label>
                            <textarea id="trip_notes" name="trip_notes" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            $('.toggle-section').on('change', function() {
                const target = $(this).data('target');
                const $target = $(target);

                if (this.checked) {
                    $target.hide().removeClass('d-none').slideDown(400);
                } else {
                    $target.slideUp(400, function() {
                        $(this).addClass('d-none');
                    });
                }
            });


            $(document).on('change', '#pickup_location', function() {
                fetchDestinationRent();
            });

            $(document).on('change', '#drop_location', function() {
                fetchDestinationRent();
            });

            function fetchDestinationRent() {
                const pickupLocation = $('#pickup_location').val();
                const dropLocation = $('#drop_location').val();

                if (!pickupLocation || !dropLocation) return;

                $.ajax({
                    url: "{{ route('admin.reservations.fetch.rent') }}",
                    method: 'POST',
                    data: {
                        pickup_location: pickupLocation,
                        drop_location: dropLocation,
                    },
                    success: function(response) {
                        if (response.status) {
                            $('#trip_rent').val(response.rent);
                            success(`Rent found from ${pickupLocation} to ${dropLocation}.`);
                        } else {
                            warning(`Rent not found from ${pickupLocation} to ${dropLocation}.`);
                        }
                    },
                    error: function() {
                        alert('Failed to fetch rent. Please try again.');
                    }
                });
            }
        });
    </script>
@endpush
