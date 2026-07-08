@extends(ADMIN)
@push('title', translate('Expense Labels'))

@section('content')
    <div class="page-header-title mb-3">
        <h5 class="d-flex justify-content-between align-items-center">
            <span>{{ translate('Expense Labels') }}</span>
            <button type="button" class="btn btn-primary" onclick="modal('{{ route('admin.expenses.labels.create') }}', 'New Expense')">{{ translate('New Expense') }}</button>
        </h5>
    </div>


    <div class="table-responsive">
        <table class="table text-nowrap customize-table mb-0 align-middle">
            <thead class="text-dark">
                <tr>
                    <th>#</th>
                    <th>{{ translate('Label') }}</th>
                    <th>{{ translate('Amount') }}</th>
                    <th class="text-center">{{ translate('Option') }}</th>
                </tr>
            </thead>

            <tbody>
                @if (count($labels) > 0)
                    @foreach ($labels as $key => $label)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $label->title }}</td>
                            <td>{{ currency($label->amount) }}</td>

                            <td>
                                <div class="dropdown d-flex justify-content-center">
                                    <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="ti ti-dots-vertical fs-5"></i>
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-end">
                                        <button type="button" class="dropdown-item" onclick="modal('{{ route('admin.expenses.labels.edit', $label->id) }}', 'Edit Expense Label')">
                                            <i class="ti ti-pencil"></i>
                                            {{ translate('Edit') }}
                                        </button>

                                        <button type="button" class="dropdown-item" onclick="confirmModal('{{ route('admin.expenses.labels.delete', $label->id) }}')">
                                            <i class="ti ti-trash"></i>
                                            {{ translate('Delete') }}
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7">@include('admin::empty')</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="col-12 mt-3">
        <div class="d-flex justify-content-end">
            {{ $labels->links() }}
        </div>
    </div>
@endsection
