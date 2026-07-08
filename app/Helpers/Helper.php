<?php

use App\Models\Booking;
use App\Models\Language;
use App\Models\Setting;
use App\Models\VehicleRent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

if (! (function_exists('translate'))) {
    function translate($phrase)
    {
        return $phrase;

        $current_lang = session('language') ?? get_settings('language');
        $query        = Language::query();

        $translated = $query->where('default', $phrase)->value($current_lang);
        if ($translated) {
            return $translated;
        }

        $default = $query->where('default', $phrase)->value('default');
        if ($default) {
            return $default;
        }

        Language::firstOrCreate(
            ['default' => $phrase],
            ['english' => $phrase]
        );

        return $phrase;
    }

}

if (! (function_exists('get_image'))) {
    function get_image($path = null)
    {
        if (! $path) {
            return asset('global/images/placeholder/no-img.png');
        } elseif ($path == 'car') {
            return asset('global/images/placeholder/car.jpg');
        } elseif ($path == 'user') {
            return asset('global/images/placeholder/user.jpg');
        }

        $full_path = public_path($path);
        return file_exists($full_path) ? asset($path) : asset('global/images/placeholder/no-img.png');
    }
}

if (! (function_exists('get_vehicle_rent_range'))) {
    function get_vehicle_rent_range($vehicle_id)
    {
        $rent = VehicleRent::where('vehicle_id', $vehicle_id)
            ->selectRaw('min(rent) as min, max(rent) as max')
            ->first();

        return $rent ? ['min' => $rent->min, 'max' => $rent->max] : ['min' => null, 'max' => null];
    }
}

if (! function_exists('get_settings')) {
    function get_settings($type)
    {
        return Setting::where('type', $type)->value('value');
    }
}

if (! function_exists('get_languages')) {
    function get_languages()
    {
        $langs = DB::getSchemaBuilder()->getColumnListing('languages');
        $langs = array_diff($langs, ['id', 'created_at', 'updated_at']);
        return $langs;
    }
}

if (! function_exists('remove_file')) {
    function remove_file($path)
    {
        if (empty($path)) {
            return null;
        }

        $full_path = public_path($path);
        return file_exists($full_path) ? unlink($full_path) : false;
    }
}

if (! function_exists('currency')) {
    function currency($amount)
    {
        $tag = '৳';
        return "{$tag}{$amount}";
    }
}

if (! function_exists('cities')) {
    function cities()
    {
        return DB::table('cities')->pluck('title');
    }
}

if (! function_exists('generateSystemConfig')) {
    function generateSystemConfig()
    {
        $config_path = config_path('system_config.json');

        if (! File::exists($config_path)) {
            $settings = DB::table('settings')->get();
            $data     = [];
            foreach ($settings as $setting) {
                if (in_array($setting->type, ['system_title', 'smtp_transport', 'smtp_url', 'smtp_host', 'smtp_port', 'smtp_encryption', 'smtp_username', 'smtp_password'])) {
                    $data[$setting->type] = $setting->value;
                }
            }

            File::put($config_path, json_encode($data, JSON_PRETTY_PRINT));
        }
    }
}

if (! function_exists('get_system_config')) {
    function get_system_config()
    {
        $configPath = config_path('system_config.json');
        $config     = file_exists($configPath) ? file_get_contents($configPath) : '';
        return $config ? json_decode($config, true) : [];
    }
}

if (! function_exists('generateBookingNumber')) {
    function generateBookingNumber($pickup = null, $drop = null)
    {
        $prefix   = 'BKN';
        $datePart = now()->format('ymd');

        $from = $pickup ? strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $pickup), 0, 3)) : 'XXX';
        $to   = $drop ? strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $drop), 0, 3)) : 'XXX';

        $route = str_pad($from, 3, 'X') . str_pad($to, 3, 'X');

        do {
            $random        = strtoupper(Str::random(4));
            $bookingNumber = "{$route}-{$datePart}-{$random}";
        } while (Booking::where('booking_id', $bookingNumber)->exists());

        return $bookingNumber;
    }
}
