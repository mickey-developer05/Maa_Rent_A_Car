<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $query = Expense::query()->with('booking');

        $startDate = now()->startOfDay();
        $endDate   = now()->endOfDay();

        if (request()->filled('date')) {
            $range = explode(' - ', request()->date);

            $startDate = Carbon::createFromFormat('d-m-Y', trim($range[0]))->format('Y-m-d');
            $endDate   = Carbon::createFromFormat('d-m-Y', trim($range[1]))->format('Y-m-d');
        };

        $query->whereBetween('date', [$startDate, $endDate]);

        $page_data['startDate']    = $startDate;
        $page_data['endDate']      = $endDate;
        $page_data['totalExpense'] = $query->sum('amount');

        $page_data['expenses'] = $query->orderByDesc('id')->paginate(50);
        return view('admin::expenses.index', $page_data);
    }

    public function create()
    {
        return view('admin::expenses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'  => 'required|string|max:255|unique:expense_labels,title',
            'amount' => 'required|numeric|min:1',
            'date'   => 'required|date',
        ]);

        Expense::create($validated);
        return redirect()->back()->with('success', translate('New expense has been added successfully.'));
    }

    public function edit($id)
    {
        $page_data['expense'] = Expense::findOrFail($id);
        return view('admin::expenses.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $expense = Expense::findOrFail($id);

        $validated = $request->validate([
            'title'  => 'required|string|max:255|unique:expense_labels,title,' . $id,
            'amount' => 'required|numeric|min:1',
            'date'   => 'required|date',
        ]);

        $expense->update($validated);
        return redirect()->back()->with('success', translate('Expense has been updated successfully.'));
    }

    public function delete($id)
    {
        $expense = Expense::findOrFail($id);
        $expense->delete();

        return redirect()->back()->with('success', translate('Expense has been deleted.'));
    }
}
