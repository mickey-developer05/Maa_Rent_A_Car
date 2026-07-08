<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Vehicle;
use App\Models\VehicleBrand;
use App\Models\VehicleModel;
use App\Models\VehicleRent;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index($param = null)
    {
        $page_data['brands'] = VehicleBrand::get();
        $page_data['models'] = VehicleModel::get();
        $page_data['rents']  = VehicleRent::select('period')->distinct('period')->get();

        $query = Vehicle::latest('id')->with(['model', 'model.brand']);
        if ($param) {
            $query = $query->where(function ($q) use ($param) {
                $q->whereHas('model', function ($q1) use ($param) {
                    $q1->where('slug', $param);
                })
                    ->orWhereHas('model.brand', function ($q2) use ($param) {
                        $q2->where('slug', $param);
                    });
            });
        }

        if (request()->has('rent') && ! empty(request()->query('rent')) && request()->query('rent') != 'all') {
            $rent = request()->query('rent');

            $query = $query->with('rents')
                ->whereHas('rents', function ($q) use ($rent) {
                    $q->where('period', $rent);
                });
        }

        if (request()->has('feature') && ! empty(request()->query('feature')) && request()->query('feature') != 'all') {
            $feature = request()->query('feature');
            $query   = $query->where("features->{$feature}", true);
        }

        $page_data['vehicles'] = $query->paginate(12);
        return view('website::vehicle.index', $page_data);
    }

    public function show($code)
    {
        $page_data['vehicle'] = Vehicle::where('code', $code)->first();
        if (! $page_data['vehicle']) {
            return back()->with('error', translate('Ops! Data not found.'));
        }
        $page_data['reviews'] = Review::where('vehicle_id', $page_data['vehicle']->id)->latest('id')->paginate(20);

        return view('website::vehicle.details', $page_data);
    }
}
