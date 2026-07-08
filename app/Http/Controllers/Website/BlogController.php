<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $page_data['blogs'] = Blog::latest('id')->paginate(12);
        return view('website::blog.index', $page_data);
    }

    public function show($slug)
    {
        $page_data['blog'] = Blog::where('slug', $slug)->first();
        if (! $page_data['blog']) {
            return back()->with('error', translate('Ops! Data not found.'));
        }

        $page_data['ads'] = Ad::inRandomOrder(5)->get();
        return view('website::blog.details', $page_data);
    }
}