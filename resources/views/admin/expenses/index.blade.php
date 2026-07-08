@extends(ADMIN)
@push('title', translate('Daily Expense'))

@section('content')
    <div class="page-header-title mb-3">
        <h5 class="d-flex justify-content-between align-items-center">
            <span>{{ translate('Daily Expense') }}</span>

            <div class="d-flex gap-3 align-items-center">
                <form action="{{ route('admin.expenses') }}" method="get" id="date-filter">
                    <input type="text" class="form-control" name="date" value="{{ date('d-m-Y', strtotime($startDate)) }} - {{ date('d-m-Y', strtotime($endDate)) }}" id="date-range">
                </form>
                <button type="button" class="btn btn-primary" onclick="modal('{{ route('admin.expenses.create') }}', 'New Expense')">{{ translate('New Expense') }}</button>
            </div>
        </h5>
    </div>


    <div class="table-responsive">
        <table class="table text-nowrap customize-table mb-0 align-middle">
            <thead class="text-dark">
                <tr>
                    <th>#</th>
                    <th>{{ translate('Expense') }}</th>
                    <th>{{ translate('Amount') }}</th>
                    <th>{{ translate('Date') }}</th>
                    <th class="text-center">{{ translate('Option') }}</th>
                </tr>
            </thead>

            <tbody>
                @if (count($expenses) > 0)
                    @foreach ($expenses as $key => $label)
                        <tr>
                            <td class="py-1">{{ $loop->iteration }}</td>

                            <td class="py-1">
                                @if ($label->booking)
                                    <a href="{{ route('admin.reservations.edit', $label->booking_id) }}">{{ $label->booking?->booking_id }} {{ $label->title }}</a>
                                @else
                                    {{ $label->title }}
                                @endif
                            </td>
                            <td class="py-1">{{ currency($label->amount) }}</td>
                            <td class="py-1">{{ $label->date->format('d M Y') }}</td>

                            <td class="py-1">
                                <div class="dropdown d-flex justify-content-center">
                                    <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="ti ti-dots-vertical fs-5"></i>
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-end">
                                        <button type="button" class="dropdown-item" onclick="modal('{{ route('admin.expenses.edit', $label->id) }}', 'Edit Expense Label')">
                                            <i class="ti ti-pencil"></i>
                                            {{ translate('Edit') }}
                                        </button>

                                        <button type="button" class="dropdown-item" onclick="confirmModal('{{ route('admin.expenses.delete', $label->id) }}')">
                                            <i class="ti ti-trash"></i>
                                            {{ translate('Delete') }}
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    <tr>
                        <td></td>
                        <td class="fw-bold">Total Expense</td>
                        <td class="fw-bold text-danger">{{ currency($totalExpense) }}</td>
                    </tr>
                @else
                    <tr>
                        <td colspan="5">@include('admin::empty')</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="col-12 mt-3">
        <div class="d-flex justify-content-end">
            {{ $expenses->links() }}
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            $('.applyBtn').on('click', function() {
                setTimeout(() => {
                    $('#date-filter').trigger('submit');
                }, 500);
            });
        });
    </script>
@endpush
