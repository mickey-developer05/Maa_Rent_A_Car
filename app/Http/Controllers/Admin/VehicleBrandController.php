<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VehicleBrand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VehicleBrandController extends Controller
{
    public function index()
    {
        $page_data['brands'] = VehicleBrand::paginate(12);
        return view('admin::brand.index', $page_data);
    }

    public function create()
    {
        return view('admin::brand.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $data['title'] = htmlspecialchars($request->title);
        $data['slug']  = Str::slug($data['title']);

        VehicleBrand::create($data);
        return back()->with('success', translate('Brand has been added.'));
    }

    public function edit($id)
    {
        $page_data['brand'] = VehicleBrand::findOrFail($id);
        return view('admin::brand.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $data['title'] = htmlspecialchars($request->title);
        $data['slug']  = Str::slug($data['title']);

        $brand = VehicleBrand::findOrFail($id);
        $brand->update($data);

        return back()->with('success', translate('Brand has been updated.'));
    }

    public function delete($id)
    {
        $brand = VehicleBrand::findOrFail($id);
        $brand->models()->delete();
        $brand->delete();

        return back()->with('success', translate('Brand has been deleted.'));
    }
}
