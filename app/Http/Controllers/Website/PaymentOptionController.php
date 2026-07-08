<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\PaymentOption;
use Illuminate\Http\Request;

class PaymentOptionController extends Controller
{
    public function index()
    {
        $page_data['payment_options'] = PaymentOption::paginate(20);
        return view('website::payment_options.index', $page_data);
    }
}
