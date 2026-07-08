@extends(ADMIN)
@push('title', translate('Preview Reservation'))

@section('content')
    <div class="page-header p-0">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="d-flex justify-content-between align-items-center">
                            <span>{{ translate('Preview Reservation') }}</span>
                            <a href="{{ route('admin.reservations') }}" class="btn btn-primary">{{ translate('Back') }}</a>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="row g-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.reservations.update', $reservation->id) }}" method="post" enctype="multipart/form-data">@csrf

                        <div class="row mb-3">

                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="user" class="form-label">{{ translate('Customer') }}</label>
                                    <input type="text" class="form-control" value="{{ $reservation->user->name }} - {{ $reservation->user->phone }}" id="user">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="pick_up_location" class="form-label">{{ translate('PickUp Location') }}</label>
                                    <input type="text" class="form-control" name="pick_up_location" value="{{ $reservation->pick_up_location }}" id="pick_up_location" required>
                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="drop_off_location" class="form-label">{{ translate('DropOff Location') }}</label>
                                    <input type="text" class="form-control" name="drop_off_location" value="{{ $reservation->drop_off_location }}" id="drop_off_location" required>
                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="pick_up_time" class="form-label">{{ translate('PickUp Time') }}</label>
                                    <input type="datetime-local" class="form-control" name="pick_up_time" value="{{ $reservation->pick_up_time }}" id="pick_up_time" required>
                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="vehicle_id" class="form-label">{{ translate('Available Cars') }}</label>

                                    <select class="form-control" name="vehicle_id" id="vehicle_id">
                                        <option value="">{{ translate('Select a car from list') }}</option>

                                        @foreach ($vehicles as $vehicle)
                                            <option value="{{ $vehicle->id }}" @selected($reservation->vehicle_id ? $vehicle->id == $reservation->vehicle_id : 0)>
                                                {{ $vehicle->model->brand->title }}
                                                {{ $vehicle->model->title }}
                                                {{ $vehicle->year }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="rent_id" class="form-label">{{ translate('Car Rent') }}</label>

                                    <select class="form-control" name="rent_id" id="rent_id">
                                        <option value="">{{ translate('Select car rent') }}</option>

                                        @foreach ($reservation->vehicle?->rents ?? [] as $rent)
                                            <option value="{{ $rent->id }}" @selected($rent->id == $reservation->rent_id)>
                                                {{ $rent->period }} - {{ currency($rent->rent) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            @if ($reservation->needs_borrowing)
                                <div class="col-md-4">
                                    <div class="form-group mb-3">
                                        <label for="borrowed_from" class="form-label">{{ translate('Borrow Car From') }}</label>
                                        <input type="text" class="form-control" name="borrowed_from" value="{{ $reservation->borrowed_from }}" id="borrowed_from">
                                    </div>
                                </div>


                                <div class="col-md-4">
                                    <div class="form-group mb-3">
                                        <label for="borrowed_car_license_plate" class="form-label">{{ translate('License Plate') }}</label>
                                        <input type="text" class="form-control" name="borrowed_car_license_plate" value="{{ $reservation->borrowed_car_license_plate }}" id="borrowed_car_license_plate">
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="float-end">
                            @if (!$reservation->status)
                                <button type="button" class="btn btn-success" onclick="confirmModal('{{ route('admin.reservations.confirm', $reservation->id) }}')">
                                    {{ translate('Confirm Reservation') }}
                                </button>
                            @endif
                            <button type="submit" class="btn btn-primary">{{ translate('Update Reservation') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="col-12 mt-4">
            <div class="card">

                <div class="card-header">
                    <h1 class="fs-5">{{ translate('Customer Documents') }}</h1>
                </div>

                <div class="card-body">
                    <div class="row">

                        @php $nid = $reservation->user->nid; @endphp
                        <div class="col-md-4 mb-3">
                            <div class="from-group">
                                <label for="thumbnail" class="form-label">{{ translate('National Id Front') }}</label>
                                <div class="vehicle-img-upload image-upload-area">
                                    <img src="{{ get_image(isset($nid['front']) ? $nid['front'] : null) }}" id="preview-nid-front" alt="national-front">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="from-group">
                                <label for="banner" class="form-label">{{ translate('National Id Back') }}</label>
                                <div class="vehicle-img-upload image-upload-area">
                                    <img src="{{ get_image(isset($nid['back']) ? $nid['back'] : null) }}" id="preview-nid-back" alt="national-back">
                                </div>
                            </div>
                        </div>


                        @php $passport = $reservation->user->passport; @endphp
                        <div class="col-md-4 mb-3">
                            <div class="from-group">
                                <label for="thumbnail" class="form-label">{{ translate('National Id Front') }}</label>
                                <div class="vehicle-img-upload image-upload-area">
                                    <img src="{{ get_image(isset($passport['front']) ? $passport['front'] : null) }}" id="preview-passport-front" alt="national-front">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="from-group">
                                <label for="banner" class="form-label">{{ translate('National Id Back') }}</label>
                                <div class="vehicle-img-upload image-upload-area">
                                    <img src="{{ get_image(isset($passport['back']) ? $passport['back'] : null) }}" id="preview-passport-back" alt="national-back">
                                </div>
                            </div>
                        </div>


                        @php $license = $reservation->user->license; @endphp
                        <div class="col-md-4 mb-3">
                            <div class="from-group">
                                <label for="thumbnail" class="form-label">{{ translate('National Id Front') }}</label>
                                <div class="vehicle-img-upload image-upload-area">
                                    <img src="{{ get_image(isset($license['front']) ? $license['front'] : null) }}" id="preview-license-front" alt="national-front">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="from-group">
                                <label for="banner" class="form-label">{{ translate('National Id Back') }}</label>
                                <div class="vehicle-img-upload image-upload-area">
                                    <img src="{{ get_image(isset($license['back']) ? $license['back'] : null) }}" id="preview-license-back" alt="national-back">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
