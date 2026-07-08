<?php
namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class FileUploader
{
    public static function uploadImage($file, $path, $width = 500, $height = 300)
    {
        if (! $file) {
            return null;
        } elseif (! is_file($file)) {
            return null;
        }

        // upload path
        $upload_path      = "upload/{$path}";
        $full_upload_path = public_path($upload_path);

        if (! is_dir($full_upload_path)) {
            File::makeDirectory($full_upload_path, 0777, true, true);
        }

        $file_name = Str::random(20);
        $extension = $file->extension();
        $file_name = "{$file_name}.{$extension}";

        $image_manager = new ImageManager(new Driver());
        $image         = $image_manager->read($file);

        $image->scale(width: $width);
        $image->toJpeg(100)->save("{$full_upload_path}/{$file_name}");

        return "{$upload_path}/{$file_name}";
    }
}
