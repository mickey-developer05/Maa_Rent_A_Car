<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Division;
use App\Models\DivisionRent;
use App\Models\Vehicle;
use DB;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function index()
    {
        $page_data['divisions'] = Division::paginate(20);
        return view('admin::division.index', $page_data);
    }

    public function create()
    {
        return view('admin::division.create');
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => str()->slug($request->menu_title)]);

        $validated = $request->validate([
            'menu_title'            => 'required|string|unique:divisions,menu_title|max:255',
            'slug'                  => 'required|string|unique:divisions,slug|max:255',
            'section_title'         => 'required|string|max:255',
            'reference'             => 'required|string|max:255',
            'date'                  => 'required|date',
            'regarding_name'        => 'required|string|max:255',
            'regarding_email'       => 'required|email|max:255',
            'regarding_description' => 'nullable|string',
            'terms_conditions'      => 'nullable|string',
        ]);

        Division::create($validated);
        return to_route('admin.divisions')->with('success', translate('Division has been added'));
    }

    public function edit($id)
    {
        $page_data['division'] = Division::findOrFail($id);
        return view('admin::division.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $division = Division::findOrFail($id);

        $request->merge(['slug' => str()->slug($request->menu_title)]);
        $validated = $request->validate([
            'menu_title'            => 'required|string||max:255|unique:divisions,menu_title,' . $id,
            'slug'                  => 'required|string||max:255|unique:divisions,slug,' . $id,
            'section_title'         => 'required|string|max:255',
            'reference'             => 'required|string|max:255',
            'date'                  => 'required|date',
            'regarding_name'        => 'required|string|max:255',
            'regarding_email'       => 'required|email|max:255',
            'regarding_description' => 'nullable|string',
            'terms_conditions'      => 'nullable|string',
        ]);

        $division->update($validated);
        return redirect()->back()->with('success', translate('Division has been updated'));
    }

    public function delete($id)
    {
        $division = Division::with('rents')->findOrFail($id);

        $division->rents()->delete();
        $division->delete();

        return redirect()->back()->with('success', translate('Division has been deleted'));
    }

    public function manage($id)
    {
        $page_data['division'] = Division::findOrFail($id);
        $page_data['rents']    = DivisionRent::with('vehicle.model.brand')->where('division_id', $id)->paginate(20);
        
        return view('admin::division.manage.index', $page_data);
    }

    public function rentCreate($id)
    {
        $page_data['division'] = Division::findOrFail($id);
        $page_data['cities']   = City::get();
        $page_data['vehicles'] = Vehicle::with('model.brand')->get();

        return view('admin::division.manage.create', $page_data);
    }

    public function rentStore(Request $request, $id)
    {
        $request->merge(['division_id' => $id]);

        $validated = $request->validate([
            'city_id'     => 'required|exists:cities,id',
            'division_id' => 'required|exists:divisions,id',
            'vehicle_id'  => 'required|exists:vehicles,id',
            'drop_price'  => 'required|integer',
            'round_price' => 'required|integer',
        ]);

        DivisionRent::create($validated);

        return redirect()->back()->with('success', translate('Rent has been added'));
    }

    public function rentEdit($id)
    {
        $page_data['rent']     = DivisionRent::findOrFail($id);
        $page_data['cities']   = City::get();
        $page_data['vehicles'] = Vehicle::with('model.brand')->get();

        return view('admin::division.manage.edit', $page_data);
    }

    public function rentUpdate(Request $request, $id)
    {
        $rent = DivisionRent::findOrFail($id);

        $validated = $request->validate([
            'city_id'     => 'required|exists:cities,id',
            'vehicle_id'  => 'required|exists:vehicles,id',
            'drop_price'  => 'required|integer',
            'round_price' => 'required|integer',
        ]);

        $rent->update($validated);
        return redirect()->back()->with('success', translate('Rent has been updated'));
    }

    public function rentDelete($id)
    {
        $rent = DivisionRent::findOrFail($id);
        $rent->delete();

        return redirect()->back()->with('success', translate('Rent has been deleted'));
    }
}
