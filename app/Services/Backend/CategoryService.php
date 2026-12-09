<?php

namespace App\Services\Backend;

use App\Helpers\ImageUploadHelper;
use App\Models\Products\Category;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryService {
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $keyword_filtered = $request->keyword_filtered;
        $data['categories'] = Category::where('deleted', Category::DELETED_NO)
            ->where('status', Category::STATUS_ACTIVE)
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
            'name' => 'required|string|max:255',
        ]);

        $slug = Str::slug($request->name);

        // check duplicate slug
        $check = Category::where('status', Category::STATUS_ACTIVE)
            ->where('deleted', Category::DELETED_NO)
            ->where('slug', $slug)
            ->first();

        if ($check) {
            throw new \Exception('Category already exists');
        }

        $category = new Category();
        $category->name = $request->name;
        $category->slug = $slug;

        $imagePath = null;
        if ($request->hasFile('image') || $request->input('image')){
            $image = $request->input('image');
            $isBase64 = false;
            if (preg_match('/^data:image\/(\w+);base64,/', $image)) {
                $isBase64 = true;
            }
            $uploadPath = 'product/category';
            if ($isBase64) {
                $result = ImageUploadHelper::storeBase64Image($image, $uploadPath, null, 'webp');
            } else {
                $file = $request->file('image');
                $result = ImageUploadHelper::store($file, $uploadPath, null, 'webp');
            }
            $imagePath = $result['path'];
        }
        $category->image = $imagePath;
        $category->created_by = Auth::id();
        $category->created_at = now();
        $category->updated_by = Auth::user()->id;
        $category->updated_at = now();
        $category->save();
    }


    public function editData($id) {
        $data['item'] = Category::where('id', $id)
            ->where('deleted', Category::DELETED_NO)
            ->where('status', Category::STATUS_ACTIVE)
            ->first();
        if (!$data['item']) {
            throw new \Exception('Category not found');
        }
        return $data;
    }

    public function update($request, $id) {
        $category = Category::where('id', $id)
            ->where('deleted', Category::DELETED_NO)
            ->where('status', Category::STATUS_ACTIVE)
            ->first();
        
        if (!$category) {
            throw new \Exception('Category not found');
        }
        
        $check_duplicate = Category::where('name', $request->name)
            ->where('deleted', Category::DELETED_NO)
            ->where('status', Category::STATUS_ACTIVE)
            ->where('id', '!=', $id)
            ->first();
        
        if (!empty($check_duplicate)) {
            throw new \Exception("Category already exists");
        }

        $imagePath = $category->image;
        if ($request->hasFile('image') || $request->input('image')){
            $image = $request->input('image');
            $isBase64 = false;
            if (preg_match('/^data:image\/(\w+);base64,/', $image)) {
                $isBase64 = true;
            }
            $uploadPath = 'product/category';
            if ($isBase64) {
                $result = ImageUploadHelper::storeBase64Image($image, $uploadPath, null, 'webp');
            } else {
                $file = $request->file('image');
                $result = ImageUploadHelper::store($file, $uploadPath, null, 'webp');
            }
            $imagePath = $result['path'];
        }
        $category->image = $imagePath;
        $category->name = $request->name;
        $category->slug = Str::slug($request->name);
        $category->updated_by = Auth::user()->id;
        $category->updated_at = now();
        $category->save();
        
        return $category;
    }

    public function delete($id) {
        $category = Category::where('id', $id)
            ->where('deleted', Category::DELETED_NO)
            ->where('status', Category::STATUS_ACTIVE)
            ->first();
        if (!$category) {
            throw new \Exception('Category not found');
        }
        $category->deleted = Category::DELETED_YES;
        $category->deleted_by = Auth::user()->id;
        $category->deleted_at = now();
        $category->save();
    }
}
