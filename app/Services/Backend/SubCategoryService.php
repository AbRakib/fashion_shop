<?php

namespace App\Services\Backend;

use App\Helpers\ImageUploadHelper;
use App\Models\Products\Category;
use App\Models\Products\SubCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SubCategoryService {
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $keyword_filtered = $request->keyword_filtered;
        $data['categories'] = Category::where('deleted', Category::DELETED_NO)
            ->get();
        $data['subcategories'] = SubCategory::where('deleted', SubCategory::DELETED_NO)
            ->where(function ($q) use ($keyword_filtered){
                if ($keyword_filtered !=''){
                    $q->where('name', 'like', '%'.$keyword_filtered.'%');
                }
            })
            ->latest()
            ->paginate($this->paginate_limit);

        return $data;
    }

    public function store($request) {
         $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required',
        ]);

        $subcategory = new SubCategory();
        $subcategory->name = $request->name;
        $subcategory->category_id = $request->category_id;
        $subcategory->slug = Str::slug($request->name);

        $imagePath = null;
        if ($request->hasFile('image') || $request->input('image')){
            $image = $request->input('image');
            $isBase64 = false;
            if (preg_match('/^data:image\/(\w+);base64,/', $image)) {
                $isBase64 = true;
            }
            $uploadPath = 'product/subcategory';
            if ($isBase64) {
                $result = ImageUploadHelper::storeBase64Image($image, $uploadPath, null, 'webp');
            } else {
                $file = $request->file('image');
                $result = ImageUploadHelper::store($file, $uploadPath, null, 'webp');
            }
            $imagePath = $result['path'];
        }
        $subcategory->image = $imagePath;

        $subcategory->created_by = Auth::id();
        $subcategory->created_at = now();
        $subcategory->save();
    }

    public function editData($id) {
        $data['categories'] = Category::where('deleted', Category::DELETED_NO)
            ->get();
        $data['subcategory'] = SubCategory::where('id', $id)
            ->where('deleted', SubCategory::DELETED_NO)
            ->first();
        if (!$data['subcategory']) {
            throw new \Exception('Subcategory not found');
        }
        return $data;
    }

    public function update($request, $id) {
        $subcategory = SubCategory::where('id', $id)
            ->where('deleted', SubCategory::DELETED_NO)
            ->first();
        if (!$subcategory) {
            throw new \Exception('Category not found');
        }
        $check_duplicate = SubCategory::where('name', $request->name)
                ->where('deleted', SubCategory::DELETED_NO)
                ->where('id', '!=', $id)
                ->first();
        if (!empty($check_duplicate)) {
            throw new \Exception("Subcategory already exists");
        }

        $imagePath = $subcategory->image;
        if ($request->hasFile('image') || $request->input('image')){
            $image = $request->input('image');
            $isBase64 = false;
            if (preg_match('/^data:image\/(\w+);base64,/', $image)) {
                $isBase64 = true;
            }
            $uploadPath = 'product/subcategory';
            if ($isBase64) {
                $result = ImageUploadHelper::storeBase64Image($image, $uploadPath, null, 'webp');
            } else {
                $file = $request->file('image');
                $result = ImageUploadHelper::store($file, $uploadPath, null, 'webp');
            }
            $imagePath = $result['path'];
        }
        $subcategory->image = $imagePath;

        $subcategory->name = $request->name;
        $subcategory->category_id = $request->category_id;
        $subcategory->slug = Str::slug($request->name);
        $subcategory->updated_by = Auth::user()->id;
        $subcategory->updated_at = now();
        $subcategory->save();
    }

    public function delete($id) {
        $subcategory = SubCategory::where('id', $id)
            ->where('deleted', SubCategory::DELETED_NO)
            ->first();
        if (!$subcategory) {
            throw new \Exception('Subcategory not found');
        }
        $subcategory->status = SubCategory::STATUS_INACTIVE;
        $subcategory->deleted = SubCategory::DELETED_YES;
        $subcategory->deleted_by = Auth::user()->id;
        $subcategory->deleted_at = now();
        $subcategory->save();
    }
}
