<?php

namespace App\Services\Backend\Product;

use App\Models\Products\Unit;
use Illuminate\Support\Facades\Auth;

class UnitService {
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $keyword_filtered = $request->keyword_filtered;
        $data['units'] = Unit::where('deleted', Unit::DELETED_NO)
            ->where('status', Unit::STATUS_ACTIVE)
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
        // check duplicate slug
        $check = Unit::where('status', Unit::STATUS_ACTIVE)
            ->where('deleted', Unit::DELETED_NO)
            ->where('name', $request->name)
            ->first();

        if ($check) {
            throw new \Exception('Unit already exists');
        }

        $unit = new Unit();
        $unit->name = $request->name;
        $unit->created_by = Auth::id();
        $unit->created_at = now();
        $unit->save();
    }


    public function editData($id) {
        $data['item'] = Unit::where('id', $id)
            ->where('deleted', Unit::DELETED_NO)
            ->where('status', Unit::STATUS_ACTIVE)
            ->first();
        if (!$data['item']) {
            throw new \Exception('Unit not found');
        }
        return $data;
    }

    public function update($request, $id) {
        $unit = Unit::where('id', $id)
            ->where('deleted', Unit::DELETED_NO)
            ->where('status', Unit::STATUS_ACTIVE)
            ->first();
        
        if (!$unit) {
            throw new \Exception('Unit not found');
        }
        
        $check_duplicate = Unit::where('name', $request->name)
            ->where('deleted', Unit::DELETED_NO)
            ->where('status', Unit::STATUS_ACTIVE)
            ->where('id', '!=', $id)
            ->first();
        
        if (!empty($check_duplicate)) {
            throw new \Exception("Unit already exists");
        }

        $unit->name = $request->name;
        $unit->updated_by = Auth::user()->id;
        $unit->updated_at = now();
        $unit->save();
        
        return $unit;
    }

    public function delete($id) {
        $unit = Unit::where('id', $id)
            ->where('deleted', Unit::DELETED_NO)
            ->where('status', Unit::STATUS_ACTIVE)
            ->first();
        if (!$unit) {
            throw new \Exception('Unit not found');
        }
        $unit->deleted = Unit::DELETED_YES;
        $unit->deleted_by = Auth::user()->id;
        $unit->deleted_at = now();
        $unit->save();
    }
}
