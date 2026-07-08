<form action="{{ route('admin.expenses.update', $expense->id) }}" id="driver-form" method="post" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label for="title" class="form-label">{{ translate('Title') }}</label>
        <input type="text" name="title" value="{{ $expense->title }}" id="title" class="form-control" />
    </div>

    <div class="form-group">
        <label for="amount" class="form-label">{{ translate('Amount') }}</label>
        <input type="number" name="amount" min="1" value="{{ $expense->amount }}" id="amount" class="form-control" />
    </div>

    <div class="form-group">
        <label for="date" class="form-label">{{ translate('Date') }}</label>
        <input type="date" name="date" value="{{ now()->format('Y-m-d') }}" id="date" class="form-control" />
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
    </div>

</form>
