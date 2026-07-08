@extends(ADMIN)
@push('title', translate('Quotation Management'))

@section('content')
    <div class="page-header-title mb-3">
        <h5 class="d-flex justify-content-between align-items-center">
            <span>{{ $quotation->section_title }}</span>
            <a href="{{ route('admin.quotations') }}" class="btn btn-secondary mr-2">{{ translate('Back') }}</a>
        </h5>
    </div>


    <div class="card">
        <div class="card-header">
            <div class="row">

                <div class="col-md-6">
                    <h4>{{ translate('Add new quotation') }}</h4>
                </div>

                <div class="col-md-6 d-flex justify-content-end">
                    <button type="button" class="btn btn-primary" onclick="modal('{{ route('admin.quotations.columns.create', $quotation->id) }}', 'Add New Column')">{{ translate('Add New Column') }}</button>
                </div>

            </div>
        </div>

        <div class="card-body fs-12">

            <div class="table-responsive">
                <table class="table table-bordered min-w-1400">
                    <thead>
                        <tr id="parentSortable">
                            @foreach ($quotation->columns->whereNull('parent_id')->sortBy('order') as $column)
                                @if ($column->children->isEmpty())
                                    <th rowspan="2" class="text-center align-middle p-2 sortable-parent" data-id="{{ $column->id }}">
                                        <button type="button" class="btn btn-sm text-primary p-1 lh-1" onclick="modal('{{ route('admin.quotations.columns.edit', [$quotation->id, $column->id]) }}', '{{ translate('Edit Column') }}')">
                                            <i class="ti ti-edit"></i>
                                        </button>
                                        {{ $column->title }}
                                        <i class="ti ti-grip-horizontal ms-1" style="cursor: grab;"></i>
                                    </th>
                                @else
                                    <th colspan="{{ $column->children->count() }}" class="text-center p-2 sortable-parent" data-id="{{ $column->id }}">
                                        <button type="button" class="btn btn-sm text-primary p-1 lh-1" onclick="modal('{{ route('admin.quotations.columns.edit', [$quotation->id, $column->id]) }}', '{{ translate('Edit Column') }}')">
                                            <i class="ti ti-edit"></i>
                                        </button>
                                        {{ $column->title }}
                                        <i class="ti ti-grip-horizontal ms-1" style="cursor: grab;"></i>
                                    </th>
                                @endif
                            @endforeach
                            <th rowspan="2" class="text-center align-middle p-2">{{ translate('Action') }}</th>
                        </tr>
                        <tr id="childSortable">
                            @foreach ($quotation->columns->whereNull('parent_id')->sortBy('order') as $column)
                                @if ($column->children->isNotEmpty())
                                    @foreach ($column->children->sortBy('order') as $child)
                                        <th class="text-center p-2 sortable-child" data-id="{{ $child->id }}" data-parent="{{ $column->id }}">
                                            <button type="button" class="btn btn-sm text-primary p-1 lh-1" onclick="modal('{{ route('admin.quotations.columns.edit', [$quotation->id, $column->id]) }}', '{{ translate('Edit Column') }}')">
                                                <i class="ti ti-edit"></i>
                                            </button>
                                            {{ $child->title }}
                                            <i class="ti ti-grip-horizontal ms-1" style="cursor: grab;"></i>
                                        </th>
                                    @endforeach
                                @endif
                            @endforeach
                        </tr>

                    </thead>
                    <tbody>

                        <tr>
                            <form action="{{ route('admin.quotations.rows.store', $quotation->id) }}" method="POST">
                                @csrf

                                @foreach ($quotation->columns->whereNull('parent_id') as $column)
                                    @if ($column->children->isNotEmpty())
                                        @foreach ($column->children as $child)
                                            <td>
                                                <input type="text" name="values[{{ $child->id }}]" value="{{ $errors->storeRow->any() ? old('values.' . $child->id) : '' }}" class="form-control form-control-sm @if ($errors->storeRow->has('values.' . $child->id)) border-danger @endif"
                                                    placeholder="{{ $child->title }}">
                                            </td>
                                        @endforeach
                                    @else
                                        <td>
                                            <input type="text" name="values[{{ $column->id }}]" value="{{ $errors->storeRow->any() ? old('values.' . $column->id) : '' }}" class="form-control form-control-sm @if ($errors->storeRow->has('values.' . $column->id)) border-danger @endif"
                                                placeholder="{{ $column->title }}">
                                        </td>
                                    @endif
                                @endforeach

                                <td class="text-center">
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="ti ti-plus"></i>
                                    </button>
                                </td>
                            </form>
                        </tr>


                        @foreach ($quotation->rows as $row)
                            <tr>
                                <form action="{{ route('admin.quotations.rows.update', [$quotation->id, $row->id]) }}" method="POST">
                                    @csrf

                                    @foreach ($quotation->columns->whereNull('parent_id') as $column)
                                        @if ($column->children->isNotEmpty())
                                            @foreach ($column->children as $child)
                                                <td>
                                                    <input type="text" name="values[{{ $child->id }}]" value="{{ $errors->updateRow->any() ? old('values.' . $child->id) : $row->values[$child->id] ?? '' }}"
                                                        class="form-control form-control-sm @if ($errors->updateRow->has('values.' . $child->id)) border-danger @endif">
                                                </td>
                                            @endforeach
                                        @else
                                            <td>
                                                <input type="text" name="values[{{ $column->id }}]" value="{{ $errors->updateRow->any() ? old('values.' . $column->id) : $row->values[$column->id] ?? '' }}" class="form-control form-control-sm @if ($errors->updateRow->has('values.' . $column->id)) border-danger @endif">
                                            </td>
                                        @endif
                                    @endforeach

                                    <td class="text-center">
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="ti ti-bookmark"></i>
                                        </button>
                                </form>

                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmModal('{{ route('admin.quotations.rows.delete', [$quotation->id, $row->id]) }}')">
                                    <i class="ti ti-trash"></i>
                                </button>
                                </td>
                            </tr>
                        @endforeach


                    </tbody>
                </table>
            </div>



        </div>
    </div>
@endsection


@push('js')
    <script>
        "use strict";

        $(function() {
            $('thead tr:first').sortable({
                items: '.sortable-parent',
                axis: 'x',
                cursor: 'grabbing',
                placeholder: 'ui-state-highlight',
                update: function() {
                    let order = [];
                    $(this).find('.sortable-parent').each(function(index) {
                        order.push({
                            id: $(this).data('id'),
                            order: index + 1
                        });
                    });
                    saveOrder(order, '{{ route('admin.quotations.columns.order', $quotation->id) }}');
                }
            });

            $('thead tr:last').sortable({
                items: '.sortable-child',
                axis: 'x',
                cursor: 'grabbing',
                placeholder: 'ui-state-highlight',
                update: function() {
                    let order = [];
                    $(this).find('.sortable-child').each(function(index) {
                        order.push({
                            id: $(this).data('id'),
                            order: index + 1
                        });
                    });
                    saveOrder(order, '{{ route('admin.quotations.columns.order', $quotation->id) }}');
                }
            });

            function saveOrder(order, url) {
                $.ajax({
                    url: url,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        order: order,
                    },
                    success: function(res) {
                        success(res.message);
                    },
                    error: function() {
                        error('{{ translate('Failed to save order.') }}');
                    }
                });
            }
        });
    </script>
@endpush
