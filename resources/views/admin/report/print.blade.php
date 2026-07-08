<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{ asset('global/fonts/public_sans/stylesheet.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/bootstrap/bootstrap.min.css') }}">

    <style>
        body {
            font-family: 'Public Sans', sans-serif;
            font-size: 8px;
            width: 210mm;
            height: 297mm;
            padding: 16px;
        }
    </style>

</head>

<body>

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
                <table class="table text-nowrap table-bordered mb-0 align-middle">
                    <thead class="text-dark">
                        <tr>
                            <th colspan="6" class="py-0 text-center">Rent</th>
                        </tr>
                        <tr>
                            <th class="py-0">#</th>
                            <th class="py-0">{{ translate('Trip') }}</th>
                            <th class="py-0 text-center">{{ translate('Rent') }}</th>
                            <th class="py-0 text-center">{{ translate('Expense') }}</th>
                            <th class="py-0 text-center">{{ translate('Earning') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($bookings as $booking)
                            @php
                                $bookingExpense = $booking->agent_commission + $booking->vendor_cost + ($booking->expenses?->sum('amount') ?? 0);
                                $bookingIncome = $booking->trip_rent - $bookingExpense;
                            @endphp

                            <tr>
                                <td class="py-0">{{ $loop->iteration }}</td>
                                <td class="py-0">{{ $booking->booking_id }}</td>
                                <td class="py-0 text-center">{{ currency($booking->trip_rent) }}</td>
                                <td class="py-0 text-center">{{ currency($bookingExpense) }}</td>
                                <td class="py-0 text-center">{{ currency($bookingIncome) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-0 text-center text-muted fst-italic" colspan="6">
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
                                <td colspan="2" class="text-center fw-bold py-0">Total</td>
                                <td class="fw-bold text-center py-0">{{ currency($totalRent) }}</td>
                                <td class="fw-bold text-center py-0 text-danger">{{ currency($totalBookingExpense) }}</td>
                                <td class="fw-bold text-center py-0 text-success">{{ currency($totalBookingIncome) }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Expenses Table --}}
        <div class="col-md-6">
            <div class="table-responsive min-h-auto">
                <table class="table text-nowrap table-bordered mb-0 align-middle">
                    <thead class="text-dark">
                        <tr>
                            <th colspan="5" class="py-0 text-center">Expense</th>
                        </tr>
                        <tr>
                            <th class="py-0">#</th>
                            <th class="py-0">{{ translate('Date') }}</th>
                            <th class="py-0">{{ translate('Expense') }}</th>
                            <th class="py-0">{{ translate('Trip') }}</th>
                            <th class="py-0">{{ translate('Amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expenses as $expense)
                            <tr>
                                <td class="py-0">{{ $loop->iteration }}</td>
                                <td class="py-0">{{ $expense->created_at->format('d-m-y') }}</td>
                                <td class="py-0">{{ $expense->title }}</td>
                                <td class="py-0">{{ $expense->booking?->booking_id }}</td>
                                <td class="py-0">{{ currency($expense->amount) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-0 text-center text-muted fst-italic" colspan="5">
                                    ⚠️ {{ translate('No expenses recorded for this period.') }}
                                </td>
                            </tr>
                        @endforelse

                        @if ($expenses->isNotEmpty())
                            @php
                                $totalStandaloneExpense = $expenses->sum('amount');
                            @endphp
                            <tr>
                                <td colspan="4" class="fw-bold py-0 text-center">Total Expense</td>
                                <td class="fw-bold py-0 text-danger">{{ currency($totalStandaloneExpense) }}</td>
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
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <td class="py-0 text-center" scope="col">{{ translate('Total Rent') }}</td>
                            <td class="py-0 text-center" scope="col">{{ translate('Total Expense') }}</td>
                            <td class="py-0 text-center" scope="col">{{ translate('Net Income') }}</td>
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
                            <td class="py-0 fw-bold text-center">{{ currency($totalRent) }}</td>
                            <td class="py-0 fw-bold text-center">{{ currency($totalBookingExpense) }} + {{ currency($totalStandaloneExpense) }} = <span class="text-danger">{{ currency($totalExpense) }}</span> </td>
                            <td class="py-0 fw-bold text-center">
                                {{ currency($net) }}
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

</body>

</html>
