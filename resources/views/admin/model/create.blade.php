<form action="{{ route('admin.vehicles.models.store') }}" method="post">@csrf

    <input type="hidden" name="brand_id" value="{{ $brand->id }}">
    <div class="mb-3">
        <label for="title" class="form-label">{{ translate('Title') }}</label>
        <input type="text" name="title" id="title" class="form-control" required />
    </div>

    <div class="float-end">
        <button type="submit" class="btn btn-primary">{{ translate('Add Model') }}</button>
    </div>

</form>
