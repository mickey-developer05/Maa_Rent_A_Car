@extends(ADMIN)
@push('title', translate('Edit Vehicle'))

@section('content')
    <div class="page-header-title mb-3">
        <h5 class="d-flex justify-content-between align-items-center">
            <span>{{ translate('Edit Vehicle') }}</span>

            <div>
                <button type="submit" class="btn btn-primary" form="vehicle-form">{{ translate('Update Data') }}</button>
            </div>
        </h5>
    </div>


    <form action="{{ route('admin.vehicles.update', $vehicle->code) }}" method="post" id="vehicle-form" enctype="multipart/form-data">@csrf

        <div class="row">
            <div class="col-xl-7 col-xxl-8">
                <div class="card">

                    <div class="card-header">
                        <h6 class="card-title mb-0">{{ translate('Vehicle Information') }}</h6>
                    </div>

                    <div class="card-body">

                        <div class="row">
                            <div class="col-sm-6 col-md-4 col-lg-6 col-xxl-6">
                                <div class="form-group mb-3">
                                    <label for="model" class="form-label">
                                        {{ translate('Model') }}
                                    </label>

                                    <select name="model_id" id="model" class="form-control chosen-select" required>
                                        <option value="">
                                            {{ translate('Select a model') }}
                                        </option>

                                        @foreach ($models as $model)
                                            <option value="{{ $model->id }}" @selected(($vehicle->model_id ?? null) == $model->id)>
                                                {{ "{$model->brand->title} {$model->title}" }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-4 col-lg-3 col-xxl-3">
                                <div class="form-group mb-3">
                                    <label for="year" class="form-label">
                                        {{ translate('Model Year') }}
                                    </label>

                                    <input type="number" class="form-control" min="1600" max="{{ date('Y') }}" name="year" id="year" value="{{ $vehicle->year ?? '' }}" required>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-4 col-lg-3 col-xxl-3">
                                <div class="form-group mb-3">
                                    <label for="seating_capacity" class="form-label">
                                        {{ translate('Seat capacity') }}
                                    </label>

                                    <input type="number" class="form-control" name="seating_capacity" id="seating_capacity" value="{{ $vehicle->seating_capacity ?? '' }}" required>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-4 col-lg-6 col-xxl-6">
                                <div class="form-group mb-3">
                                    <label for="license" class="form-label">
                                        {{ translate('License') }}
                                    </label>

                                    <input type="text" class="form-control" name="license_plate" id="license" value="{{ $vehicle->license_plate ?? '' }}" required>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-4 col-lg-6 col-xxl-6">
                                <div class="form-group mb-3">
                                    <label for="chassis_number" class="form-label">
                                        {{ translate('Chassis Number') }}
                                    </label>

                                    <input type="text" class="form-control" name="chassis_number" id="chassis_number" value="{{ $vehicle->chassis_number ?? '' }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label for="transmission" class="form-label">
                                        {{ translate('Transmission') }}
                                    </label>

                                    <select name="transmission" id="transmission" class="form-control chosen-select">
                                        <option value="">
                                            {{ translate('Select vehicle transmission') }}
                                        </option>

                                        <option value="auto" @selected(($vehicle->transmission ?? null) == 'auto')>
                                            {{ translate('Auto') }}
                                        </option>

                                        <option value="manual" @selected(($vehicle->transmission ?? null) == 'manual')>
                                            {{ translate('Manual') }}
                                        </option>

                                        <option value="both" @selected(($vehicle->transmission ?? null) == 'both')>
                                            {{ translate('Both') }}
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label for="fuel" class="form-label">
                                        {{ translate('Fuel Intake') }}
                                    </label>

                                    <select name="fuel" id="fuel" class="form-control chosen-select">
                                        <option value="">
                                            {{ translate('Select vehicle fuel') }}
                                        </option>

                                        <option value="cng" @selected(($vehicle->fuel ?? null) == 'cng')>
                                            {{ translate('CNG') }}
                                        </option>

                                        <option value="lpg" @selected(($vehicle->fuel ?? null) == 'lpg')>
                                            {{ translate('LPG') }}
                                        </option>

                                        <option value="petrol" @selected(($vehicle->fuel ?? null) == 'petrol')>
                                            {{ translate('Petrol') }}
                                        </option>

                                        <option value="diesel" @selected(($vehicle->fuel ?? null) == 'diesel')>
                                            {{ translate('Diesel') }}
                                        </option>

                                        <option value="octen" @selected(($vehicle->fuel ?? null) == 'octen')>
                                            {{ translate('Octen') }}
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="form-group mb-3">
                                    <label class="form-label mb-2">
                                        {{ translate('Features') }}
                                    </label>

                                    @php
                                        $vehicleFeatures = $vehicle->features ?? [];
                                    @endphp

                                    <div class="row">
                                        <div class="col-sm-6 col-md-3 col-lg-3 col-xl-6 col-xxl-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="features[]" value="gps" id="gps" @checked(in_array('gps', $vehicleFeatures))>

                                                <label class="form-check-label" for="gps">
                                                    {{ translate('GPS') }}
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-md-3 col-lg-3 col-xl-6 col-xxl-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="features[]" value="air_condition" id="air_condition" @checked(in_array('air_condition', $vehicleFeatures))>

                                                <label class="form-check-label" for="air_condition">
                                                    {{ translate('Air Condition') }}
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-md-3 col-lg-3 col-xl-6 col-xxl-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="features[]" value="roof_rack" id="roof_rack" @checked(in_array('roof_rack', $vehicleFeatures))>

                                                <label class="form-check-label" for="roof_rack">
                                                    {{ translate('Roof Rack') }}
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-md-3 col-lg-3 col-xl-6 col-xxl-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="features[]" value="sound_system" id="sound_system" @checked(in_array('sound_system', $vehicleFeatures))>

                                                <label class="form-check-label" for="sound_system">
                                                    {{ translate('Sound System') }}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description" class="form-label">
                                {{ translate('Description') }}
                            </label>

                            <textarea class="form-control" name="description" id="description" rows="5">{{ $vehicle->description ?? '' }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="gallery" class="form-label">{{ translate('Featured Gallery') }}</label>
                            <input type="file" class="form-control" name="gallery[]" id="gallery" accept="image/*" multiple>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="images" class="form-label">{{ translate('Uploaded Images') }}</label>
                                </div>
                            </div>
                            @foreach ($vehicle->gallery ?? [] as $gallery)
                                <div class="col-6 col-sm-4 col-md-4 col-xl-6 col-xxl-4" data-index="0">
                                    <div class="gallery-img">
                                        <img src="{{ get_image($gallery) }}">
                                        <button type="button" onclick="confirmModal('{{ route('admin.vehicles.gallery.delete', [$vehicle->id, $loop->index]) }}')" class="remove-img remove-img-btn">X</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="row g-3 mt-3" id="imageGallery">

                        </div>
                    </div>
                </div>
            </div>


            <div class="col-xl-5 col-xxl-4">
                <div class="card mt-3 mt-xl-0">
                    <div class="card-header">
                        <h6 class="card-title mb-0">{{ translate('Vehicle Thumbnail') }}</h6>
                    </div>

                    <div class="card-body">
                        <div class="form-group mb-0">
                            <div class="vehicle-img-upload image-upload-area">
                                <img src="{{ get_image($vehicle->thumbnail) }}" id="preview-vehicle-thumbnail" alt="vehicle-thumbnail">
                            </div>
                            <input type="file" id="thumbnail" name="thumbnail" accept="image/*" hidden onchange="loadImage(this, '#preview-vehicle-thumbnail')">
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </form>
@endsection
