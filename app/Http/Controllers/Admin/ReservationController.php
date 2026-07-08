<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ReservationMail;
use App\Models\Booking;
use App\Models\DestinationRent;
use App\Models\Driver;
use App\Models\Expense;
use App\Models\Reservation;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ReservationController extends Controller
{
    public function index()
    {
        $request = request();

        $query = Booking::with(['vehicle.model.brand', 'expenses', 'driver'])
            ->latest('id');

        $statusMap = [
            'pending'  => 0,
            'on-trip'  => 1,
            'complete' => 2,
        ];

        if ($request->filled('status') && isset($statusMap[$request->status])) {
            $query->where('status', $statusMap[$request->status]);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%")
                    ->orWhere('agent_name', 'like', "%{$search}%")
                    ->orWhere('agent_phone', 'like', "%{$search}%")
                    ->orWhere('vendor_name', 'like', "%{$search}%")
                    ->orWhere('vendor_driver_number', 'like', "%{$search}%")
                    ->orWhere('pickup_location', 'like', "%{$search}%")
                    ->orWhere('drop_location', 'like', "%{$search}%")

                    ->orWhereHas('driver', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })

                    ->orWhereHas('vehicle.model', function ($q) use ($search) {
                        $q->where('title', 'like', "%{$search}%")
                            ->orWhere('slug', 'like', "%{$search}%")
                            ->orWhereHas('brand', function ($q) use ($search) {
                                $q->where('title', 'like', "%{$search}%");
                            });
                    });
            });
        }

        $startDate = null;
        $endDate   = null;

        if ($request->filled('date')) {
            $range = explode(' - ', $request->date);

            if (count($range) === 2) {
                try {
                    $startDate = \Carbon\Carbon::parse($range[0])->startOfDay();
                    $endDate   = \Carbon\Carbon::parse($range[1])->endOfDay();
                } catch (\Exception $e) {
                    return redirect()
                        ->route('admin.vehicle.reservations')
                        ->with('error', 'Invalid date format.');
                }
            }
        }

        $reservations = $query
            ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('booking_date', [$startDate, $endDate]);
            })
            ->paginate(20)
            ->withQueryString();

        return view('admin::reservations.index', [
            's_date'       => $startDate,
            'e_date'       => $endDate,
            'reservations' => $reservations,
        ]);
    }

    public function preview($id)
    {
        $page_data['reservation'] = Reservation::findOrFail($id);
        $page_data['vehicles']    = Vehicle::get();

        return view('admin::reservations.preview', $page_data);
    }

    // public function update(Request $request, $id)
    // {
    //     $request->validate([
    //         'vehicle_id'                 => 'required|numeric',
    //         'rent_id'                    => 'required|numeric',
    //         'pick_up_location'           => 'required|string',
    //         'drop_off_location'          => 'required|string',
    //         'pick_up_time'               => 'required|date',
    //         'borrowed_from'              => 'nullable|string',
    //         'borrowed_car_license_plate' => 'nullable|string',
    //     ]);

    //     $reservation = Reservation::findOrFail($id);

    //     $data['pick_up_location']           = htmlspecialchars($request->pick_up_location);
    //     $data['drop_off_location']          = htmlspecialchars($request->drop_off_location);
    //     $data['pick_up_time']               = htmlspecialchars($request->pick_up_time);
    //     $data['vehicle_id']                 = htmlspecialchars($request->vehicle_id);
    //     $data['rent_id']                    = htmlspecialchars($request->rent_id);
    //     $data['borrowed_from']              = htmlspecialchars($request->borrowed_from);
    //     $data['borrowed_car_license_plate'] = htmlspecialchars($request->borrowed_car_license_plate);

    //     $reservation->update($data);
    //     return back()->with('success', translate('Customer reservation has been updated.'));
    // }

    // public function confirm($id)
    // {
    //     $reservation = Reservation::findOrFail($id);

    //     if ($reservation->needs_borrowing && (! $reservation->borrowed_from || ! $reservation->borrowed_car_license_plate)) {
    //         return to_route('admin.vehicle.reservations.preview', $reservation->id)->with('error', translate('No car available. Please fill up the borrowing info to proceed.'));
    //     }

    //     if (! $reservation->vehicle_id) {
    //         return to_route('admin.vehicle.reservations.preview', $reservation->id)->with('error', translate('Please select a vehicle to proceed.'));
    //     }

    //     if (! $reservation->rent_id) {
    //         return to_route('admin.vehicle.reservations.preview', $reservation->id)->with('error', translate('Please select a vehicle rent to proceed.'));
    //     }

    //     if ($reservation->status == 1 && (request()->has('trip') && request()->query('trip') == 'finish')) {
    //         $reservation->update(['status' => 2]);
    //         return back()->with('success', translate('Trip complete. Vehicle is available to users.'));
    //     }

    //     if (! $reservation->status) {
    //         $reservation->update(['status' => 1]);

    //         // send reservation acceptance mail
    //         Mail::to($reservation->user->email)->send(new ReservationMail($reservation->first()));

    //         return back()->with('success', translate('The reservation has been confirmed.'));
    //     }

    //     return back();
    // }

    public function create()
    {
        $page_data['vehicles'] = Vehicle::with(['model', 'model.brand'])->orderByDesc('id')->get();
        $page_data['drivers']  = Driver::orderByDesc('id')->get();

        return view('admin::reservations.create', $page_data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_date'         => 'required|date',
            'status'               => 'required|string|in:pending,confirmed,ongoing,completed,cancelled',
            'vehicle_id'           => 'required|exists:vehicles,id',
            'driver_id'            => 'required|exists:drivers,id',

            'customer_name'        => 'required|string|max:255',
            'customer_phone'       => 'required|string|max:20',
            'customer_email'       => 'nullable|email|max:255',
            'customer_address'     => 'nullable|string|max:500',

            'trip_rent'            => 'required|numeric|min:0',
            'payment_status'       => 'required|string|in:unpaid,partial,paid',
            'payment_method'       => 'required|string|in:cash,card,bkash,nagad,rocket,others',

            'has_agent_commission' => 'nullable|boolean',
            'agent_name'           => 'nullable|string|max:255',
            'agent_phone'          => 'nullable|string|max:20',
            'agent_commission'     => 'nullable|numeric|min:0',

            'has_vendor_shared'    => 'nullable|boolean',
            'vendor_name'          => 'nullable|string|max:255',
            'vendor_vehicle_info'  => 'nullable|string',
            'vendor_number_plate'  => 'nullable|string',
            'vendor_driver_number' => 'nullable|string',
            'vendor_cost'          => 'nullable|numeric|min:0',

            'pickup_location'      => 'required|string',
            'pickup_time'          => 'required|date',
            'drop_location'        => 'required|string',
            'drop_time'            => 'nullable|date|after_or_equal:pickup_time',
            'trip_notes'           => 'nullable|string',
        ]);

        $validated['booking_id'] = generateBookingNumber($validated['pickup_location'], $validated['drop_location']);

        $booking = Booking::create($validated);
        return to_route('admin.reservations.edit', $booking->id)->with('success', translate('New booking has been added successfully.'));
    }

    public function edit($id)
    {
        $page_data['booking']  = Booking::with('expenses')->findOrFail($id);
        $page_data['vehicles'] = Vehicle::with(['model', 'model.brand'])->orderByDesc('id')->get();
        $page_data['drivers']  = Driver::orderByDesc('id')->get();

        return view('admin::reservations.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $validated = $request->validate([
            'status'               => 'nullable|string|in:pending,confirmed,ongoing,completed,cancelled',
            'vehicle_id'           => 'required|exists:vehicles,id',
            'driver_id'            => 'required|exists:drivers,id',

            'customer_name'        => 'required|string|max:255',
            'customer_phone'       => 'required|string|max:20',
            'customer_email'       => 'nullable|email|max:255',
            'customer_address'     => 'nullable|string|max:500',

            'trip_rent'            => 'required|numeric|min:0',
            'payment_status'       => 'nullable|string|in:unpaid,partial,paid',
            'payment_method'       => 'nullable|string|in:cash,card,bkash,nagad,rocket,others',

            'has_agent_commission' => 'nullable|boolean',
            'agent_name'           => 'nullable|required_if:has_agent_commission,1|string|max:255',
            'agent_phone'          => 'nullable|required_if:has_agent_commission,1|string|max:20',
            'agent_commission'     => 'nullable|required_if:has_agent_commission,1|numeric|min:0',

            'has_vendor_shared'    => 'nullable|boolean',
            'vendor_name'          => 'nullable|required_if:has_vendor_shared,1|string|max:255',
            'vendor_vehicle_info'  => 'nullable|string',
            'vendor_number_plate'  => 'nullable|required_if:has_vendor_shared,1|string',
            'vendor_driver_number' => 'nullable|required_if:has_vendor_shared,1|string',
            'vendor_cost'          => 'nullable|required_if:has_vendor_shared,1|numeric|min:0',

            'pickup_location'      => 'required|string',
            'pickup_time'          => 'required|date',
            'drop_location'        => 'required|string',
            'drop_time'            => 'nullable|date|after_or_equal:pickup_time',
            'trip_notes'           => 'nullable|string',
        ]);

        $validated['booking_date']   = $validated['booking_date'] ?: now();
        $validated['status']         = $validated['status'] ?: 'pending';
        $validated['payment_status'] = $validated['payment_status'] ?: ($validated['trip_rent'] ? 'paid' : 'unpaid');
        $validated['payment_method'] = $validated['payment_method'] ?: 'cash';

        try {
            DB::transaction(function () use ($booking, $validated) {
                $booking->update($validated);

                $expenseFields = [
                    'agent_commission' => 'Agent Commission',
                    'vendor_cost'      => 'Vendor Cost',
                ];

                foreach ($expenseFields as $field => $title) {
                    if (isset($validated[$field])) {
                        Expense::updateOrCreate(
                            ['booking_id' => $booking->id, 'title' => $title],
                            ['amount' => $validated[$field], 'date' => $booking->booking_date?->format('Y-m-d')]
                        );
                    }
                }
            });

            return redirect()->back()->with('success', translate('Booking data has been updated successfully.'));

        } catch (Throwable $e) {
            return redirect()->back()->with('error', translate('Unable to update reservation info.'));
        }
    }

    public function fetchRent(Request $request)
    {
        $validated = $request->validate([
            'pickup_location' => 'required|string|exists:cities,title',
            'drop_location'   => 'required|string|exists:cities,title',
        ]);

        $pickup = $validated['pickup_location'];
        $drop   = $validated['drop_location'];

        $rent = DestinationRent::query()
            ->where(fn($q) => $q
                    ->whereHas('fromLocation', fn($q) => $q->where('title', $pickup))
                    ->whereHas('toLocation', fn($q) => $q->where('title', $drop))
            )
            ->orWhere(fn($q) => $q
                    ->whereHas('fromLocation', fn($q) => $q->where('title', $drop))
                    ->whereHas('toLocation', fn($q) => $q->where('title', $pickup))
            )
            ->value('rent');

        return response()->json([
            'status' => (bool) $rent,
            'rent'   => $rent ?? 0,
        ]);
    }

    public function delete($id)
    {
        $reservation = Booking::with('expenses')->findOrFail($id);
        try {
            DB::transaction(function () use ($reservation) {
                $reservation->expenses()->delete();
                $reservation->delete();
            });

            return redirect()->back()->with('success', translate('Booking has been deleted.'));
        } catch (Throwable $e) {

            return redirect()->back()->with('success', translate('Failed to delete reservation. Try again.'));
        }
    }
}
