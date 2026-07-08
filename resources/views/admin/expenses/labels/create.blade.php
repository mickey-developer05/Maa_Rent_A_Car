<form action="{{ route('admin.expenses.labels.store') }}" id="driver-form" method="post" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label for="title" class="form-label">{{ translate('Title') }}</label>
        <input type="text" name="title" id="title" class="form-control" />
    </div>

    <div class="form-group">
        <label for="amount" class="form-label">{{ translate('amount') }}</label>
        <input type="number" name="amount" min="1" id="amount" class="form-control" />
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">{{ translate('Save') }}</button>
    </div>

</form>
