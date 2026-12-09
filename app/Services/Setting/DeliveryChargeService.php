<?php

namespace App\Services\Setting;

use App\Models\Settings\DeliveryCharge;
use Illuminate\Support\Facades\Auth;

class DeliveryChargeService {
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $keyword_filtered = $request->keyword_filtered;
        $data['delivery_charges'] = DeliveryCharge::where('deleted', DeliveryCharge::DELETED_NO)
            ->where('status', DeliveryCharge::STATUS_ACTIVE)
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
            'amount' => 'required',
        ]);

        // check duplicate slug
        $check = DeliveryCharge::where('status', DeliveryCharge::STATUS_ACTIVE)
            ->where('deleted', DeliveryCharge::DELETED_NO)
            ->where('name', $request->name)
            ->first();

        if ($check) {
            throw new \Exception('Delivery Charge already exists');
        }

        $deliveryCharge = new DeliveryCharge();
        $deliveryCharge->name = $request->name;
        $deliveryCharge->amount = $request->amount;
        $deliveryCharge->created_by = Auth::id();
        $deliveryCharge->created_at = now();
        $deliveryCharge->save();
    }


    public function editData($id) {
        $data['item'] = DeliveryCharge::where('id', $id)
            ->where('deleted', DeliveryCharge::DELETED_NO)
            ->where('status', DeliveryCharge::STATUS_ACTIVE)
            ->first();
        if (!$data['item']) {
            throw new \Exception('Delivery Charge not found');
        }
        return $data;
    }

    public function update($request, $id) {
        $deliveryCharge = DeliveryCharge::where('id', $id)
            ->where('deleted', DeliveryCharge::DELETED_NO)
            ->where('status', DeliveryCharge::STATUS_ACTIVE)
            ->first();
        
        if (!$deliveryCharge) {
            throw new \Exception('Delivery Charge not found');
        }
        
        $check_duplicate = DeliveryCharge::where('name', $request->name)
            ->where('deleted', DeliveryCharge::DELETED_NO)
            ->where('status', DeliveryCharge::STATUS_ACTIVE)
            ->where('id', '!=', $id)
            ->first();
        
        if (!empty($check_duplicate)) {
            throw new \Exception("Tax already exists");
        }

        $deliveryCharge->name = $request->name;
        $deliveryCharge->amount = $request->amount;
        $deliveryCharge->updated_by = Auth::user()->id;
        $deliveryCharge->updated_at = now();
        $deliveryCharge->save();
        
        return $deliveryCharge;
    }

    public function delete($id) {
        $deliveryCharge = DeliveryCharge::where('id', $id)
            ->where('deleted', DeliveryCharge::DELETED_NO)
            ->where('status', DeliveryCharge::STATUS_ACTIVE)
            ->first();
        if (!$deliveryCharge) {
            throw new \Exception('Delivery Charge not found');
        }
        $deliveryCharge->deleted = DeliveryCharge::DELETED_YES;
        $deliveryCharge->deleted_by = Auth::user()->id;
        $deliveryCharge->deleted_at = now();
        $deliveryCharge->save();
    }
}
