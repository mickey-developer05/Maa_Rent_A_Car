<form action="{{ route('admin.destinations.store') }}" method="post">@csrf
    <div class="form-group mb-3">
        <label for="location" class="form-label">{{ translate('Location Name') }}</label>
        <input type="text" name="location" id="location" class="form-control" required />
    </div>

    <div class="float-end">
        <button type="submit" class="btn btn-primary">{{ translate('Add') }}</button>
    </div>
</form>
