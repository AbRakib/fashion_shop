<?php

namespace App\Services\Setting;

use App\Helpers\ImageUploadHelper;
use App\Models\Settings\Slider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SliderService {
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $keyword_filtered = $request->keyword_filtered;
        $data['sliders'] = Slider::where('deleted', Slider::DELETED_NO)
            ->where(function ($q) use ($keyword_filtered){
                if ($keyword_filtered !=''){
                    $q->where('title', 'like', '%'.$keyword_filtered.'%')
                        ->orWhere('subtitle', 'like', '%'.$keyword_filtered.'%')
                        ->orWhere('button_text', 'like', '%'.$keyword_filtered.'%');
                }
            })
            ->latest()
            ->paginate($this->paginate_limit);

        return $data;
    }

    public function store($request) {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'required',
            'button_link' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:255',
        ]);

        $slider = new Slider();
        $slider->title = $request->title;
        $slider->subtitle = $request->subtitle;
        $slider->link = $request->button_link;
        $slider->button_text = $request->button_text;

        $imagePath = null;
        if ($request->hasFile('image') || $request->input('image')){
            $image = $request->input('image');
            $isBase64 = false;
            if (preg_match('/^data:image\/(\w+);base64,/', $image)) {
                $isBase64 = true;
            }
            $uploadPath = 'setting/slider';
            if ($isBase64) {
                $result = ImageUploadHelper::storeBase64Original($image, $uploadPath);
            } else {
                $file = $request->file('image');
                $result = ImageUploadHelper::storeOriginal($file, $uploadPath);
            }
            $imagePath = $result['path'];
        }
        $slider->image = $imagePath;
        $slider->status = Slider::STATUS_ACTIVE;
        $slider->deleted = Slider::DELETED_NO;
        $slider->created_by = Auth::id();
        $slider->created_at = now();
        $slider->updated_by = Auth::user()->id;
        $slider->updated_at = now();
        $slider->save();
    }


    public function editData($id) {
        $data['item'] = Slider::where('id', $id)
            ->where('deleted', Slider::DELETED_NO)
            ->first();
        if (!$data['item']) {
            throw new \Exception('Slider not found');
        }
        return $data;
    }

    public function update($request, $id) {
        $slider = Slider::where('id', $id)
            ->where('deleted', Slider::DELETED_NO)
            ->first();
        if (!$slider) {
            throw new \Exception('Slider not found');
        }

        $imagePath = $slider->image;
        if ($request->hasFile('image') || $request->input('image')){
            $image = $request->input('image');
            $isBase64 = false;
            if (preg_match('/^data:image\/(\w+);base64,/', $image)) {
                $isBase64 = true;
            }
            $uploadPath = 'setting/slider';
            if ($isBase64) {
                $result = ImageUploadHelper::storeBase64Original($image, $uploadPath);
            } else {
                $file = $request->file('image');
                $result = ImageUploadHelper::storeOriginal($file, $uploadPath);
            }
            $imagePath = $result['path'];
        }
        $slider->image = $imagePath;
        $slider->title = $request->title;
        $slider->subtitle = $request->subtitle;
        $slider->link = $request->button_link;
        $slider->button_text = $request->button_text;
        $slider->updated_by = Auth::user()->id;
        $slider->updated_at = now();
        $slider->save();
        
        return $slider;
    }

    public function delete($id) {
        $slider = Slider::where('id', $id)
            ->where('deleted', Slider::DELETED_NO)
            ->first();
        if (!$slider) {
            throw new \Exception('Slider not found');
        }
        $slider->deleted = Slider::DELETED_YES;
        $slider->deleted_by = Auth::user()->id;
        $slider->deleted_at = now();
        $slider->save();
    }

    public function toggleStatus($id) {
        $slider = Slider::where('id', $id)
            ->where('deleted', Slider::DELETED_NO)
            ->first();

        if (! $slider) {
            throw new \Exception('Slider not found');
        }

        $slider->status = (int) $slider->status === Slider::STATUS_ACTIVE
            ? Slider::STATUS_INACTIVE
            : Slider::STATUS_ACTIVE;
        $slider->updated_by = Auth::id();
        $slider->updated_at = now();
        $slider->save();

        return $slider;
    }
}
