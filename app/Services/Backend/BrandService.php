<?php

namespace App\Services\Backend;

use App\Models\Products\Brand;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BrandService {
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $keyword_filtered = $request->keyword_filtered;
        $data['brands'] = Brand::where('deleted', Brand::DELETED_NO)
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
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $brand = new Brand();
        $brand->name = $request->name;
        $brand->slug = Str::slug($request->name);

        if ($request->hasFile('image')) {
            $fileName = time() . '.' . $request->image->extension();
            $path = $request->image->storeAs('brand', $fileName, 'public');
            $brand->image = 'storage/' . $path;
        }

        $brand->created_by = Auth::id();
        $brand->created_at = now();
        $brand->save();
    }

    public function editData($id) {
        $data['item'] = Brand::where('id', $id)
            ->where('deleted', Brand::DELETED_NO)
            ->first();
        if (!$data['item']) {
            throw new \Exception('Brand not found');
        }
        return $data;
    }

    public function update($request, $id) {
        $brand = Brand::where('id', $id)
            ->where('deleted', Brand::DELETED_NO)
            ->first();
        if (!$brand) {
            throw new \Exception('Brand not found');
        }
        $check_duplicate = Brand::where('name', $request->name)
                ->where('deleted', Brand::DELETED_NO)
                ->where('id', '!=', $id)
                ->first();
        if (!empty($check_duplicate)) {
            throw new \Exception("Brand already exists");
        }
        $brand->name = $request->name;
        $brand->slug = Str::slug($request->name);
        $brand->updated_by = Auth::user()->id;
        $brand->updated_at = now();
        $brand->save();
    }

    public function delete($id) {
        $brand = Brand::where('id', $id)
            ->where('deleted', Brand::DELETED_NO)
            ->first();
        if (!$brand) {
            throw new \Exception('Brand not found');
        }

        $brand->status = Brand::STATUS_INACTIVE;
        $brand->deleted = Brand::DELETED_YES;
        $brand->deleted_by = Auth::user()->id;
        $brand->deleted_at = now();
        $brand->save();
    }
}
