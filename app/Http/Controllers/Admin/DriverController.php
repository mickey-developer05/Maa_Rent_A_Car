<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Services\FileUploader;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        $page_data['drivers'] = Driver::latest()->paginate(10);
        return view('admin::drivers.index', $page_data);
    }

    public function create()
    {
        return view('admin::drivers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'phone'           => 'required|string|min:11|max:11|unique:drivers,phone',
            'email'           => 'nullable|email|max:255|unique:drivers,email',
            'address'         => 'nullable|string|max:255',
            'gender'          => 'nullable|in:male,female,other',
            'nid'             => 'required|file|mimes:jpg,png,jpeg,webp|max:5120',
            'driving_license' => 'required|file|mimes:jpg,png,jpeg,webp|max:5120',
            'photo'           => 'nullable|file|mimes:jpg,png,jpeg,webp|max:5120',
        ]);

        foreach (['nid', 'driving_license', 'photo'] as $file) {
            if ($request->hasFile($file)) {
                $validated[$file] = FileUploader::uploadImage($request->{$file}, "drivers/{$file}");
            }
        }

        Driver::create($validated);

        return redirect()->back()->with('success', translate('Driver created successfully'));
    }

    public function edit($id)
    {
        $page_data['driver'] = Driver::findOrFail($id);
        return view('admin::drivers.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $driver = Driver::findOrFail($id);

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'phone'           => 'required|string|min:11|max:11|unique:drivers,phone,' . $id,
            'email'           => 'nullable|email|max:255|unique:drivers,email,' . $id,
            'address'         => 'nullable|string|max:255',
            'gender'          => 'nullable|in:male,female,other',
            'nid'             => 'required|file|mimes:jpg,png,jpeg,webp|max:5120',
            'driving_license' => 'required|file|mimes:jpg,png,jpeg,webp|max:5120',
            'photo'           => 'nullable|file|mimes:jpg,png,jpeg,webp|max:5120',
        ]);

        foreach (['nid', 'driving_license', 'photo'] as $file) {
            if ($request->hasFile($file)) {
                $validated[$file] = FileUploader::uploadImage($request->{$file}, "drivers/{$file}");
                remove_file($driver->{$file});
            }
        }

        $driver->update($validated);
        return redirect()->back()->with('success', translate('Driver updated successfully'));
    }

    public function delete($id)
    {
        $driver = Driver::findOrFail($id);

        foreach (['nid', 'driving_license', 'photo'] as $file) {
            remove_file($driver->{$file});
        }

        $driver->delete();

        return redirect()->back()->with('success', translate('Driver deleted successfully'));
    }
}
