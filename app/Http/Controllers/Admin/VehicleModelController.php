<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VehicleBrand;
use App\Models\VehicleModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VehicleModelController extends Controller
{
    public function index()
    {
        $page_data['models'] = VehicleModel::paginate(60);
        return view('admin::model.index', $page_data);
    }

    public function create()
    {
        $page_data['brand'] = VehicleBrand::find(request()->query('brand_id'));
        return view('admin::model.create', $page_data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand_id' => 'required|numeric',
            'title'    => 'required|string|max:255',
        ]);

        $data['title']    = htmlspecialchars($request->title);
        $data['slug']     = Str::slug($data['title']);
        $data['brand_id'] = htmlspecialchars($request->brand_id);

        VehicleModel::create($data);
        return back()->with('success', translate('Model has been added.'));
    }

    public function edit($id)
    {
        $page_data['model'] = VehicleModel::findOrFail($id);
        $page_data['brand'] = VehicleBrand::find(request()->query('brand_id'));

        return view('admin::model.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'brand_id' => 'required|numeric',
            'title'    => 'required|string|max:255',
        ]);

        $data['title']    = htmlspecialchars($request->title);
        $data['slug']     = Str::slug($data['title']);
        $data['brand_id'] = htmlspecialchars($request->brand_id);

        $model = VehicleModel::findOrFail($id);
        $model->update($data);

        return back()->with('success', translate('Model has been updated.'));
    }

    public function delete($id)
    {
        $model = VehicleModel::findOrFail($id);
        $model->vehicles()->delete();
        $model->delete();

        return back()->with('success', translate('Model has been deleted.'));
    }
}
