<form action="{{ route('admin.quotations.columns.update', [$column->quotation_id, $column->id]) }}" method="POST" id="colForm">
    @csrf

    <div id="columnList">
        {{-- Parent column --}}
        <div class="col-row d-flex align-items-end gap-3 mb-3">
            <div class="flex-grow-1">
                <label class="form-label">{{ translate('Column') }}</label>
                <input type="text" name="columns[{{ $column->id }}]" value="{{ old('columns.' . $column->id, $column->title) }}" class="form-control" placeholder="{{ translate('Enter column name…') }}">
            </div>
        </div>

        {{-- Existing children --}}
        @foreach ($column->children->sortBy('order') as $child)
            <div class="col-row d-flex align-items-end gap-3 mb-3">
                <div class="flex-grow-1">
                    <input type="text" name="columns[{{ $child->id }}]" value="{{ old('columns.' . $child->id, $child->title) }}" class="form-control" placeholder="{{ translate('Enter sub column name…') }}">
                </div>
                <button type="button" class="btn btn-outline-danger btn-remove mb-0" onclick="confirmModal('{{ route('admin.quotations.columns.delete', [$column->quotation_id, $child->id]) }}')">
                    <i class="ti ti-trash me-1 fs-6"></i>{{ translate('Remove') }}
                </button>
            </div>
        @endforeach

        {{-- New children injected here --}}
        <div id="newChildren"></div>
    </div>

    <button type="button" class="w-100 btn btn-outline-secondary mb-3" id="addColumn">
        <i class="ti ti-plus me-1 fs-6"></i> {{ translate('Add Column') }}
    </button>

    <div class="d-flex justify-content-end gap-2 align-items-center">
        <button type="button" class="btn btn-danger" onclick="confirmModal('{{ route('admin.quotations.columns.delete', [$column->quotation_id, $column->id]) }}')">
            <i class="ti ti-trash"></i>{{ translate('Delete') }}
        </button>
        <button type="submit" class="btn btn-primary">{{ translate('Save') }}</button>
    </div>
</form>

<script>
    $(function() {
        let newIndex = 0;

        function makeRow(index) {
            return `
                <div class="col-row d-flex align-items-end gap-3 mb-3">
                    <div class="flex-grow-1">
                        <input type="text"
                               name="columns[new_${index}]"
                               class="form-control"
                               placeholder="{{ translate('Enter sub column name…') }}">
                    </div>
                    <button type="button" class="btn btn-outline-danger btn-remove mb-0">
                        <i class="ti ti-trash me-1 fs-6"></i>{{ translate('Remove') }}
                    </button>
                </div>`;
        }

        $('#addColumn').on('click', function() {
            $('#newChildren').append(makeRow(newIndex++));
        });

        $(document).on('click', '.btn-remove', function() {
            $(this).closest('.col-row').fadeOut(150, function() {
                $(this).remove();
            });
        });

        $(document).on('input', 'input[type="text"]', function() {
            if ($(this).val().trim()) $(this).removeClass('is-invalid');
        });
    });
</script>
