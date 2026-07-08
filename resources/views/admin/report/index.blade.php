@extends(ADMIN)
@push('title', translate('Report'))

@section('content')
    <div class="page-header p-0 m-0">
        <div class="page-block">
            <div class="page-header-title">
                <h5 class="d-flex justify-content-between align-items-center mb-3 mb-md-0">
                    <span>{{ translate('Report') }}</span>

                    <div class="d-flex gap-3 align-items-center">
                        <form action="{{ route('admin.reports') }}" method="get" id="date-filter">
                            <input type="text" class="form-control" name="date" value="{{ date('d-m-Y', strtotime($startDate)) }} - {{ date('d-m-Y', strtotime($endDate)) }}" id="date-range">
                        </form>
                    </div>
                </h5>

            </div>
        </div>
    </div>


    <div class="row g-3">

        <div class="col-md-12">
            <h5 class="text-center">Income Statement</h5>

            @if ($startDate->format('d') == $endDate->format('d'))
                <p class="text-center">Date: {{ $startDate->format('d M Y') }}</p>
            @else
                <p class="text-center">Date: {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</p>
            @endif
        </div>

        {{-- Rent / Bookings Table --}}
        <div class="col-md-6">
            <div class="table-responsive min-h-auto">
                <table class="table text-nowrap table-light table-bordered mb-0 align-middle">
                    <thead class="text-dark">
                        <tr>
                            <th colspan="6" class="py-1 text-center">Rent</th>
                        </tr>
                        <tr>
                            <th class="py-1">#</th>
                            <th class="py-1">{{ translate('Trip') }}</th>
                            <th class="py-1 text-center">{{ translate('Rent') }}</th>
                            <th class="py-1 text-center">{{ translate('Expense') }}</th>
                            <th class="py-1 text-center">{{ translate('Earning') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($bookings as $booking)
                            @php
                                $bookingExpense = $booking->agent_commission + $booking->vendor_cost + ($booking->expenses?->sum('amount') ?? 0);
                                $bookingIncome = $booking->trip_rent - $bookingExpense;
                            @endphp

                            <tr>
                                <td class="py-1">{{ $loop->iteration }}</td>
                                <td class="py-1">{{ $booking->booking_id }}</td>
                                <td class="py-1 text-center">{{ currency($booking->trip_rent) }}</td>
                                <td class="py-1 text-center">{{ currency($bookingExpense) }}</td>
                                <td class="py-1 text-center">{{ currency($bookingIncome) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-1 text-center text-muted fst-italic" colspan="6">
                                    ⚠️ {{ translate('No bookings found for the selected date range.') }}
                                </td>
                            </tr>
                        @endforelse

                        @if ($bookings->isNotEmpty())
                            @php
                                $totalRent = $bookings->sum('trip_rent');

                                $totalBookingExpense = $bookings->sum(function ($booking) {
                                    return $booking->agent_commission + $booking->vendor_cost + ($booking->expenses?->sum('amount') ?? 0);
                                });

                                $totalBookingIncome = $totalRent - $totalBookingExpense;
                            @endphp

                            <tr>
                                <td colspan="2" class="text-center fw-bold py-1">Total</td>
                                <td class="fw-bold text-center py-1">{{ currency($totalRent) }}</td>
                                <td class="fw-bold text-center py-1 text-danger">{{ currency($totalBookingExpense) }}</td>
                                <td class="fw-bold text-center py-1 text-success">{{ currency($totalBookingIncome) }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Expenses Table --}}
        <div class="col-md-6">
            <div class="table-responsive min-h-auto">
                <table class="table text-nowrap table-light table-bordered mb-0 align-middle">
                    <thead class="text-dark">
                        <tr>
                            <th colspan="5" class="py-1 text-center">Expense</th>
                        </tr>
                        <tr>
                            <th class="py-1">#</th>
                            <th class="py-1">{{ translate('Date') }}</th>
                            <th class="py-1">{{ translate('Expense') }}</th>
                            <th class="py-1">{{ translate('Trip') }}</th>
                            <th class="py-1">{{ translate('Amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expenses as $expense)
                            <tr>
                                <td class="py-1">{{ $loop->iteration }}</td>
                                <td class="py-1">{{ $expense->created_at->format('d-m-y') }}</td>
                                <td class="py-1">{{ $expense->title }}</td>
                                <td class="py-1">{{ $expense->booking?->booking_id }}</td>
                                <td class="py-1">{{ currency($expense->amount) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-1 text-center text-muted fst-italic" colspan="5">
                                    ⚠️ {{ translate('No expenses recorded for this period.') }}
                                </td>
                            </tr>
                        @endforelse

                        @if ($expenses->isNotEmpty())
                            @php
                                $totalStandaloneExpense = $expenses->sum('amount');
                            @endphp
                            <tr>
                                <td colspan="4" class="fw-bold py-1 text-center">Total Expense</td>
                                <td class="fw-bold py-1 text-danger">{{ currency($totalStandaloneExpense) }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Final Verdict --}}
        <div class="col-md-12">
            <h5 class="mb-3 text-center mt-3">{{ translate('Final Verdict') }}</h5>
            <div class="table-responsive min-h-auto">
                <table class="table table-light table-bordered">
                    <thead>
                        <tr>
                            <th class="py-1 text-center" scope="col">{{ translate('Total Rent') }}</th>
                            <th class="py-1 text-center" scope="col">{{ translate('Total Expense') }}</th>
                            <th class="py-1 text-center" scope="col">{{ translate('Net Income') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalRent = $bookings->sum('trip_rent');

                            $totalBookingExpense = $bookings->sum(function ($booking) {
                                return $booking->agent_commission + $booking->vendor_cost + ($booking->expenses?->sum('amount') ?? 0);
                            });

                            $totalStandaloneExpense = $expenses->sum('amount');

                            $totalExpense = $totalBookingExpense + $totalStandaloneExpense;

                            $net = $totalRent - $totalExpense;

                            [$badgeClass, $label] = match (true) {
                                $net > 0 => ['bg-success', 'Profit'],
                                $net < 0 => ['bg-danger', 'Loss'],
                                default => ['bg-secondary', 'Break Even'],
                            };
                        @endphp
                        <tr>
                            <td class="py-1 text-center">{{ currency($totalRent) }}</td>
                            <td class="py-1 text-center">({{ currency($totalBookingExpense) }} + {{ currency($totalStandaloneExpense) }}) = <span class="text-danger">{{ currency($totalExpense) }}</span> </td>
                            <td class="py-1 text-center">
                                ({{ currency($totalRent) }} - {{ currency($totalExpense) }}) = <span class="fw-bold text-dark">{{ currency($net) }}</span>
                                <span class="badge {{ $badgeClass }} ms-1">
                                    {{ translate($label) }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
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

            $('#date-filter select').on('change', function() {
                $('#date-filter').trigger('submit');
            });
        });
    </script>
@endpush
