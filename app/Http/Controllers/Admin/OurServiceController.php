<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OurService;
use App\Services\FileUploader;
use Illuminate\Http\Request;

class OurServiceController extends Controller
{
    public function index()
    {
        $page_data['services'] = OurService::latest()->paginate(10);
        return view('admin::services.index', $page_data);
    }

    public function create()
    {
        return view('admin::services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|unique:our_services,title',
            'description' => 'required|string',
            'thumbnail'   => 'required|file|mimes:jpg,png,jpeg,webp',
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = FileUploader::uploadImage($request->thumbnail, 'our_services');
        }

        OurService::create($validated);
        return back()->with('success', translate('Service has been created.'));
    }

    public function edit($id)
    {
        $page_data['service'] = OurService::findOrFail($id);
        return view('admin::services.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $service = OurService::findOrFail($id);

        $validated = $request->validate([
            'title'       => 'required|string|unique:our_services,title,' . $id,
            'description' => 'required|string',
            'thumbnail'   => 'nullable|file|mimes:jpg,png,jpeg,webp',
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = FileUploader::uploadImage($request->thumbnail, 'our_services');
            remove_file($service->thumbnail);
        }

        $service->update($validated);
        return back()->with('success', translate('Service has been updated.'));
    }

    public function delete($id)
    {
        $service = OurService::findOrFail($id);
        remove_file($service->thumbnail);
        $service->delete();

        return back()->with('success', translate('Service has been deleted.'));
    }
}
