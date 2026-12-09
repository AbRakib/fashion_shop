<?php

namespace App\Services\Setting;

use App\Models\Settings\Tax;
use Illuminate\Support\Facades\Auth;

class TaxService {
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $keyword_filtered = $request->keyword_filtered;
        $data['taxes'] = Tax::where('deleted', Tax::DELETED_NO)
            ->where('status', Tax::STATUS_ACTIVE)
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
            'value' => 'required',
        ]);

        // check duplicate slug
        $check = Tax::where('status', Tax::STATUS_ACTIVE)
            ->where('deleted', Tax::DELETED_NO)
            ->where('name', $request->name)
            ->first();

        if ($check) {
            throw new \Exception('Tax already exists');
        }

        $tax = new Tax();
        $tax->name = $request->name;
        $tax->value = $request->value;
        $tax->created_by = Auth::id();
        $tax->created_at = now();
        $tax->save();
    }


    public function editData($id) {
        $data['item'] = Tax::where('id', $id)
            ->where('deleted', Tax::DELETED_NO)
            ->where('status', Tax::STATUS_ACTIVE)
            ->first();
        if (!$data['item']) {
            throw new \Exception('Tax not found');
        }
        return $data;
    }

    public function update($request, $id) {
        $tax = Tax::where('id', $id)
            ->where('deleted', Tax::DELETED_NO)
            ->where('status', Tax::STATUS_ACTIVE)
            ->first();
        
        if (!$tax) {
            throw new \Exception('Tax not found');
        }
        
        $check_duplicate = Tax::where('name', $request->name)
            ->where('deleted', Tax::DELETED_NO)
            ->where('status', Tax::STATUS_ACTIVE)
            ->where('id', '!=', $id)
            ->first();
        
        if (!empty($check_duplicate)) {
            throw new \Exception("Tax already exists");
        }

        $tax->name = $request->name;
        $tax->value = $request->value;
        $tax->updated_by = Auth::user()->id;
        $tax->updated_at = now();
        $tax->save();
        
        return $tax;
    }

    public function delete($id) {
        $tax = Tax::where('id', $id)
            ->where('deleted', Tax::DELETED_NO)
            ->where('status', Tax::STATUS_ACTIVE)
            ->first();
        if (!$tax) {
            throw new \Exception('Tax not found');
        }
        $tax->deleted = Tax::DELETED_YES;
        $tax->deleted_by = Auth::user()->id;
        $tax->deleted_at = now();
        $tax->save();
    }
}
