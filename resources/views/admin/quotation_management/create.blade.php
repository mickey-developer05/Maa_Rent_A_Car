<form action="{{ route('admin.quotation.management.store', $quotation->slug) }}" method="post">@csrf

    <div class="form-group mb-3">
        <label for="title" class="form-label">{{ translate('Quotation Title') }}</label>
        <input type="text" value="{{ $quotation->title }}" id="title" class="form-control" disabled required />
    </div>

    <div class="form-group mb-3">
        <label for="destination" class="form-label">{{ translate('Destination') }}</label>

        <select name="destination_id" id="destination" class="form-control">
            <option value="">{{ translate('Select a destination') }}</option>

            @foreach ($destinations as $destination)
                <option value="{{ $destination->id }}">{{ $destination->location }}</option>
            @endforeach
        </select>
    </div>


    <div class="form-group mb-3">
        <label for="vehicle" class="form-label">{{ translate('Vehicle') }}</label>

        <select name="vehicle_id" id="vehicle" class="form-control">
            <option value="">{{ translate('Select a vehicle') }}</option>

            @foreach ($vehicles as $vehicle)
                <option value="{{ $vehicle->id }}">{{ "{$vehicle->model->brand->title} {$vehicle->model->title} {$vehicle->year}" }}</option>
            @endforeach
        </select>
    </div>


    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="drop" class="form-label">{{ translate('Drop') }}</label>
                <input type="number" name="drop" id="drop" class="form-control" required />
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group mb-3">
                <label for="up-down" class="form-label">{{ translate('Up Down') }}</label>
                <input type="number" name="up_down" id="up-down" class="form-control" required />
            </div>
        </div>
    </div>

    <div class="float-end">
        <button type="submit" class="btn btn-primary">{{ translate('Add Rental Quotation') }}</button>
    </div>
</form>
