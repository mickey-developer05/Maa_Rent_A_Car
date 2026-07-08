<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $page_data['vehicles'] = Vehicle::get();
        return view('website::reservation.index', $page_data);
    }

    public function get_vehicles_rents(Request $request)
    {
        if ($request->has('vehicle_id')) {
            $vehicle = Vehicle::find($request->vehicle_id);

            $rents = '<option value="">' . translate('Select car rent') . '</option>';
            foreach ($vehicle->rents as $rent) {
                $rents .= "<option value=\"{$rent->id}\">{$rent->period} - " . currency($rent->rent) . "</option>";
            }

            return $rents;
        }
        return response()->json(['res' => $request->all()]);
    }

    public function make_reservation(Request $request)
    {
        $hasPendingBooking = Booking::where('customer_phone', $request->customer_phone)->where('status', 'pending')->exists();
        if ($hasPendingBooking) {
            return redirect()->back()->with('error', translate('You already have a pending booking request. Please wait for confirmation.'));
        }

        $validated = $request->validate([
            'pickup_location'  => 'required|string',
            'pickup_time'      => 'required|date',
            'drop_location'    => 'required|string',
            'drop_time'        => 'nullable|date|after_or_equal:pickup_time',
            'vehicle_id'       => 'nullable|integer|exists:vehicles,id',
            'customer_name'    => 'nullable|string',
            'customer_email'   => 'nullable|string',
            'customer_phone'   => 'required|string|regex:/^(01[3-9]\d{8})$/',
            'customer_address' => 'nullable|string',
            'purpose'          => 'nullable|string',
        ]);

        $validated['booking_id']   = generateBookingNumber($validated['pickup_location'], $validated['drop_location']);
        $validated['booking_date'] = now()->format('Y-m-d');
        $validated['status']       = 'pending';

        $booking = Booking::create($validated);
        return redirect()->back()->with('success', translate('Your reservation is being processed. Our agent will contact you shortly.'));
    }
}
