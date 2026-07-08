<form action="{{ route('admin.destinations.update', $destination->id) }}" method="post">@csrf
    <div class="form-group mb-3">
        <label for="location" class="form-label">{{ translate('Location') }}</label>
        <input type="text" name="location" value="{{ $destination->location }}" id="location" class="form-control" required />
    </div>

    <div class="float-end">
        <button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
    </div>
</form>
