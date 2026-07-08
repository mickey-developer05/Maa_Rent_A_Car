<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Division;
use Illuminate\Http\Request;

class DivisionalRentController extends Controller
{
    public function index($slug)
    {
        $page_data['division'] = Division::with('rents')->where('slug', $slug)->firstOrFail();
        return view('website::divisional_rent.index', $page_data);
    }
}
