<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\VehicleModel;
use App\Services\FileUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VehicleController extends Controller
{
    public function index()
    {
        $page_data['vehicles'] = Vehicle::with(['model', 'model.brand'])->paginate(20);
        return view('admin::vehicle.index', $page_data);
    }

    public function create()
    {
        $page_data['models'] = VehicleModel::get();
        return view('admin::vehicle.create', $page_data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'model_id'         => 'required|integer|exists:vehicle_models,id',
            'year'             => 'required|integer|min:1900|max:' . now()->year,
            'seating_capacity' => 'required|integer|min:1',
            'license_plate'    => 'required|string|unique:vehicles,license_plate',
            'chassis_number'   => 'required|string|unique:vehicles,chassis_number',
            'transmission'     => 'nullable|in:auto,manual,both',
            'fuel'             => 'nullable|in:cng,lpg,petrol,diesel,octane',
            'thumbnail'        => 'nullable|file|mimes:jpg,png,jpeg,webp',
            'features'         => 'nullable|array',
            'gallery'          => 'nullable|array',
            'gallery.*'        => 'file|mimes:jpg,png,jpeg,webp',
            'description'      => 'nullable|string',
        ]);

        $validated['code']     = Str::random(20);
        $validated['features'] = collect($request->input('features', []))
            ->mapWithKeys(fn($item) => [$item => true])
            ->sortKeys()
            ->all();

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = FileUploader::uploadImage($request->file('thumbnail'), 'vehicle/thumbnail');
        }

        $validated['gallery'] = collect($request->file('gallery', []))
            ->map(fn($img) => FileUploader::uploadImage($img, 'vehicle/gallery'))
            ->values()
            ->all();

        Vehicle::create($validated);

        return redirect()->back()->with('success', translate('Vehicle has been added.'));
    }

    public function edit($code)
    {
        $page_data['models']  = VehicleModel::get();
        $page_data['vehicle'] = Vehicle::where('code', $code)->first();

        return view('admin::vehicle.edit', $page_data);
    }

    public function delete_thumbnail(Request $request)
    {
        $vehicle = Vehicle::where('code', $request->vehicle)->whereJsonContains('gallery', $request->img)->first();

        if (! $vehicle) {
            return response()->json([
                'error' => translate('Ops! Data not found.'),
            ]);
        }

        $gallery = $vehicle->gallery;
        $index   = array_search($request->img, $gallery);
        if ($index !== false) {
            unset($gallery[$index]);
        }
        $gallery = array_values($gallery);

        remove_file($request->img);

        $vehicle->update(['gallery' => $gallery]);
        return response()->json([
            'success' => translate('Gallery image has been removed.'),
        ]);
    }

    public function update(Request $request, $code)
    {
        $vehicle = Vehicle::where('code', $code)->firstOrFail();

        $validated = $request->validate([
            'model_id'         => 'required|integer|exists:vehicle_models,id',
            'year'             => 'required|integer|min:1900|max:' . now()->year,
            'seating_capacity' => 'required|integer|min:1',
            'license_plate'    => 'required|string|unique:vehicles,license_plate,' . $vehicle->id,
            'chassis_number'   => 'required|string|unique:vehicles,chassis_number,' . $vehicle->id,
            'transmission'     => 'nullable|in:auto,manual,both',
            'fuel'             => 'nullable|in:cng,lpg,petrol,diesel,octane',
            'thumbnail'        => 'nullable|file|mimes:jpg,png,jpeg,webp',
            'features'         => 'nullable|array',
            'gallery'          => 'nullable|array',
            'gallery.*'        => 'file|mimes:jpg,png,jpeg,webp',
            'description'      => 'nullable|string',
        ]);

        $validated['features'] = collect($request->input('features', []))
            ->mapWithKeys(fn($item) => [$item => true])
            ->sortKeys()
            ->all();

        if ($request->hasFile('thumbnail')) {
            remove_file($vehicle->thumbnail);
            $validated['thumbnail'] = FileUploader::uploadImage($request->file('thumbnail'), 'vehicle/thumbnail');
        }

        if ($request->hasFile('gallery')) {
            $validated['gallery'] = collect($vehicle->gallery ?? [])
                ->merge(
                    collect($request->file('gallery'))
                        ->map(fn($img) => FileUploader::uploadImage($img, 'vehicle/gallery'))
                        ->all()
                )
                ->values()
                ->all();
        }

        $vehicle->update($validated);

        return redirect()->back()->with('success', translate('Vehicle has been updated.'));
    }

    public function delete($code)
    {
        $vehicle = Vehicle::where('code', $code)->first();

        remove_file($vehicle->thumbnail);
        foreach ($vehicle->gallery as $img) {
            remove_file($img);
        }
        $vehicle->delete();

        return back()->with('success', translate('Vehicle has been deleted.'));
    }

    public function delete_gallery($id, $key)
    {
        $vehicle = Vehicle::findOrFail($id);

        $gallery = $vehicle->gallery ?? [];

        if (! array_key_exists($key, $gallery)) {
            return back()->with(
                'error',
                translate('Gallery image not found.')
            );
        }

        remove_file($gallery[$key]);

        unset($gallery[$key]);

        $vehicle->update([
            'gallery' => array_values($gallery),
        ]);

        return back()->with(
            'success',
            translate('Gallery image has been removed.')
        );
    }
}
