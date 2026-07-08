<form action="{{ route('admin.divisions.manage.rent.update', $rent->id) }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="city_id" class="form-label">{{ translate('City') }}</label>
        <select name="city_id" id="city_id" class="form-control chosen-select">
            <option value="">{{ translate('Select City') }}</option>
            @foreach ($cities as $city)
                <option @selected($city->id == $rent->city_id) value="{{ $city->id }}">
                    {{ $city->title }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="vehicle_id" class="form-label">{{ translate('Vehicle') }}</label>
        <select name="vehicle_id" id="vehicle_id" class="form-control chosen-select">
            <option value="">{{ translate('Select Vehicle') }}</option>
            @foreach ($vehicles as $vehicle)
                <option @selected($vehicle->id == $rent->vehicle_id) value="{{ $vehicle->id }}">
                    {{ "{$vehicle->model?->brand?->title} {$vehicle->model?->title} {$vehicle->year}" }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="row">
        <div class="col-sm-6">
            <div class="form-group">
                <label for="drop_price" class="form-label">{{ translate('Drop Price') }}</label>
                <input type="number" name="drop_price" value="{{ $rent->drop_price }}" id="drop_price" class="form-control">
            </div>
        </div>

        <div class="col-sm-6">
            <div class="form-group">
                <label for="round_price" class="form-label">{{ translate('Round Price') }}</label>
                <input type="number" name="round_price" value="{{ $rent->round_price }}" id="round_price" class="form-control">
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
    </div>
</form>

@include('config.init_js_lib')
