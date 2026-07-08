<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Setting;
use App\Services\FileUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        $page_data['settings'] = Setting::pluck('value', 'type')->toArray();
        return view('admin::settings.index', $page_data);
    }

    public function update(Request $request)
    {
        $data = $rules = [];

        $config_path = config_path('system_config.json');

        if (! File::exists($config_path)) {
            File::put($config_path, json_encode([], JSON_PRETTY_PRINT));
        }

        if (request()->query('type') == 'basic') {

            $request->validate([
                'system_title' => 'required|string|max:255',
                'system_email' => 'required|string|max:255',
                'system_phone' => 'required|string|max:255',
                'map_api'      => 'required|string|max:255',
            ]);

            $data['system_title'] = htmlspecialchars($request->system_title);
            $data['system_email'] = htmlspecialchars($request->system_email);
            $data['system_phone'] = htmlspecialchars($request->system_phone);
            $data['facebook']     = htmlspecialchars($request->facebook);
            $data['whatsapp']     = htmlspecialchars($request->whatsapp);
            $data['linkedin']     = htmlspecialchars($request->linkedin);
            $data['twitter']      = htmlspecialchars($request->twitter);
            $data['instagram']    = htmlspecialchars($request->instagram);
            $data['map_api']      = htmlspecialchars($request->map_api);
            $data['slogan']       = htmlspecialchars($request->slogan);

            $config                 = File::exists($config_path) ? json_decode(File::get($config_path), true) : [];
            $config['system_title'] = $data['system_title'] ?? $config['system_title'];

            File::put($config_path, json_encode($config, JSON_PRETTY_PRINT));

        } elseif (request()->query('type') == 'owner_info') {

            $request->validate([
                'owner_one_photo' => 'nullable|file|mimes:jpg,png,jpeg,webp,svg',
                'owner_one_info'  => 'nullable|string|max:255',
                'owner_two_photo' => 'nullable|file|mimes:jpg,png,jpeg,webp,svg',
                'owner_two_info'  => 'nullable|string|max:255',
            ]);

            if ($request->hasFile('owner_one_photo')) {
                $data['owner_one_photo'] = FileUploader::uploadImage($request->owner_one_photo, "system/owner");
                remove_file(Setting::where('type', 'owner_one_photo')->value('value'));
            }
            $data['owner_one_info'] = htmlspecialchars($request->owner_one_info);

            if ($request->hasFile('owner_two_photo')) {
                $data['owner_two_photo'] = FileUploader::uploadImage($request->owner_two_photo, "system/owner");
                remove_file(Setting::where('type', 'owner_two_photo')->value('value'));
            }
            $data['owner_two_info'] = htmlspecialchars($request->owner_two_info);

        } elseif (request()->query('type') == 'logo') {

            $request->validate([
                'logo'    => 'nullable|file|mimes:jpg,png,jpeg,webp,svg',
                'favicon' => 'nullable|file|mimes:jpg,png,jpeg,webp,svg',
            ]);

            if ($request->hasFile('logo')) {
                $data['logo'] = FileUploader::uploadImage($request->logo, "system/logo");
                remove_file(Setting::where('type', 'logo')->value('value'));
            }

            if ($request->hasFile('favicon')) {
                $data['favicon'] = FileUploader::uploadImage($request->favicon, "system/favicon");
                remove_file(Setting::where('type', 'favicon')->value('value'));
            }

        } elseif (request()->query('type') == 'website') {
            $request->validate([
                'about_us'             => 'required|string',
                'privacy_policy'       => 'required|string',
                'terms_and_conditions' => 'required|string',
            ]);

            $allowedTags = '<p><a><b><i><ul><ol><li><strong><em><h1><h2><h3><h4><h5><h6><del><a><span><img>';

            $data['about_us']             = strip_tags($request->input('about_us'), $allowedTags);
            $data['privacy_policy']       = strip_tags($request->input('privacy_policy'), $allowedTags);
            $data['terms_and_conditions'] = strip_tags($request->input('terms_and_conditions'), $allowedTags);

        } elseif (request()->query('type') == 'legal_docs') {
            if ($request->legal_docs && is_array($request->legal_docs)) {

                $previous_gallery = Setting::where('type', 'legal_docs')->value('value');
                $legal_docs       = $previous_gallery ? json_decode($previous_gallery, true) : [];

                foreach ($request->legal_docs as $img) {
                    $legal_docs[] = FileUploader::uploadImage($img, "legal_docs");
                }

                $data['legal_docs'] = json_encode($legal_docs);
            }

        } elseif (request()->query('type') == 'smtp') {
            $request->validate([
                'smtp_transport'  => 'required|string',
                'smtp_host'       => 'required|string',
                'smtp_port'       => 'required|string',
                'smtp_encryption' => 'required|string',
                'smtp_username'   => 'required|string',
                'smtp_password'   => 'required|string',
            ]);

            $config = File::exists($config_path) ? json_decode(File::get($config_path), true) : [];

            $config['smtp_transport']  = $data['smtp_transport']  = htmlspecialchars($request->smtp_transport);
            $config['smtp_host']       = $data['smtp_host']       = htmlspecialchars($request->smtp_host);
            $config['smtp_port']       = $data['smtp_port']       = htmlspecialchars($request->smtp_port);
            $config['smtp_encryption'] = $data['smtp_encryption'] = htmlspecialchars($request->smtp_encryption);
            $config['smtp_username']   = $data['smtp_username']   = htmlspecialchars($request->smtp_username);
            $config['smtp_password']   = $data['smtp_password']   = htmlspecialchars($request->smtp_password);

            File::put($config_path, json_encode($config, JSON_PRETTY_PRINT));
        }

        foreach ($data as $type => $value) {
            Setting::where('type', $type)->update(['value' => $value]);
        }

        return back()->with('success', translate('Settings has been updated.'));
    }

    public function website_settings()
    {
        $page_data['settings'] = Setting::pluck('value', 'type')->toArray();
        return view('admin::settings.website_settings', $page_data);
    }

    public function docs_delete(Request $request)
    {
        $setting = Setting::where('type', $request->type)->first();

        $docs = $setting->value ? json_decode($setting->value, true) : [];

        if (! in_array($request->img, $docs)) {
            return response()->json([
                'error' => translate('Ops! Data not found.'),
            ]);
        }

        $gallery = $docs;
        $index   = array_search($request->img, $gallery);
        if ($index !== false) {
            unset($gallery[$index]);
        }
        $gallery = array_values($gallery);

        remove_file($request->img);

        Setting::where('type', $request->type)->update(['value' => json_encode($gallery)]);
        return response()->json([
            'success' => translate('Gallery image has been removed.'),
        ]);
    }

    public function smtp_settings()
    {
        $page_data['settings'] = Setting::pluck('value', 'type')->toArray();
        return view('admin::settings.smtp', $page_data);
    }

    public function phrases()
    {
        $page_data['phrases'] = Language::pluck('default');
        return view('admin::lang', $page_data);
    }

    public function update_language(Request $request)
    {
        if (! $request->has('translateTo')) {
            return response()->json(['status' => 'error', 'message' => 'Translation language not specified'], 400);
        }

        $translateTo = $request->translateTo;
        $phrases     = $request->phrases ?? [];

        $data = [];

        foreach ($phrases as $key => $phrase) {
            $language = Language::where('default', $key)->first();

            if ($language) {
                $language->{$translateTo} = $phrase;
                $language->save();
            }
        }

        return response()->json(['data' => $data, 'status' => 'success']);
    }

    public function about()
    {
        return view('admin::settings.about');
    }

    public function updateAbout(Request $request)
    {
        $validated = $request->validate([
            'about_title'       => 'required|string|max:255',
            'about_description' => 'required|string',
            'about_thumb'       => 'nullable|file|mimes:jpg,png,jpeg,webp,avif',
        ]);

        if ($request->hasFile('about_thumb')) {
            remove_file(Setting::where('type', 'about_thumb')->value('value'));
            $validated['about_thumb'] = FileUploader::uploadImage($request->about_thumb, "system/about");
        }

        foreach ($validated as $row => $value) {
            Setting::where('type', $row)->update(['value' => $value]);
        }

        return redirect()->back()->with('success', translate('About settings has been saved.'));
    }

}
