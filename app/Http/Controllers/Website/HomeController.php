<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\HomeSlider;
use App\Models\Review;
use App\Models\Vehicle;
use App\Services\Config;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $page_data['vehicles'] = Vehicle::latest('id')->take(15)->get();
        $page_data['reviews']  = Review::with(['vehicle', 'vehicle.model', 'vehicle.model.brand'])->inRandomOrder()->take(6)->get();
        $page_data['blogs']    = Blog::latest('id')->take(6)->get();
        $page_data['sliders']  = HomeSlider::get();

        return view('website::home.index', $page_data);
    }
}
