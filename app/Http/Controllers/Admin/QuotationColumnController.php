<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use App\Models\QuotationColumn;
use Illuminate\Http\Request;

class QuotationColumnController extends Controller
{
    public function create($id)
    {
        $page_data['quotation'] = Quotation::findOrFail($id);
        return view('admin::quotation.manage.columns.create', $page_data);
    }

    public function store(Request $request, $id)
    {
        $quotation = Quotation::findOrFail($id);

        $validated = $request->validate([
            'columns'   => 'required|array|min:1',
            'columns.*' => 'required|string|max:255',
        ]);

        $columns = $validated['columns'];

        $parent = QuotationColumn::create([
            'title'        => $columns[0],
            'quotation_id' => $quotation->id,
            'slug'         => str()->slug($columns[0]),
            'parent_id'    => null,
            'order'        => 0,
            'status'       => 1,
        ]);

        array_shift($columns);

        if (! empty($columns)) {
            $now = now();

            $children = array_map(fn($title, $index) => [
                'title'        => $title,
                'quotation_id' => $quotation->id,
                'slug'         => str()->slug($title),
                'parent_id'    => $parent->id,
                'status'       => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ], $columns, array_keys($columns));

            QuotationColumn::insert($children);
        }

        return redirect()->back()->with('success', translate('Columns have been added.'));
    }

    public function edit($id, $columnId)
    {
        $page_data['column'] = QuotationColumn::with('children')->where('quotation_id', $id)->findOrFail($columnId);
        return view('admin::quotation.manage.columns.edit', $page_data);
    }

    public function update(Request $request, $id, $columnId)
    {
        $column = QuotationColumn::with('children')->where('quotation_id', $id)->findOrFail($columnId);

        $request->validate([
            'columns'   => 'required|array|min:1',
            'columns.*' => 'required|string|max:255',
        ]);

        $columns  = $request->input('columns');
        $now      = now();
        $maxOrder = $column->children()->max('order') ?? 0;
        $newIndex = 0;
        $toInsert = [];

        foreach ($columns as $key => $title) {
            if (is_numeric($key)) {
                // Existing column — update it
                QuotationColumn::where('id', $key)->update([
                    'title' => $title,
                    'slug'  => str()->slug($title),
                ]);
            } elseif (str_starts_with($key, 'new_')) {
                // New column — queue for bulk insert
                $toInsert[] = [
                    'title'        => $title,
                    'quotation_id' => $column->quotation_id,
                    'slug'         => str()->slug($title),
                    'parent_id'    => $column->id,
                    'order'        => $maxOrder + $newIndex + 1,
                    'status'       => 1,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];
                $newIndex++;
            }
        }

        if (! empty($toInsert)) {
            QuotationColumn::insert($toInsert);
        }

        return redirect()->back()->with('success', translate('Column has been updated.'));
    }

    public function delete($id, $columnId)
    {
        $column = QuotationColumn::with('children')->where('quotation_id', $id)->findOrFail($columnId);
        $column->children()?->delete();
        $column->delete();

        return redirect()->back()->with('success', translate('Column has been deleted.'));
    }
}
