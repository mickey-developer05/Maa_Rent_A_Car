<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReservationController extends Controller
{
    public function index()
    {
        $query = Reservation::where('user_id', auth()->user()->id)->latest('id');

        if (request()->query('status') == 'pending') {
            $query = $query->where('status', 0);
        } elseif (request()->query('status') == 'on-trip') {
            $query = $query->where('status', 1);
        } elseif (request()->query('status') == 'complete') {
            $query = $query->where('status', 2);
        }

        $s_date = date('Y-m-d H:i:s', strtotime('first day of this month'));
        $e_date = date('Y-m-d 23:59:59', strtotime('last day of this month'));

        if (request()->has('date') && ! empty(request()->query('date'))) {
            $range     = request()->query('date');
            $range_arr = explode(' - ', $range);

            if (count($range_arr) != 2) {
                return to_route('admin.reservations')->with('error', 'Something went wrong. Enter full dates.');
            }

            $s_date = date('Y-m-d H:i:s', strtotime($range_arr[0]));
            $e_date = date('Y-m-d 23:59:59', strtotime($range_arr[1]));
        }

        $page_data['s_date']       = $s_date;
        $page_data['e_date']       = $e_date;
        $page_data['reservations'] = $query->whereBetween('created_at', [$s_date, $e_date])->paginate(20);

        return view('customer::reservations.index', $page_data);
    }
    // public function store(Request $request)
    // {
    //     // check customer info
    //     $customer = auth()->user();
    //     if (! $customer->phone) {
    //         return to_route('customer.profile')->with('error', translate('Please provide a phone number.'));
    //     } elseif (! ($customer->nid || $customer->passport || $customer->license)) {
    //         return to_route('customer.profile')->with('error', translate('Please provide at least one of national identity card, passport, or driving license.'));
    //     }

    //     $vehicle          = Vehicle::find($request->vehicle_id);
    //     $similar_vehicles = Vehicle::where('model_id', $vehicle->model_id)->where('year', $vehicle->year)->pluck('id')->toArray();

    //     $needs_to_borrow    = 1;
    //     $data['vehicle_id'] = htmlspecialchars($request->vehicle_id);

    //     foreach ($similar_vehicles as $item) {
    //         if (! Reservation::where('vehicle_id', $item)->whereIn('status', [0, 1])->exists()) {
    //             $needs_to_borrow    = 0;
    //             $data['vehicle_id'] = $item;
    //             break;
    //         }
    //     }

    //     // check padding reservation
    //     if (Reservation::where('user_id', $customer->id)->where('status', 0)->count() > 4) {
    //         return back()->with('error', translate('Please wait. You have previous reservations in pending. Our agent will contact you shortly.'));
    //     }

    //     $request->validate([
    //         'pick_up_location'  => 'required|string',
    //         'drop_off_location' => 'required|string',
    //         'pick_up_time'      => 'required|date',
    //     ]);

    //     $data['pick_up_location']  = htmlspecialchars($request->pick_up_location);
    //     $data['drop_off_location'] = htmlspecialchars($request->drop_off_location);
    //     $data['pick_up_time']      = htmlspecialchars($request->pick_up_time);
    //     $data['user_id']           = $customer->id;
    //     $data['rent_id']           = htmlspecialchars($request->rent_id);
    //     $data['needs_borrowing']   = $needs_to_borrow;

    //     Reservation::create($data);
    //     return to_route('vehicle.reservations')->with('success', translate('Your reservation is being processed. Our agent will contact you shortly.'));
    // }

    public function store(Request $request)
    {
        dd($request->all());
    }
}
