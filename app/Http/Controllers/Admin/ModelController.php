<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Model;
use Illuminate\Http\Request;

class ModelController extends Controller
{
    public function index()
    {
        $page_data['brand'] = Model::paginate(20);
        return view('admin::brand.index', $page_data);
    }

    public function create()
    {
        return view('admin::brand.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $data['title']       = htmlspecialchars($request->title);
        $data['description'] = htmlspecialchars($request->description);

        Model::create($data);
        return back()->with('success', translate('Brand has been added.'));
    }

    public function edit($id)
    {
        $page_data['brand'] = Model::findOrFail($id);
        return view('admin::brand.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $data['title']       = htmlspecialchars($request->title);
        $data['description'] = htmlspecialchars($request->description);

        $brand = Model::findOrFail($id);
        $brand->update($data);

        return back()->with('success', translate('Brand has been updated.'));
    }

    public function delete($id)
    {
        $brand = Model::findOrFail($id);
        $brand->delete();

        return back()->with('success', translate('Brand has been deleted.'));
    }
}