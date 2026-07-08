<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\VehicleRent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class VehicleRentController extends Controller
{
    public function index()
    {
        $page_data['vehicles'] = Vehicle::with(['model', 'model.brand'])
            ->whereHas('rents', function ($query) {
                $query->whereNotNull('vehicle_id');
            })
            ->paginate(12);
        return view('admin::rent.index', $page_data);
    }

    public function create()
    {
        $page_data['vehicles'] = Vehicle::with('model.brand')->get();
        return view('admin::rent.create', $page_data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|numeric',
            'period'     => 'required|string|max:255',
            'rent'       => 'required|numeric',
        ]);

        $query = VehicleRent::where('vehicle_id', $request->vehicle_id)
            ->where('period', $request->period)->exists();

        if ($query) {
            return back()->with('error', translate('Selected vehicle already has this period.'));
        }

        $data['vehicle_id'] = htmlspecialchars($request->vehicle_id);
        $data['period']     = htmlspecialchars($request->period);
        $data['slug']       = Str::slug($data['period']);
        $data['rent']       = htmlspecialchars($request->rent);

        VehicleRent::create($data);
        return back()->with('success', translate('Rent has been added.'));
    }

    public function edit($id)
    {
        $page_data['rent']     = VehicleRent::findOrFail($id);
        $page_data['vehicles'] = Vehicle::with('model.brand')->get();
        return view('admin::rent.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $rent = VehicleRent::findOrFail($id);
        $request->validate([
            'vehicle_id' => 'required|numeric',
            'period'     => 'required|string|max:255',
            'rent'       => 'required|numeric',
        ]);

        $query = VehicleRent::where('vehicle_id', $request->vehicle_id)
            ->where('id', $id)->where('period', $request->period)->exists();

        if ($query) {
            return back()->with('error', translate('Selected vehicle already has this period.'));
        }

        $data['vehicle_id'] = htmlspecialchars($request->vehicle_id);
        $data['period']     = htmlspecialchars($request->period);
        $data['slug']       = Str::slug($request->period);
        $data['rent']       = htmlspecialchars($request->rent);

        $rent->update($data);

        return back()->with('success', translate('Rent has been updated.'));
    }

    public function delete($id)
    {
        $rent = VehicleRent::findOrFail($id);
        $rent->delete();

        return back()->with('success', translate('Rent has been deleted.'));
    }
}
