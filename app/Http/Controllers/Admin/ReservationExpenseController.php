<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingExpense;
use App\Models\Expense;
use App\Models\ExpenseLabel;
use Illuminate\Http\Request;

class ReservationExpenseController extends Controller
{
    public function create($id)
    {
        $booking              = Booking::findOrFail($id);
        $page_data['booking'] = $booking;
        $page_data['labels']  = ExpenseLabel::orderByDesc('id')->get();

        return view('admin::reservations.expenses.create', $page_data);
    }

    public function store(Request $request, $id)
    {
        $request->merge(['booking_id' => $id]);

        $validated = $request->validate([
            'booking_id' => 'required|integer|exists:bookings,id',
            'label'      => 'required',
            'amount'     => 'required|integer|min:1',
        ]);

        if (! ExpenseLabel::where('title', $validated['label'])->exists()) {
            ExpenseLabel::create(['title' => $validated['label']]);
        }

        $validated['date']  = now()->format('Y-m-d');
        $validated['title'] = $validated['label'];
        unset($validated['label']);

        Expense::create($validated);
        return back()->with('success', translate('New expense has been added successfully.'));
    }

    public function edit($id)
    {
        $page_data['expense'] = Expense::findOrFail($id);
        $page_data['labels']  = ExpenseLabel::orderByDesc('id')->get();

        return view('admin::reservations.expenses.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $expense = Expense::findOrFail($id);

        $validated = $request->validate([
            'label'  => 'required',
            'amount' => 'required|integer|min:1',
        ]);

        if (! ExpenseLabel::where('title', $validated['label'])->exists()) {
            ExpenseLabel::create(['title' => $validated['label']]);
        }

        $validated['date']  = now()->format('Y-m-d');
        $validated['title'] = $validated['label'];
        unset($validated['label']);

        $expense->update($validated);
        return back()->with('success', translate('Expense has been updated successfully.'));
    }

    public function delete(Request $request, $id)
    {
        $expense = Expense::findOrFail($id);
        $expense->delete();

        return back()->with('success', translate('Expense has been deleted successfully.'));
    }
}
