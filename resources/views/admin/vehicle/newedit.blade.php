@extends(ADMIN)
@push('title', translate('Edit Vehicle'))

@section('content')
    <div class="page-header-title mb-3">
        <h5 class="d-flex justify-content-between align-items-center">
            <span>{{ translate('Edit Vehicle') }}</span>
        </h5>
    </div>



    <div class="row g-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.vehicles.update', $vehicle->code) }}" method="post" enctype="multipart/form-data">@csrf

                        <div class="row mb-3">
                            <div class="col-md-4 col-lg-5 col-xl-4">
                                <label for="thumbnail" class="form-label mt-2">{{ translate('Vehicle Photo') }}</label>
                                <div class="vehicle-img-upload image-upload-area">
                                    <img src="{{ get_image($vehicle->thumbnail) }}" id="preview-vehicle-thumbnail" alt="vehicle-thumbnail">
                                </div>
                                <input type="file" id="thumbnail" name="thumbnail" accept="image/*" hidden onchange="loadImage(this, '#preview-vehicle-thumbnail')">
                            </div>


                            <div class="col-md-8 col-lg-7 col-xl-8">
                                <div class="row">
                                    <div class="col-sm-6 col-md-4 col-lg-6 col-xxl-6">
                                        <div class="mb-3">
                                            <label for="model" class="form-label">{{ translate('Model') }}</label>

                                            <select class="form-control" name="model_id" id="model" required>
                                                <option value="">{{ translate('Select a model') }}</option>
                                                @foreach ($models as $model)
                                                    <option value="{{ $model->id }}" @selected($model->id == $vehicle->model_id)>
                                                        {{ "{$model->brand->title} {$model->title}" }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-sm-6 col-md-4 col-lg-3 col-xxl-3">
                                        <div class="mb-3">
                                            <label for="year" class="form-label">{{ translate('Model Year') }}</label>
                                            <input type="number" class="form-control" name="year" value="{{ $vehicle->year }}" min="1600" max="{{ date('Y', strtotime('now')) }}" id="year" required>
                                        </div>
                                    </div>


                                    <div class="col-sm-6 col-md-4 col-lg-3 col-xxl-3">
                                        <div class="mb-3">
                                            <label for="seating_capacity" class="form-label">{{ translate('Seat capacity') }}</label>
                                            <input type="number" class="form-control" name="seating_capacity" value="{{ $vehicle->seating_capacity }}" id="seating_capacity" required>
                                        </div>
                                    </div>


                                    <div class="col-sm-6 col-md-4 col-lg-6 col-xxl-6">
                                        <div class="mb-3">
                                            <label for="license" class="form-label">{{ translate('License') }}</label>
                                            <input type="text" class="form-control" name="license" value="{{ $vehicle->license_plate }}" id="license" required>
                                        </div>
                                    </div>


                                    <div class="col-sm-6 col-md-4 col-lg-6 col-xxl-6">
                                        <div class="mb-3">
                                            <label for="chassis_number" class="form-label">{{ translate('Chassis Number') }}</label>
                                            <input type="text" class="form-control" name="chassis_number" value="{{ $vehicle->chassis_number }}" id="chassis_number" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <div class="row mb-4">
                            <div class="col-lg-7">
                                <div class="row">
                                    <div class="col-sm-5 col-md-4 col-lg-5">
                                        <div class="">
                                            <label for="transmission" class="form-label">{{ translate('Transmission') }}</label>

                                            <div>
                                                <div class="btn-group" role="group">
                                                    <input type="radio" class="btn-check" name="transmission" @checked($vehicle->features['transmission'] == 'auto') value="auto" id="auto" autocomplete="off">
                                                    <label class="btn btn-outline-secondary mb-0 px-3" for="auto">{{ translate('Auto') }}</label>

                                                    <input type="radio" class="btn-check" name="transmission" @checked($vehicle->features['transmission'] == 'manual') value="manual" id="manual" autocomplete="off">
                                                    <label class="btn btn-outline-secondary mb-0 px-3" for="manual">{{ translate('Manual') }}</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-sm-7 col-md-8 col-lg-7">
                                        <div class="">
                                            <label for="Fuel" class="form-label">{{ translate('Fuel Intake') }}</label>

                                            <div>
                                                <div class="btn-group" role="group">
                                                    <input type="radio" class="btn-check" name="fuel" @checked($vehicle->features['fuel'] == 'petrol') value="petrol" id="petrol" autocomplete="off">
                                                    <label class="btn btn-outline-secondary mb-0 px-3" for="petrol">{{ translate('Petrol') }}</label>

                                                    <input type="radio" class="btn-check" name="fuel" @checked($vehicle->features['fuel'] == 'diesel') value="diesel" id="diesel" autocomplete="off">
                                                    <label class="btn btn-outline-secondary mb-0 px-3" for="diesel">{{ translate('Diesel') }}</label>

                                                    <input type="radio" class="btn-check" name="fuel" @checked($vehicle->features['fuel'] == 'octane') value="octane" id="octane" autocomplete="off">
                                                    <label class="btn btn-outline-secondary mb-0 px-3" for="octane">{{ translate('Octane') }}</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-lg-5">
                                <div class="row mt-2">
                                    <div class="col-sm-6 col-md-3 col-lg-6 py-0 py-sm-auto">
                                        <div class="">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="features[]" @if (isset($vehicle->features['air_condition'])) checked @endif value="air_condition" id="air_condition" />
                                                <label class="form-check-label" for="air_condition">{{ translate('Air Condition') }}</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-md-3 col-lg-6 py-0 py-sm-auto">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="features[]" @if (isset($vehicle->features['gps'])) checked @endif value="gps" id="gps" />
                                            <label class="form-check-label" for="gps">{{ translate('GPS') }}</label>
                                        </div>
                                    </div>


                                    <div class="col-sm-6 col-md-3 col-lg-6 py-0 py-sm-auto">
                                        <div class="">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="features[]" @if (isset($vehicle->features['roof_rack'])) checked @endif value="roof_rack" id="roof_rack" />
                                                <label class="form-check-label" for="roof_rack">{{ translate('Roof Rack') }}</label>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-sm-6 col-md-3 col-lg-6 py-0 py-sm-auto">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="features[]" @if (isset($vehicle->features['sound_system'])) checked @endif value="sound_system" id="sound_system" />
                                            <label class="form-check-label" for="sound_system">{{ translate('Sound System') }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label for="gallery" class="form-label">{{ translate('Featured Gallery') }}</label>
                                <input type="file" class="form-control" name="gallery[]" id="gallery" accept="image/*" multiple>
                            </div>
                        </div>

                        <div class="row row-cols-6 g-3" id="imageGallery"></div>

                        <div class="row">
                            @foreach ($vehicle->gallery as $index => $img)
                                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                                    <div class="gallery-img">
                                        <img src="{{ get_image($img) }}">
                                        <button type="button" class="remove-img-btn" data-vehicle="{{ $vehicle->code }}" data-image="{{ $img }}">X</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="row mb3">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="description" class="form-label">{{ translate('Description') }}</label>
                                    <textarea class="form-control" name="description" id="description">{{ $vehicle->description }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="float-end">
                            <button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        'use strict'

        $(document).ready(function() {
            $('#preview-gallery button.remove-img-btn').on('click', function() {
                let img = $(this).data('image');
                let vehicle = $(this).data('vehicle');
                let galleryImg = $(this);

                $.ajax({
                    type: "post",
                    url: "{{ route('admin.vehicles.thumbnail.delete') }}",
                    data: {
                        vehicle: vehicle,
                        img: img
                    },
                    success: function(response) {
                        processServerResponse(response)
                        galleryImg.parent().remove()
                    }
                });
            });
        });
    </script>
@endpush
