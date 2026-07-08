<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{ asset('global/fonts/public_sans/stylesheet.css') }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #fff;
            color: #000;
            font-family: Public Sans, sans-serif;
            font-size: 11px;
            padding: 20px;
        }

        h5 {
            text-align: center;
            font-size: 13px;
            margin-bottom: 4px;
        }

        p.date {
            text-align: center;
            margin-bottom: 12px;
            font-size: 11px;
        }

        .row {
            display: block;
        }

        .cols {
            display: table;
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .col-left {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-right: 10px;
        }

        .col-right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 3px 5px;
            font-size: 10px;
        }

        th {
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .fw-bold {
            font-weight: bold;
        }

        .text-danger {
            color: #c00;
        }

        .text-success {
            color: #060;
        }

        .text-muted {
            color: #555;
            font-style: italic;
        }

        .badge {
            padding: 1px 5px;
            border-radius: 3px;
            color: #fff;
            font-size: 10px;
        }

        .bg-success {
            background: #060;
        }

        .bg-danger {
            background: #c00;
        }

        .bg-secondary {
            background: #555;
        }

        .section-title {
            text-align: center;
            font-weight: bold;
        }

        .final {
            margin-top: 8px;
        }

        .min-w-70 {
            min-width: 70px;
        }
    </style>
</head>

<body>

    <h5>Income Statement</h5>
    <p class="date">
        @if ($startDate->format('d') == $endDate->format('d'))
            Date: {{ $startDate->format('d M Y') }}
        @else
            Date: {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}
        @endif
    </p>

    <div class="cols">
        {{-- Rent Table --}}
        <div class="col-left">
            <table>
                <thead>
                    <tr>
                        <th colspan="5" class="section-title">Rent</th>
                    </tr>
                    <tr>
                        <th>#</th>
                        <th>{{ translate('Trip') }}</th>
                        <th class="text-center">{{ translate('Rent') }}</th>
                        <th class="text-center">{{ translate('Expense') }}</th>
                        <th class="text-center">{{ translate('Earning') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        @php
                            $bookingExpense = $booking->agent_commission + $booking->vendor_cost + ($booking->expenses?->sum('amount') ?? 0);
                            $bookingIncome = $booking->trip_rent - $bookingExpense;
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $booking->booking_id }}</td>
                            <td class="text-center hind-siliguri">{{ $booking->trip_rent }}</td>
                            <td class="text-center hind-siliguri">{{ $bookingExpense }}</td>
                            <td class="text-center hind-siliguri">{{ $bookingIncome }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-muted text-center">⚠️ {{ translate('No bookings found for the selected date range.') }}</td>
                        </tr>
                    @endforelse

                    @if ($bookings->isNotEmpty())
                        @php
                            $totalRent = $bookings->sum('trip_rent');
                            $totalBookingExpense = $bookings->sum(fn($b) => $b->agent_commission + $b->vendor_cost + ($b->expenses?->sum('amount') ?? 0));
                            $totalBookingIncome = $totalRent - $totalBookingExpense;
                        @endphp
                        <tr>
                            <td colspan="2" class="text-center fw-bold">Total</td>
                            <td class="fw-bold text-center hind-siliguri">{{ $totalRent }}</td>
                            <td class="fw-bold text-center hind-siliguri text-danger">{{ $totalBookingExpense }}</td>
                            <td class="fw-bold text-center hind-siliguri text-success">{{ $totalBookingIncome }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        {{-- Expense Table --}}
        <div class="col-right">
            <table>
                <thead>
                    <tr>
                        <th colspan="5" class="section-title">Expense</th>
                    </tr>
                    <tr>
                        <th>#</th>
                        <th class="min-w-70">{{ translate('Date') }}</th>
                        <th>{{ translate('Expense') }}</th>
                        <th>{{ translate('Trip') }}</th>
                        <th>{{ translate('Amount') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($expenses as $expense)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $expense->created_at->format('d-m-y') }}</td>
                            <td>{{ $expense->title }}</td>
                            <td>{{ $expense->booking?->booking_id }}</td>
                            <td>{{ $expense->amount }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-muted text-center">⚠️ {{ translate('No expenses recorded for this period.') }}</td>
                        </tr>
                    @endforelse

                    @if ($expenses->isNotEmpty())
                        @php $totalStandaloneExpense = $expenses->sum('amount'); @endphp
                        <tr>
                            <td colspan="4" class="fw-bold text-center">Total Expense</td>
                            <td class="fw-bold">{{ $totalStandaloneExpense }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    {{-- Final Verdict --}}
    @php
        $totalRent = $bookings->sum('trip_rent');
        $totalBookingExpense = $bookings->sum(fn($b) => $b->agent_commission + $b->vendor_cost + ($b->expenses?->sum('amount') ?? 0));
        $totalStandaloneExpense = $expenses->sum('amount');
        $totalExpense = $totalBookingExpense + $totalStandaloneExpense;
        $net = $totalRent - $totalExpense;
        [$badgeClass, $label] = match (true) {
            $net > 0 => ['bg-success', 'Profit'],
            $net < 0 => ['bg-danger', 'Loss'],
            default => ['bg-secondary', 'Break Even'],
        };
    @endphp

    <div class="final">
        <h5>{{ translate('Final Verdict') }}</h5>
        <table style="margin-top:6px;">
            <thead>
                <tr>
                    <th class="text-center">{{ translate('Total Rent') }}</th>
                    <th class="text-center">{{ translate('Total Expense') }}</th>
                    <th class="text-center">{{ translate('Net Income') }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center fw-bold">{{ $totalRent }}</td>
                    <td class="text-center">
                        ({{ $totalBookingExpense }} + {{ $totalStandaloneExpense }}) = <span class="fw-bold">{{ $totalExpense }}</span>
                    </td>
                    <td class="text-center">
                        ({{ $totalRent }} - {{ $totalExpense }}) = <span class="fw-bold">{{ $net }}</span>
                        <span class="badge {{ $badgeClass }}">{{ translate($label) }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</body>

</html>
