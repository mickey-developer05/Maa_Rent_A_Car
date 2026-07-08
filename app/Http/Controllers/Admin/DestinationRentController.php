<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\DestinationRent;
use Illuminate\Http\Request;

class DestinationRentController extends Controller
{
    public function index()
    {
        $page_data['rents'] = DestinationRent::with(['fromLocation', 'toLocation'])->paginate(20);
        return view('admin::destination-rents.index', $page_data);
    }

    public function create()
    {
        $page_data['cities'] = City::get();
        return view('admin::destination-rents.create', $page_data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'from' => 'required|integer|exists:cities,id',
            'to'   => 'required|integer|exists:cities,id',
            'rent' => 'required|integer|min:1',
        ]);

        $rentExists = DestinationRent::query()
            ->where(function ($fromTo) use ($validated) {
                $fromTo->where('from', $validated['from'])->where('to', $validated['to']);
            })
            ->orWhere(function ($toFrom) use ($validated) {
                $toFrom->where('from', $validated['to'])->where('to', $validated['from']);
            })
            ->exists();

        if ($rentExists) {
            return redirect()->back()->with('error', translate('Rent already exists.'));
        }

        DestinationRent::create($validated);
        return redirect()->back()->with('success', translate('New rent has been added successfully.'));
    }

    public function edit($id)
    {
        $page_data['rent']   = DestinationRent::findOrFail($id);
        $page_data['cities'] = City::get();

        return view('admin::destination-rents.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $rent = DestinationRent::findOrFail($id);

        $validated = $request->validate([
            'from' => 'required|integer|exists:cities,id',
            'to'   => 'required|integer|exists:cities,id',
            'rent' => 'required|integer|min:1',
        ]);

        $rentExists = DestinationRent::query()
            ->whereNot('id', $id)
            ->where(function ($fromTo) use ($validated) {
                $fromTo->where('from', $validated['from'])->where('to', $validated['to']);
            })
            ->orWhere(function ($toFrom) use ($validated) {
                $toFrom->where('from', $validated['to'])->where('to', $validated['from']);
            })
            ->exists();

        if ($rentExists) {
            return redirect()->back()->with('error', translate('Rent already exists.'));
        }

        $rent->update($validated);
        return redirect()->back()->with('success', translate('Rent has been updated successfully.'));
    }

    public function delete($id)
    {
        $rent = DestinationRent::findOrFail($id);
        $rent->delete();

        return redirect()->back()->with('success', translate('Rent has been deleted.'));
    }
}
