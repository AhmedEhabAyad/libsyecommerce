<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Debug\VirtualRequestStack;
use App\Models\settings;
use App\Utils\ImageUpload;

class settingController extends Controller
{
    public function index()
    {
        return view("dashboard.setting");
    }
    public function update(Request $request, settings $setting)
    {
        $val = $request->validate(
            [
                'name' => 'required|string|max:50',
                'description' => 'required|string|max:500',
                'logo' => 'nullable|image|mimes:jpeg,png,PNG,jpg,svg|max:2048',
            ]
        );
        $setting->where("id", $request->id)->update($request->except("logo", "favicon", "_method", "_token"));
        if ($request->has("logo")) {
            $path = ImageUpload::uploadImage($request->logo, "logo", $setting->find($request->id)->logo);
            $setting->where("id", $request->id)->update(["logo" => $path]);
        }
        return redirect("dashboard/settings")->with("success", "settings updated seccessfully");
    }
}
