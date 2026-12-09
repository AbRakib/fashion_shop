<?php

namespace App\Services\Setting;

use App\Helpers\ImageUploadHelper;
use App\Models\Settings\Setting;
use Illuminate\Support\Facades\Auth;

class SettingService {
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $keyword_filtered = $request->keyword_filtered;
        $data['setting'] = Setting::where('deleted', Setting::DELETED_NO)
            ->where('status', Setting::STATUS_ACTIVE)
            ->where(function ($q) use ($keyword_filtered){
                if ($keyword_filtered !=''){
                    $q->where('name', 'like', '%'.$keyword_filtered.'%');
                }
            })
            ->first();

        return $data;
    }


    public function update($request) {
        if ($request->id) {
            $setting = Setting::where('id', $request->id)
                ->where('deleted', Setting::DELETED_NO)
                ->where('status', Setting::STATUS_ACTIVE)
                ->first();
            $setting->updated_at = now();
            $setting->updated_by = Auth::user()->id;
        }else {
            $setting = new Setting();
            $setting->created_at = now();
            $setting->created_by = Auth::user()->id;
        }

        $setting->name = $request->name;
        $setting->phone = $request->phone;
        $setting->email = $request->email;
        $setting->address = $request->address;
        $setting->overview = $request->overview;
        $imagePath = $setting->image;
        if ($request->hasFile('image') || $request->input('image')){
            $image = $request->input('image');
            $isBase64 = false;
            if (preg_match('/^data:image\/(\w+);base64,/', $image)) {
                $isBase64 = true;
            }
            $uploadPath = 'setting';
            if ($isBase64) {
                $result = ImageUploadHelper::storeBase64Image($image, $uploadPath, null, 'webp');
            } else {
                $file = $request->file('image');
                $result = ImageUploadHelper::store($file, $uploadPath, null, 'webp');
            }
            $imagePath = $result['path'];
        }
        $setting->logo = $imagePath;
        $setting->facebook = $request->facebook;
        $setting->instagram = $request->instagram;
        $setting->twitter = $request->twitter;
        $setting->youtube = $request->youtube;
        $setting->tiktok = $request->tiktok;
        $setting->whatsapp = $request->whatsapp;
        $setting->save();
        
        return $setting;
    }
}
