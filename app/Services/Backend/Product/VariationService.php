<?php

namespace App\Services\Backend\Product;

use App\Models\Products\ProductVariationDetails;
use App\Models\Products\VariationTemplate;
use App\Models\Products\VariationTemplateValue;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VariationService {
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $keyword_filtered = $request->keyword_filtered;
        $base = VariationTemplate::where('variation_templates.deleted', VariationTemplate::DELETED_NO);
        $perPage = in_array((int) $request->per_page, [5, 10, 25, 50], true) ? (int) $request->per_page : 5;
        $data['variations'] = (clone $base)->with('values')
            ->when($keyword_filtered, function ($query) use ($keyword_filtered) {
                $query->where('name', 'like', '%'.$keyword_filtered.'%');
            })
            ->latest('created_at')
            ->paginate($perPage);

        return $data;
    }

    public function store($request) {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'value'   => 'required|array|min:1',
            'value.*' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            // Check duplicate
            $check = VariationTemplate::where('status', VariationTemplate::STATUS_ACTIVE)
                ->where('deleted', VariationTemplate::DELETED_NO)
                ->where('name', $validated['name'])
                ->first();

            if ($check) {
                throw new \Exception('Variation template already exists');
            }

            // Create Variation Template
            $variation_template = new VariationTemplate();
            $variation_template->name = $validated['name'];
            $variation_template->created_by = Auth::id();
            $variation_template->created_at = now();
            $variation_template->save();

            // Save Variation Values
            foreach ($validated['value'] as $val) {
                $variation = new VariationTemplateValue();
                $variation->variation_template_id = $variation_template->id;
                $variation->name = $val;
                $variation->created_by = Auth::id();
                $variation->created_at = now();
                $variation->save();
            }

            DB::commit();

            // Let controller handle JSON response
            return true;

        } catch (\Exception $err) {
            DB::rollBack();
            throw $err; // bubble up to controller
        }
    }




    public function editData($id) {
        $data['item'] = VariationTemplate::where('id', $id)
            ->where('deleted', VariationTemplate::DELETED_NO)
            ->where('status', VariationTemplate::STATUS_ACTIVE)
            ->with('values')
            ->first();
        if (!$data['item']) {
            throw new \Exception('Variation Template not found');
        }
        return $data;
    }

    public function update($request, $id) {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'value'     => 'required|array|min:1',
            'value.*'   => 'required|string|max:255',
            'value_id'  => 'nullable|array',
            'value_id.*'=> 'nullable|integer',
        ]);

        $variation_template = VariationTemplate::where('id', $id)
            ->where('deleted', VariationTemplate::DELETED_NO)
            ->where('status', VariationTemplate::STATUS_ACTIVE)
            ->first();
        
        if (!$variation_template) {
            throw new \Exception('Variation Template not found');
        }
        
        $check_duplicate = VariationTemplate::where('name', $validated['name'])
            ->where('deleted', VariationTemplate::DELETED_NO)
            ->where('status', VariationTemplate::STATUS_ACTIVE)
            ->where('id', '!=', $id)
            ->first();
        
        if (!empty($check_duplicate)) {
            throw new \Exception("Variation Template already exists");
        }

        DB::beginTransaction();

        try {
            $variation_template->name = $validated['name'];
            $variation_template->updated_by = Auth::id();
            $variation_template->updated_at = now();
            $variation_template->save();

            $existingValues = VariationTemplateValue::where('variation_template_id', $variation_template->id)
                ->where('deleted', VariationTemplateValue::DELETED_NO)
                ->where('status', VariationTemplateValue::STATUS_ACTIVE)
                ->get()
                ->keyBy('id');

            $keptValueIds = [];

            foreach ($validated['value'] as $index => $valueName) {
                $valueId = $validated['value_id'][$index] ?? null;

                if ($valueId && $existingValues->has((int) $valueId)) {
                    $value = $existingValues->get((int) $valueId);
                    $value->name = $valueName;
                    $value->updated_by = Auth::id();
                    $value->updated_at = now();
                    $value->save();
                    $keptValueIds[] = (int) $valueId;
                    continue;
                }

                $value = new VariationTemplateValue();
                $value->variation_template_id = $variation_template->id;
                $value->name = $valueName;
                $value->created_by = Auth::id();
                $value->created_at = now();
                $value->updated_by = Auth::id();
                $value->updated_at = now();
                $value->save();
                $keptValueIds[] = $value->id;
            }

            VariationTemplateValue::where('variation_template_id', $variation_template->id)
                ->where('deleted', VariationTemplateValue::DELETED_NO)
                ->where('status', VariationTemplateValue::STATUS_ACTIVE)
                ->when(!empty($keptValueIds), function ($query) use ($keptValueIds) {
                    $query->whereNotIn('id', $keptValueIds);
                })
                ->when(empty($keptValueIds), function ($query) {
                    return $query;
                })
                ->update([
                    'deleted' => VariationTemplateValue::DELETED_YES,
                    'deleted_by' => Auth::id(),
                    'deleted_at' => now(),
                    'updated_by' => Auth::id(),
                    'updated_at' => now(),
                ]);

            DB::commit();

            return $variation_template;
        } catch (\Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    public function delete($id) {
        $variation_template = VariationTemplate::where('id', $id)
            ->where('deleted', VariationTemplate::DELETED_NO)
            ->where('status', VariationTemplate::STATUS_ACTIVE)
            ->first();
        if (!$variation_template) {
            throw new \Exception('VariationTemplate not found');
        }

        $isUsedInProducts = ProductVariationDetails::where('variation_template_id', $variation_template->id)
            ->where('deleted', ProductVariationDetails::DELETED_NO)
            ->where('status', ProductVariationDetails::STATUS_ACTIVE)
            ->exists();

        if ($isUsedInProducts) {
            throw new \Exception('This variation is already used in a product, so it cannot be deleted.');
        }

        $variation_template->deleted = VariationTemplate::DELETED_YES;
        $variation_template->deleted_by = Auth::user()->id;
        $variation_template->deleted_at = now();
        $variation_template->save();
    }
}
