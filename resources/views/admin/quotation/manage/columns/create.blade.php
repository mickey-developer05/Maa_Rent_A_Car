<form action="{{ route('admin.quotations.columns.store', $quotation->id) }}" method="POST" id="colForm">
    @csrf

    <div id="columnList">
        <div class="col-row d-flex align-items-end gap-3 mb-3" data-index="0">
            <div class="flex-grow-1">
                <label for="col-0" class="form-label">{{ translate('Column') }}</label>
                <input type="text" name="columns[]" id="col-0" class="form-control" placeholder="{{ translate('Enter column name…') }}">
                <div class="invalid-feedback">{{ translate('Column name cannot be empty.') }}</div>
            </div>
        </div>
    </div>

    <button type="button" class="w-100 btn btn-outline-secondary mb-3" id="addColumn">
        <i class="ti ti-plus me-1 fs-6"></i> {{ translate('Add Column') }}
    </button>

    <div class="d-flex justify-content-end gap-2 align-items-center">
        <button type="submit" class="btn btn-primary">{{ translate('Save') }}</button>
    </div>
</form>

<script>
    $(function() {
        let colIndex = 1;

        function makeRow(index) {
            return `
            <div class="col-row d-flex align-items-end gap-3 mb-3" data-index="${index}">
                <div class="flex-grow-1">
                    <input type="text" name="columns[]" id="col-${index}"class="form-control" placeholder="{{ translate('Enter sub column name…') }}">
                </div>
                <button type="button" class="btn btn-outline-danger btn-remove mb-0">
                    <i class="ti ti-trash me-1 fs-6"></i>{{ translate('Remove') }}
                </button>
            </div>`;
        }

        // Add column
        $('#addColumn').on('click', function() {
            $('#columnList').append(makeRow(colIndex++));
        });

        // Remove column (delegated)
        $(document).on('click', '.btn-remove', function() {
            $(this).closest('.col-row').fadeOut(150, function() {
                $(this).remove();
            });
        });

        // Clear validation on input
        $(document).on('input', 'input[name="columns[]"]', function() {
            if ($(this).val().trim()) $(this).removeClass('is-invalid');
        });
    });
</script>
