<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentOption;
use App\Services\FileUploader;
use Illuminate\Http\Request;

class PaymentOptionController extends Controller
{
    public function index()
    {
        $page_data['payment_options'] = PaymentOption::paginate(20);
        return view('admin::payment_options.index', $page_data);
    }

    public function create()
    {
        return view('admin::payment_options.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'info'          => 'required|string|max:255',
            'optional_info' => 'nullable|string|max:255',
            'banner'        => 'required|file|mimes:jpg,png,jpeg,webp',
        ]);

        $data['title']         = htmlspecialchars($request->title);
        $data['info']          = htmlspecialchars($request->info);
        $data['optional_info'] = htmlspecialchars($request->optional_info);
        $data['banner']        = FileUploader::uploadImage($request->banner, "payment_options");

        PaymentOption::create($data);
        return to_route('admin.payment.options')->with('success', translate('Payment option has been added.'));
    }

    public function edit($id)
    {
        $page_data['payment_option'] = PaymentOption::findOrFail($id);
        return view('admin::payment_options.edit', $page_data);
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'title'         => 'required|string|max:255|unique:payment_options,title,' . $id,
            'info'          => 'required|string|max:255',
            'optional_info' => 'nullable|string|max:255',
            'banner'        => 'nullable|file|mimes:jpg,png,jpeg,webp',
        ]);

        $payment_option = PaymentOption::findOrFail($id);

        $data['title']         = htmlspecialchars($request->title);
        $data['info']          = htmlspecialchars($request->info);
        $data['optional_info'] = htmlspecialchars($request->optional_info);

        if ($request->banner) {
            $data['banner'] = FileUploader::uploadImage($request->banner, "payment_options");
            remove_file($payment_option->banner);
        }

        $payment_option->update($data);
        return to_route('admin.payment.options')->with('success', translate('Payment option has been updated.'));
    }

    public function delete($id)
    {
        $payment_option = PaymentOption::findOrFail($id);
        remove_file($payment_option->thumbnail);

        $payment_option->delete();
        return back()->with('success', translate('Payment option has been deleted.'));
    }
}
