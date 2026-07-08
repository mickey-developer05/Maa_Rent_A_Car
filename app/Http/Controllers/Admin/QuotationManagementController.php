<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use App\Models\QuotationColumn;
use App\Models\QuotationRow;
use Illuminate\Http\Request;

class QuotationManagementController extends Controller
{
    public function index($id)
    {
        $page_data['quotation'] = Quotation::with(['columns.children', 'rows'])->findOrFail($id);
        return view('admin::quotation.manage.index', $page_data);
    }

    public function store(Request $request, $id)
    {
        $quotation = Quotation::findOrFail($id);

        $attributeNames = [];

        foreach ($quotation->columns->whereNull('parent_id') as $column) {
            if ($column->children->isNotEmpty()) {
                foreach ($column->children as $child) {
                    $attributeNames['values.' . $child->id] = $child->title;
                }
            } else {
                $attributeNames['values.' . $column->id] = $column->title;
            }
        }

        $request->validateWithBag('storeRow', [
            'values'   => 'required|array',
            'values.*' => 'required|string|max:500',
        ], [], $attributeNames);

        QuotationRow::create([
            'quotation_id' => $quotation->id,
            'values'       => $request->input('values'),
        ]);

        return redirect()->back()->with('success', translate('Row has been added.'));
    }

    public function update(Request $request, $id, $rowId)
    {
        $quotation = Quotation::with('columns.children')->findOrFail($id);
        $row       = QuotationRow::where('quotation_id', $id)->findOrFail($rowId);

        $attributeNames = [];

        foreach ($quotation->columns->whereNull('parent_id') as $column) {
            if ($column->children->isNotEmpty()) {
                foreach ($column->children as $child) {
                    $attributeNames['values.' . $child->id] = $child->title;
                }
            } else {
                $attributeNames['values.' . $column->id] = $column->title;
            }
        }

        $request->validateWithBag('updateRow', [
            'values'   => 'required|array',
            'values.*' => 'required|string|max:500',
        ], [], $attributeNames);

        $row->update(['values' => $request->input('values')]);

        return redirect()->back()->with('success', translate('Row has been updated.'));
    }

    public function delete($id, $rowId)
    {
        QuotationRow::where('quotation_id', $id)->findOrFail($rowId)->delete();
        return redirect()->back()->with('success', translate('Row has been deleted.'));
    }

    public function updateColumnOrder(Request $request, $id)
    {
        Quotation::findOrFail($id);

        foreach ($request->input('order', []) as $item) {
            QuotationColumn::where('id', $item['id'])->update(['order' => $item['order']]);
        }

        return response()->json([
            'success' => true,
            'message' => translate('Order has been updated.'),
        ]);
    }
}
