<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Language;
use App\Services\FileUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdController extends Controller
{
    public function index()
    {
        $page_data['ads'] = Ad::paginate(20);
        return view('admin::ad.index', $page_data);
    }

    public function create()
    {
        return view('admin::ad.create');
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => $request->title]);

        $request->validate([
            'title'       => 'required|string',
            'slug'        => 'required|string|unique:ads,slug',
            'email'       => 'nullable|email',
            'phone'       => 'nullable',
            'link'        => 'required|string',
            'thumbnail'   => 'required|file|mimes:jpg,png,jpeg,webp',
            'description' => 'nullable|string',
            'expiry'      => 'date',
        ]);

        $data['title']       = htmlspecialchars($request->title);
        $data['slug']        = Str::slug($data['title']);
        $data['email']       = htmlspecialchars($request->email);
        $data['phone']       = htmlspecialchars($request->phone);
        $data['link']        = htmlspecialchars($request->link);
        $data['description'] = htmlspecialchars($request->description);
        $data['thumbnail']   = FileUploader::uploadImage($request->thumbnail, 'ads');
        $data['expiry']      = htmlspecialchars($request->expiry);

        Ad::create($data);
        return back()->with('success', translate('Ad has been created.'));
    }

    public function edit($slug)
    {
        $page_data['ad'] = Ad::where('slug', $slug)->first();
        return view('admin::ad.edit', $page_data);
    }

    public function update(Request $request, $slug)
    {
        $ad = Ad::where('slug', $slug)->first();
        $request->merge(['slug' => $request->title]);

        $request->validate([
            'title'       => 'required|string',
            'slug'        => 'required|string|unique:ads,slug,' . $ad->id,
            'email'       => 'nullable|email',
            'phone'       => 'nullable|numeric',
            'link'        => 'required|string',
            'thumbnail'   => 'nullable|file|mimes:jpg,png,jpeg,webp',
            'description' => 'nullable|string',
            'expiry'      => 'nullable|date',
        ]);

        $data['title']       = htmlspecialchars($request->title);
        $data['slug']        = Str::slug($data['title']);
        $data['email']       = htmlspecialchars($request->email);
        $data['phone']       = htmlspecialchars($request->phone);
        $data['link']        = htmlspecialchars($request->link);
        $data['description'] = htmlspecialchars($request->description);
        $data['expiry']      = htmlspecialchars($request->expiry);

        if ($request->thumbnail) {
            $data['thumbnail'] = FileUploader::uploadImage($request->thumbnail, 'ads');
            remove_file($ad->thumbnail);
        }

        $ad->update($data);
        return back()->with('success', translate('Ad has been updated.'));
    }

    public function delete($slug)
    {
        $ad = Ad::where('slug', $slug);
        remove_file($ad->thumbnail);
        $ad->delete();

        return back()->with('success', translate('Ad has been deleted.'));
    }
}
