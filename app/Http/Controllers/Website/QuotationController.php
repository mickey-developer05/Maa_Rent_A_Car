<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    public function index(string $slug)
    {
        $quotation = Quotation::query()
            ->where('slug', $slug)
            ->with([
                'columns.children',
                'rows',
            ])
            ->firstOrFail();

        return view('website::quotation.index', compact('quotation'));
    }
}
