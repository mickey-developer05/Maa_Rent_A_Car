<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExpenseLabel;
use Illuminate\Http\Request;

class ExpenseLabelController extends Controller
{
    public function index()
    {
        $page_data['labels'] = ExpenseLabel::paginate(20);
        return view('admin::expenses.labels.index', $page_data);
    }

    public function create()
    {
        return view('admin::expenses.labels.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'  => 'required|string|max:255|unique:expense_labels,title',
            'amount' => 'required|numeric|min:1',
        ]);

        ExpenseLabel::create($validated);
        return redirect()->back()->with('success', translate('New expense label has been added successfully.'));
    }

    public function edit($id)
    {
        $page_data['label'] = ExpenseLabel::findOrFail($id);
        return view('admin::expenses.labels.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $label = ExpenseLabel::findOrFail($id);

        $validated = $request->validate([
            'title'  => 'required|string|max:255|unique:expense_labels,title,' . $id,
            'amount' => 'required|numeric|min:1',
        ]);

        $label->update($validated);
        return redirect()->back()->with('success', translate('Expense label has been updated successfully.'));
    }

    public function delete($id)
    {
        $label = ExpenseLabel::findOrFail($id);
        $label->delete();

        return redirect()->back()->with('success', translate('Expense label has been deleted.'));
    }
}
