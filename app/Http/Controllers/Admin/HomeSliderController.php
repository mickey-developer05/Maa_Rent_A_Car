<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeSlider;
use App\Models\PaymentOption;
use App\Services\FileUploader;
use Illuminate\Http\Request;

class HomeSliderController extends Controller
{
    public function index()
    {
        $page_data['sliders'] = HomeSlider::paginate(20);
        return view('admin::home_sliders.index', $page_data);
    }

    public function create()
    {
        return view('admin::home_sliders.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'img'   => 'required|file|mimes:jpg,png,jpeg,webp',
        ]);

        $data['title'] = htmlspecialchars($request->title);
        $data['img']   = FileUploader::uploadImage($request->img, "home_slider", 1920, 1080);

        HomeSlider::create($data);
        return to_route('admin.home.sliders')->with('success', translate('Slider has been added.'));
    }

    public function edit($id)
    {
        $page_data['slider'] = HomeSlider::findOrFail($id);
        return view('admin::home_sliders.edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'img'   => 'required|file|mimes:jpg,png,jpeg,webp',
        ]);

        $slider = HomeSLider::findOrFail($id);

        $data['title'] = htmlspecialchars($request->title);

        if ($request->img) {
            $data['img'] = FileUploader::uploadImage($request->img, "home_slider", 1920, 1080);
            remove_file($slider->img);
        }

        $slider->update($data);
        return to_route('admin.home.sliders')->with('success', translate('Slider has been updated.'));
    }

    public function delete($id)
    {
        $slider = HomeSlider::findOrFail($id);
        remove_file($slider->img);

        $slider->delete();
        return back()->with('success', translate('Slider has been deleted.'));
    }
}
