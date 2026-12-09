<?php

namespace App\Services\Backend\Product;

use App\Models\Products\VariationTemplate;
use Illuminate\Support\Facades\Auth;

class VariationTemplateService {
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $keyword_filtered = $request->keyword_filtered;
        $data['variation_templates'] = VariationTemplate::where('deleted', VariationTemplate::DELETED_NO)
            ->where('status', VariationTemplate::STATUS_ACTIVE)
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
        $check = VariationTemplate::where('status', VariationTemplate::STATUS_ACTIVE)
            ->where('deleted', VariationTemplate::DELETED_NO)
            ->where('name', $request->name)
            ->first();

        if ($check) {
            throw new \Exception('Variation template already exists');
        }

        $variation_template = new VariationTemplate();
        $variation_template->name = $request->name;
        $variation_template->created_by = Auth::id();
        $variation_template->created_at = now();
        $variation_template->save();
    }


    public function editData($id) {
        $data['item'] = VariationTemplate::where('id', $id)
            ->where('deleted', VariationTemplate::DELETED_NO)
            ->where('status', VariationTemplate::STATUS_ACTIVE)
            ->first();
        if (!$data['item']) {
            throw new \Exception('Variation Template not found');
        }
        return $data;
    }

    public function update($request, $id) {
        $variation_template = VariationTemplate::where('id', $id)
            ->where('deleted', VariationTemplate::DELETED_NO)
            ->where('status', VariationTemplate::STATUS_ACTIVE)
            ->first();
        
        if (!$variation_template) {
            throw new \Exception('Variation Template not found');
        }
        
        $check_duplicate = VariationTemplate::where('name', $request->name)
            ->where('deleted', VariationTemplate::DELETED_NO)
            ->where('status', VariationTemplate::STATUS_ACTIVE)
            ->where('id', '!=', $id)
            ->first();
        
        if (!empty($check_duplicate)) {
            throw new \Exception("Variation Template already exists");
        }

        $variation_template->name = $request->name;
        $variation_template->updated_by = Auth::user()->id;
        $variation_template->updated_at = now();
        $variation_template->save();
        
        return $variation_template;
    }

    public function delete($id) {
        $variation_template = VariationTemplate::where('id', $id)
            ->where('deleted', VariationTemplate::DELETED_NO)
            ->where('status', VariationTemplate::STATUS_ACTIVE)
            ->first();
        if (!$variation_template) {
            throw new \Exception('VariationTemplate not found');
        }
        $variation_template->deleted = VariationTemplate::DELETED_YES;
        $variation_template->deleted_by = Auth::user()->id;
        $variation_template->deleted_at = now();
        $variation_template->save();
    }
}
