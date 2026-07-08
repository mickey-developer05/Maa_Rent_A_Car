<form action="{{ route('admin.vehicles.brands.update', $brand->id) }}" method="post">@csrf
    <div class="mb-3">
        <label for="title" class="form-label">{{ translate('Title') }}</label>
        <input type="text" name="title" value="{{ $brand->title }}" id="title" class="form-control" required />
    </div>

    <div class="float-end">
        <button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
    </div>

</form>
