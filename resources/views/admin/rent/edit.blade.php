<form action="{{ route('admin.vehicles.rents.update', $rent->id) }}" method="post">@csrf

    <div class="mb-3">
        <label for="vehicle" class="form-label">{{ translate('Vehicle') }}</label>

        <select class="form-control" name="vehicle_id" id="vehicle" required>
            <option value="">{{ translate('Select a vehicle') }}</option>

            @foreach ($vehicles as $vehicle)
                <option value="{{ $vehicle->id }}" @selected($rent->vehicle_id == $vehicle->id)>
                    {{ "{$vehicle->model->brand->title}, {$vehicle->model->title} - {$vehicle->year}" }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="period" class="form-label">{{ translate('Period') }}</label>
        <input type="text" name="period" value="{{ $rent->period }}" id="period" class="form-control" required />
    </div>

    <div class="mb-3">
        <label for="rent" class="form-label">{{ translate('Rent') }}</label>
        <input type="number" name="rent" value="{{ $rent->rent }}" id="rent" class="form-control" required />
    </div>

    <div class="float-end">
        <button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
    </div>

</form>
