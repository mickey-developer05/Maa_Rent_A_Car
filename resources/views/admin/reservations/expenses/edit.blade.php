<form action="{{ route('admin.reservations.expenses.update', $expense->id) }}" method="post" id="reservation-expense-form">
    @csrf

    <div class="form-group">
        <label class="form-label" for="expense-select">{{ translate('Saved Expenses') }}</label>
        <select id="expense-select" class="chosen-select">
            <option value="">{{ translate('Select an expense') }}</option>

            @foreach ($labels as $label)
                <option value="{{ $label->title }}" data-amount="{{ $label->amount }}">{{ $label->title }} - {{ currency($label->amount) }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label class="form-label required" for="label">{{ translate('Expense Label') }}</label>
        <input type="text" name="label" value="{{ $expense->title }}" id="label" class="form-control" required>
    </div>

    <div class="form-group">
        <label class="form-label required" for="amount">{{ translate('Amount') }}</label>
        <input type="text" name="amount" value="{{ $expense->amount }}" id="amount" min="1" class="form-control" required>
    </div>
</form>

<div class="d-flex gap-3">
    <button type="submit" class="btn btn-primary" form="reservation-expense-form">{{ translate('Update') }}</button>

    <button type="button" class="btn btn-danger" onclick="confirmModal('{{ route('admin.reservations.expenses.delete', $expense->id) }}')">
        <i class="ti ti-trash"></i>{{ translate('Delete') }}
    </button>
</div>

@include('config.init_js_lib')

<script>
    $(document).ready(function() {
        $(document).on('change', '#expense-select', function() {
            let expense = $(this).val();
            let amount = $(this).find(':selected').data('amount');

            if (expense) {
                $('#label').val(expense);
                if (amount) {
                    $('#amount').val(amount);
                } else {
                    $('#amount').val('');
                }
            } else {
                $('#label').val('');
                $('#amount').val('');
            }
        });
    });
</script>
