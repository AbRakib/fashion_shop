<?php

namespace App\Services\Setting;

use App\Models\Settings\Slider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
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
            'image' => 'required|string',
            'button_link' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:255',
        ]);

        $slider = new Slider();
        $slider->title = $request->title;
        $slider->subtitle = $request->subtitle;
        $slider->link = $request->button_link;
        $slider->button_text = $request->button_text;

        $slider->image = $this->storeCroppedImage($validated['image']);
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

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|string',
            'button_link' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:255',
        ]);
        if (! empty($validated['image'])) {
            $slider->image = $this->storeCroppedImage($validated['image']);
        }
        $slider->title = $request->title;
        $slider->subtitle = $request->subtitle;
        $slider->link = $request->button_link;
        $slider->button_text = $request->button_text;
        $slider->updated_by = Auth::user()->id;
        $slider->updated_at = now();
        $slider->save();
        
        return $slider;
    }

    private function storeCroppedImage(string $dataUrl): string {
        if (! function_exists('imageavif')) {
            throw new \RuntimeException('AVIF image encoding is not available on the server.');
        }

        if (! preg_match('/^data:image\/(?:jpeg|png|webp|avif);base64,(.+)$/s', $dataUrl, $matches)
            || ($bytes = base64_decode($matches[1], true)) === false
            || ($image = @imagecreatefromstring($bytes)) === false) {
            throw new \RuntimeException('The cropped slider image is invalid.');
        }

        try {
            $width = imagesx($image);
            $height = imagesy($image);
            if ($width > 1920) {
                $resized = imagescale($image, 1920, max(1, (int) round($height * 1920 / $width)));
                if ($resized === false) {
                    throw new \RuntimeException('Could not resize the slider image.');
                }
                imagedestroy($image);
                $image = $resized;
            }

            ob_start();
            try {
                $encoded = imageavif($image, null, 80);
                $avif = ob_get_contents();
            } finally {
                ob_end_clean();
            }
            if (! $encoded || ! $avif) {
                throw new \RuntimeException('Could not convert the slider image to AVIF.');
            }
        } finally {
            imagedestroy($image);
        }

        $path = 'setting/slider/' . Str::uuid() . '.avif';
        if (! Storage::disk('public')->put($path, $avif)) {
            throw new \RuntimeException('Could not save the slider image.');
        }

        return 'storage/' . $path;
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
