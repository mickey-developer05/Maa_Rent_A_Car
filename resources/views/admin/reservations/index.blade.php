@extends(ADMIN)
@push('title', translate('Reservations'))

@section('content')
    <div class="page-header p-0 m-0">
        <div class="page-block">
            <div class="page-header-title">
                <h5 class="d-flex justify-content-between align-items-center mb-3 mb-md-0">
                    <span>{{ translate('Reservations') }}</span>

                    <div class="d-flex gap-3">
                        @if (request()->query())
                            <a href="{{ route('admin.reservations') }}" class="btn btn-danger d-none d-md-flex gap-2 align-items-center" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ translate('Cancel Filter') }}">
                                <i class="fi fi-rr-circle-xmark"></i>
                                {{ translate('Clear Filter') }}
                            </a>
                        @endif

                        <a href="{{ route('admin.reservations.create') }}" class="btn btn-primary">{{ translate('New Reservation') }}</a>
                    </div>
                </h5>
            </div>
        </div>
    </div>


    <div class="row g-3">
        <div class="col-12">
            <form action="{{ route('admin.reservations') }}" id="date-filter">
                <div class="row mb-3">
                    <div class="col-md-4 mb-3 mb-md-0 d-inline-flex gap-3 align-item-center">
                        <input type="text" class="form-control" name="search" value="{{ request()->query('search') }}" placeholder="{{ translate('Customer name, phone, place etc...') }}">
                    </div>

                    <div class="col-sm-6 col-md-4 mb-3 mb-md-0 d-inline-flex gap-3 align-item-center">
                        <select class="form-control chosen-select" name="status">
                            <option value="all">{{ translate('All reservations') }}</option>
                            <option value="pending" @selected(request()->query('status') == 'pending')>{{ translate('Pending') }}</option>
                            <option value="on-trip" @selected(request()->query('status') == 'on-trip')>{{ translate('On-trip') }}</option>
                            <option value="complete" @selected(request()->query('status') == 'complete')>{{ translate('Complete') }}</option>
                        </select>
                    </div>


                    <div class="col-sm-6 col-md-4 mb-3 mb-md-0 d-inline-flex gap-3 align-item-center">
                        <input type="text" class="form-control" name="date" value="{{ date('d-m-Y', strtotime($s_date)) }} - {{ date('d-m-Y', strtotime($e_date)) }}" id="date-range">
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table text-nowrap customize-table mb-0 align-middle @if ($reservations->count()) table-hover @endif">
                    <thead class="text-dark">
                        <tr>
                            <th>#</th>
                            <th>{{ translate('Customer') }}</th>
                            <th>{{ translate('Journey') }}</th>
                            <th>{{ translate('Driver') }}</th>
                            <th class="text-center">{{ translate('Rent') }}</th>
                            <th class="text-center">{{ translate('Expense') }}</th>
                            <th class="text-center">{{ translate('Income') }}</th>
                            <th class="text-center">{{ translate('Status') }}</th>
                            <th class="text-center">{{ translate('Option') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($reservations) > 0)
                            @foreach ($reservations as $key => $reservation)
                                <tr class="clickable-row cursor-pointer" data-href="{{ route('admin.reservations.edit', $reservation->id) }}">
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <h6 class="f-w-500 mb-1">
                                                <p class="mb-2">{{ $reservation->customer_name }}</p>
                                                <small class="d-block">{{ $reservation->customer_phone }}</small>
                                            </h6>
                                        </div>
                                    </td>


                                    <td>
                                        <div class="d-flex gap-2">
                                            <img src="{{ get_image($reservation->vehicle?->thumbnail) }}" class="rounded-2" width="50" height="42">
                                            <div>
                                                <span class="d-block">
                                                    {{ $reservation->vehicle?->model?->brand?->title }}
                                                    {{ $reservation->vehicle?->model?->title }}
                                                    {{ $reservation->vehicle?->year }}
                                                </span>

                                                <span>{{ $reservation->booking_id }}</span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <h6 class="f-w-500 mb-1">
                                                <p class="mb-2">{{ $reservation->driver?->name }}</p>
                                                <small class="d-block">{{ $reservation->driver?->phone }}</small>
                                            </h6>
                                        </div>
                                    </td>

                                    <td>
                                        <p class="text-center">{{ currency($reservation->trip_rent) }}</p>
                                    </td>

                                    <td>
                                        @php
                                            $expense = $reservation->agent_commission + $reservation->vendor_cost;
                                            $expense += $reservation->expenses?->sum('amount') ?? 0;
                                        @endphp

                                        <p class="text-center text-danger">{{ currency($expense) }}</p>
                                    </td>

                                    <td>
                                        @php
                                            $income = $reservation->trip_rent - $expense;
                                        @endphp

                                        <p class="text-center @if ($income > 0) text-success @else text-danger @endif">{{ currency($income) }}</p>
                                    </td>

                                    <td class="text-center">
                                        @if ($reservation->status == 'pending')
                                            <span class="badge bg-warning rounded-3">
                                                {{ translate('Pending') }}
                                            </span>
                                        @elseif ($reservation->status == 'confirmed')
                                            <span class="badge bg-info rounded-3">
                                                {{ translate('Confirmed') }}
                                            </span>
                                        @elseif ($reservation->status == 'ongoing')
                                            <span class="badge bg-primary rounded-3">
                                                {{ translate('On Trip') }}
                                            </span>
                                        @elseif ($reservation->status == 'completed')
                                            <span class="badge bg-success rounded-3">
                                                {{ translate('Completed') }}
                                            </span>
                                        @elseif ($reservation->status == 'cancelled')
                                            <span class="badge bg-danger rounded-3">
                                                {{ translate('Cancelled') }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary text-dark rounded-3">
                                                {{ translate('Unknown') }}
                                            </span>
                                        @endif
                                    </td>


                                    <td>
                                        <div class="dropdown
                                            d-flex justify-content-center">
                                            <a class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="ti ti-dots-vertical fs-5"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a href="{{ route('admin.reservations.edit', $reservation->id) }}" class="dropdown-item">
                                                    <i class="fi fi-rr-document"></i>{{ translate('Preview') }}
                                                </a>

                                                <button type="button" class="dropdown-item" onclick="confirmModal('{{ route('admin.reservations.delete', $reservation->id) }}')">
                                                    <i class="ti ti-trash"></i>{{ translate('Delete') }}
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="9">@include('admin::empty')</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="col-12 mt-3">
                <div class="d-flex justify-content-end">
                    {{ $reservations->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection


@push('js')
    <script>
        $(document).ready(function() {
            // Submit when status changes
            $('#date-filter select').on('change', function() {
                $('#date-filter').submit();
            });

            // Submit when search input changes (after typing stops)
            let timer;
            $('#date-filter input[name="search"]').on('keypress', function(e) {
                if (e.which === 13) { // Enter key
                    e.preventDefault();
                    $('#date-filter').submit();
                }
            });

            // Submit when date range is applied
            $('.applyBtn').on('click', function() {
                setTimeout(() => {
                    $('#date-filter').submit();
                }, 500);
            });

            $(".clickable-row").on("click", function(e) {
                if ($(e.target).closest(".dropdown, button, a, input").length) {
                    return;
                }

                window.location.href = $(this).data("href");
            });
        });
    </script>
@endpush
