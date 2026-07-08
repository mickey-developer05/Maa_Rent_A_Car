<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Expense;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index($action = null)
    {
        [$startDate, $endDate] = $this->resolveDateRange();

        $bookings = Booking::with('expenses')
            ->whereBetween('booking_date', [$startDate, $endDate])
            ->orderByDesc('id')
            ->get();

        $expenses = Expense::whereBetween('date', [
            $startDate->toDateString(),
            $endDate->toDateString(),
        ])
            ->orderByDesc('id')
            ->get();

        $totalIncome = $bookings->sum(
            fn($b) => $b->trip_rent
             - $b->agent_commission
             - $b->vendor_cost
             - ($b->expenses?->sum('amount') ?? 0)
        );

        $totalExpense = $expenses->sum('amount');

        $page_data = compact(
            'startDate',
            'endDate',
            'bookings',
            'expenses',
            'totalIncome',
            'totalExpense',
        );

        // return $action == 'print'
        // ? Pdf::loadView('admin::report.data', $page_data)
        //     ->setPaper('a4', 'portrait')
        //     ->stream('Invoice' . now()->format('Y-m-d-H-i-s') . '.pdf')
        // : view('admin::report.index', $page_data);

        return view('admin::report.index', $page_data);
    }

    private function resolveDateRange(): array
    {
        $startDate = now()->startOfDay();
        $endDate   = now()->endOfDay();

        if (request()->filled('date')) {
            $range = explode(' - ', request()->date);

            $startDate = Carbon::createFromFormat('d-m-Y', trim($range[0]))->startOfDay();
            $endDate   = Carbon::createFromFormat('d-m-Y', trim($range[1]))->endOfDay();
        }

        return [$startDate, $endDate];
    }
}
