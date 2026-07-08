<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|numeric',
            'rating'     => 'required|numeric',
            'comment'    => 'required|string',
        ]);

        $data['user_id']    = auth()->user()->id;
        $data['vehicle_id'] = htmlspecialchars($request->vehicle_id);
        $data['rating']     = htmlspecialchars($request->rating);
        $data['comment']    = htmlspecialchars($request->comment);

        Review::create($data);
        return back()->with('success', translate('Your review has been saved.'));
    }

    public function edit($id)
    {
        $page_data['review'] = Review::findOrFail($id);
        return view('website::vehicle.reviews_edit', $page_data);
    }

    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        $request->validate([
            'vehicle_id' => 'required|numeric',
            'rating'     => 'required|numeric',
            'comment'    => 'required|string',
        ]);

        $data['vehicle_id'] = htmlspecialchars($request->vehicle_id);
        $data['rating']     = htmlspecialchars($request->rating);
        $data['comment']    = htmlspecialchars($request->comment);

        $review->update($data);
        return back()->with('success', translate('Your review has been updated.'));
    }

    public function delete($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return back()->with('success', translate('Your review has been deleted.'));
    }
}
