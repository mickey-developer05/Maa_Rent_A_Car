<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index()
    {
        $page_data['destinations'] = Destination::withCount('quotations')->paginate(20);
        return view('admin::destination.index', $page_data);
    }

    public function create()
    {
        return view('admin::destination.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'location' => 'required|string|unique:destinations,location',
        ]);

        $data['location'] = htmlspecialchars($request->location);

        Destination::create($data);
        return redirect()->back()->with('success', translate('Destination has been created'));
    }

    public function edit($id)
    {
        $page_data['destination'] = Destination::findOrFail($id);
        return view('admin::destination.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'location' => 'required|string|unique:destinations,location,' . $id,
        ]);

        $destination = Destination::findOrFail($id);

        $data['location'] = htmlspecialchars($request->location);

        $destination->update($data);
        return redirect()->back()->with('success', translate('Destination has been updated'));
    }

    public function delete($id)
    {
        $destination = Destination::findOrFail($id);

        $destination->delete();
        return redirect()->back()->with('success', translate('Destination has been deleted'));
    }
}
