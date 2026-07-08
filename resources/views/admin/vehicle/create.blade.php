@extends(ADMIN)
@push('title', translate('Add Vehicle'))

@section('content')
    <div class="page-header-title mb-3">
        <h5 class="d-flex justify-content-between align-items-center">
            <span>{{ translate('Add Vehicle') }}</span>

            <div>
                <button type="submit" class="btn btn-primary" form="vehicle-form">{{ translate('Add Vehicle') }}</button>
            </div>
        </h5>
    </div>


    <form action="{{ route('admin.vehicles.store') }}" method="post" id="vehicle-form" enctype="multipart/form-data">@csrf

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
                                    <label for="model" class="form-label">{{ translate('Model') }}</label>

                                    <select name="model_id" id="model" class="form-control chosen-select">
                                        <option value="">{{ translate('Select a model') }}</option>
                                        @foreach ($models as $model)
                                            <option value="{{ $model->id }}">{{ "{$model->brand->title} {$model->title}" }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            <div class="col-sm-6 col-md-4 col-lg-3 col-xxl-3">
                                <div class="form-group mb-3">
                                    <label for="year" class="form-label">{{ translate('Model Year') }}</label>
                                    <input type="number" class="form-control" min="1600" max="{{ date('Y', strtotime('now')) }}" name="year" id="year" required>
                                </div>
                            </div>


                            <div class="col-sm-6 col-md-4 col-lg-3 col-xxl-3">
                                <div class="form-group mb-3">
                                    <label for="seating_capacity" class="form-label">{{ translate('Seat capacity') }}</label>
                                    <input type="number" class="form-control" name="seating_capacity" id="seating_capacity" required>
                                </div>
                            </div>


                            <div class="col-sm-6 col-md-4 col-lg-6 col-xxl-6">
                                <div class="form-group mb-3">
                                    <label for="license" class="form-label">{{ translate('License') }}</label>
                                    <input type="text" class="form-control" name="license_plate" id="license" required>
                                </div>
                            </div>


                            <div class="col-sm-6 col-md-4 col-lg-6 col-xxl-6">
                                <div class="form-group mb-3">
                                    <label for="chassis_number" class="form-label">{{ translate('Chassis Number') }}</label>
                                    <input type="text" class="form-control" name="chassis_number" id="chassis_number" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="transmission" class="form-label">{{ translate('Transmission') }}</label>

                                    <select name="transmission" id="transmission" class="form-control chosen-select">
                                        <option value="">{{ translate('Select vehicle transmission') }}</option>
                                        <option value="auto">{{ translate('Auto') }}</option>
                                        <option value="manual">{{ translate('Manual') }}</option>
                                        <option value="both">{{ translate('Both') }}</option>
                                    </select>
                                </div>
                            </div>


                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="fuel" class="form-label">{{ translate('Fuel Intake') }}</label>

                                    <select name="fuel" id="fuel" class="form-control chosen-select">
                                        <option value="">{{ translate('Select vehicle fuel') }}</option>
                                        <option value="cng">{{ translate('CNG') }}</option>
                                        <option value="lpg">{{ translate('LPG') }}</option>
                                        <option value="petrol">{{ translate('Petrol') }}</option>
                                        <option value="diesel">{{ translate('Diesel') }}</option>
                                        <option value="octen">{{ translate('Octen') }}</option>
                                    </select>
                                </div>
                            </div>


                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="form-check-label mb-2">{{ translate('Features') }}</label>

                                    <div class="row">
                                        <div class="col-sm-6 col-md-3 col-lg-3 col-xl-6 col-xxl-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="features[]" value="gps" id="gps" />
                                                <label class="form-check-label" for="gps">{{ translate('GPS') }}</label>
                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-md-3 col-lg-3 col-xl-6 col-xxl-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="features[]" value="air_condition" id="air_condition" />
                                                <label class="form-check-label" for="air_condition">{{ translate('Air Condition') }}</label>
                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-md-3 col-lg-3 col-xl-6 col-xxl-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="features[]" value="roof_rack" id="roof_rack" />
                                                <label class="form-check-label" for="roof_rack">{{ translate('Roof Rack') }}</label>
                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-md-3 col-lg-3 col-xl-6 col-xxl-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="features[]" value="sound_system" id="sound_system" />
                                                <label class="form-check-label" for="sound_system">{{ translate('Sound System') }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description" class="form-label">{{ translate('Description') }}</label>
                            <textarea class="form-control" name="description" id="description"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="gallery" class="form-label">{{ translate('Featured Gallery') }}</label>
                            <input type="file" class="form-control" name="gallery[]" id="gallery" accept="image/*" multiple>
                        </div>

                        <div class="row g-3 mt-3" id="imageGallery"></div>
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
                                <img src="{{ get_image('car') }}" id="preview-vehicle-thumbnail" alt="vehicle-thumbnail">
                            </div>
                            <input type="file" id="thumbnail" name="thumbnail" accept="image/*" hidden onchange="loadImage(this, '#preview-vehicle-thumbnail')">
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </form>
@endsection
