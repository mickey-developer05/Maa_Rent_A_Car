<form action="{{ route('admin.destination.rents.update', $rent->id) }}" id="driver-form" method="post" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label class="form-label" for="from">{{ translate('From Location') }}</label>
        <select id="from" name="from" class="chosen-select">
            <option value="">{{ translate('Select from location') }}</option>

            @foreach ($cities as $city)
                <option value="{{ $city->id }}" @selected($city->id == $rent->from)>{{ $city->title }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label class="form-label" for="to">{{ translate('To Location') }}</label>
        <select id="to" name="to" class="chosen-select">
            <option value="">{{ translate('Select to location') }}</option>

            @foreach ($cities as $city)
                <option value="{{ $city->id }}" @selected($city->id == $rent->to)>{{ $city->title }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="rent" class="form-label">{{ translate('Rent') }}</label>
        <input type="number" name="rent" value="{{ $rent->rent }}" min="1" id="rent" class="form-control" />
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
    </div>

</form>

@include('config.init_js_lib')
