<form action="{{ route('admin.drivers.update', $driver->id) }}" id="driver-form" method="post" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label for="name" class="form-label">{{ translate('Name') }}</label>
        <input type="text" name="name" id="name" class="form-control" value="{{ $driver->name }}" />
    </div>

    <div class="form-group">
        <label for="phone" class="form-label">{{ translate('Phone') }}</label>
        <input type="text" name="phone" id="phone" class="form-control" value="{{ $driver->phone }}" maxlength="11" />
    </div>

    <div class="form-group">
        <label for="email" class="form-label">{{ translate('Email') }}</label>
        <input type="email" name="email" id="email" class="form-control" value="{{ $driver->email }}" />
    </div>

    <div class="form-group">
        <label for="address" class="form-label">{{ translate('Address') }}</label>
        <input type="text" name="address" id="address" class="form-control" value="{{ $driver->address }}" />
    </div>

    <div class="form-group">
        <label for="gender" class="form-label">{{ translate('Gender') }}</label>
        <select name="gender" id="gender" class="form-control chosen-select">
            <option value="">{{ translate('Select Gender') }}</option>
            <option value="male" @selected($driver->gender == 'male')>{{ translate('Male') }}</option>
            <option value="female" @selected($driver->gender == 'female')>{{ translate('Female') }}</option>
            <option value="other" @selected($driver->gender == 'other')>{{ translate('Other') }}</option>
        </select>
    </div>

    <div class="form-group">
        <label for="nid" class="form-label">{{ translate('NID') }}</label>
        <input type="file" name="nid" id="nid" class="form-control" />
    </div>

    <div class="form-group">
        <label for="driving_license" class="form-label">{{ translate('Driving License') }}</label>
        <input type="file" name="driving_license" id="driving_license" class="form-control" />
    </div>

    <div class="form-group">
        <label for="photo" class="form-label">{{ translate('Photo') }}</label>
        <input type="file" name="photo" id="photo" class="form-control" />
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
    </div>
</form>

@include('config.init_js_lib')
@include('config.scripts')
