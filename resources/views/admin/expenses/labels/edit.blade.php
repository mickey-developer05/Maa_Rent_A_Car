<form action="{{ route('admin.expenses.labels.update', $label->id) }}" id="driver-form" method="post" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label for="title" class="form-label">{{ translate('Title') }}</label>
        <input type="text" name="title" value="{{ $label->title }}" id="title" class="form-control" />
    </div>

    <div class="form-group">
        <label for="amount" class="form-label">{{ translate('amount') }}</label>
        <input type="number" name="amount" min="1" value="{{ $label->amount }}" id="amount" class="form-control" />
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
    </div>

</form>
