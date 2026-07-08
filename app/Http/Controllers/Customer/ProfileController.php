<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\FileUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function index()
    {
        return view('customer::profile.index');
    }

    public function update(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email,' . auth()->user()->id,
            'dob'            => 'nullable|string',
            'phone'          => 'nullable|string',
            'address'        => 'nullable|string',
            'nid_front'      => 'nullable|file|mimes:jpeg,png,jpg,pdf',
            'nid_back'       => 'nullable|file|mimes:jpeg,png,jpg,pdf',
            'passport_front' => 'nullable|file|mimes:jpeg,png,jpg,pdf',
            'passport_back'  => 'nullable|file|mimes:jpeg,png,jpg,pdf',
            'driving_front'  => 'nullable|file|mimes:jpeg,png,jpg,pdf',
            'driving_back'   => 'nullable|file|mimes:jpeg,png,jpg,pdf',
            'photo'          => 'nullable|file|mimes:jpeg,png,jpg',
        ]);

        $data['name']    = htmlspecialchars($request->name);
        $data['email']   = htmlspecialchars($request->email);
        $data['dob']     = date('Y-m-d', strtotime($request->dob));
        $data['phone']   = htmlspecialchars($request->phone);
        $data['address'] = htmlspecialchars($request->address);

        if ($request->has('nid_front')) {
            $data['nid']['front'] = FileUploader::uploadImage($request->nid_front, 'users/nid_front');
        }

        if ($request->has('nid_back')) {
            $data['nid']['back'] = FileUploader::uploadImage($request->nid_back, 'users/nid_back');
        }

        if ($request->has('passport_front')) {
            $data['passport']['front'] = FileUploader::uploadImage($request->passport_front, 'users/passport_front');
        }

        if ($request->has('passport_back')) {
            $data['passport']['back'] = FileUploader::uploadImage($request->passport_back, 'users/passport_back');
        }

        if ($request->has('driving_front')) {
            $data['license']['front'] = FileUploader::uploadImage($request->driving_front, 'users/license_front');
        }

        if ($request->has('driving_back')) {
            $data['license']['back'] = FileUploader::uploadImage($request->driving_back, 'users/license_back');
        }

        if ($request->has('photo')) {
            $data['photo'] = FileUploader::uploadImage($request->photo, 'users/photo');
        }

        User::find(auth()->user()->id)->update($data);
        return back()->with('success', translate('Profile info has been updated.'));
    }
}
