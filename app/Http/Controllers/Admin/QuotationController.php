<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class QuotationController extends Controller
{
    public function index()
    {
        $page_data['quotations'] = Quotation::paginate(20);
        return view('admin::quotation.index', $page_data);
    }

    public function create()
    {
        return view('admin::quotation.create');
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => str()->slug($request->menu_title)]);

        $validated = $request->validate([
            'menu_title'            => 'required|string|unique:quotations,menu_title|max:255',
            'slug'                  => 'required|string|unique:quotations,slug|max:255',
            'section_title'         => 'required|string|max:255',
            'reference'             => 'required|string|max:255',
            'date'                  => 'required|date',
            'regarding_name'        => 'required|string|max:255',
            'regarding_email'       => 'required|email|max:255',
            'regarding_description' => 'nullable|string',
            'terms_conditions'      => 'nullable|string',
        ]);

        Quotation::create($validated);
        return to_route('admin.quotations')->with('success', translate('Quotation has been added'));
    }

    public function edit($id)
    {
        $page_data['quotation'] = Quotation::findOrFail($id);
        return view('admin::quotation.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $division = Quotation::findOrFail($id);

        $request->merge(['slug' => str()->slug($request->menu_title)]);
        $validated = $request->validate([
            'menu_title'            => 'required|string||max:255|unique:quotations,menu_title,' . $id,
            'slug'                  => 'required|string||max:255|unique:quotations,slug,' . $id,
            'section_title'         => 'required|string|max:255',
            'reference'             => 'required|string|max:255',
            'date'                  => 'required|date',
            'regarding_name'        => 'required|string|max:255',
            'regarding_email'       => 'required|email|max:255',
            'regarding_description' => 'nullable|string',
            'terms_conditions'      => 'nullable|string',
        ]);

        $division->update($validated);
        return redirect()->back()->with('success', translate('Quotation has been updated'));
    }

    public function delete($id)
    {
        $division = Quotation::with('rents')->findOrFail($id);

        $division->rents()->delete();
        $division->delete();

        return redirect()->back()->with('success', translate('Quotation has been deleted'));
    }

    public function manage($id)
    {
        $page_data['quotation'] = Quotation::findOrFail($id);
        return view('admin::quotation.manage.index', $page_data);
    }
}
