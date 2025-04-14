<?php

namespace App\Utils;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ImageUpload
{
    public static function uploadImage($image, $name, $past)
    {
        if ($past != null) {
            unlink($past);
        }
        $imageName = $name . "." . $image->getClientOriginalExtension();
        $image->move(public_path("images\\"), $imageName);
        return "images\\" . $imageName;
    }
    public static function uploadImageStorage($path, $image)
    {
        $imageName = STR::uuid() . "." . $image->getClientOriginalExtension();
        Storage::disk("images")->put($path . "/" . $imageName, file_get_contents($image));
        return $path . "/" . $imageName;
    }
    public static function deleteImageStorage($path)
    {
        Storage::disk("images")->delete($path);
    }
}
