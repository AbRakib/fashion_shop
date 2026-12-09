<?php

namespace App\Services\Setting;

use App\Models\Settings\ShippingDelivery;
use Illuminate\Support\Facades\Auth;

class ShippingDeliveryService {
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $keyword_filtered = $request->keyword_filtered;
        $data['shippingDelivery'] = ShippingDelivery::where('deleted', ShippingDelivery::DELETED_NO)
            ->where('status', ShippingDelivery::STATUS_ACTIVE)
            ->where(function ($q) use ($keyword_filtered){
                if ($keyword_filtered !=''){
                    $q->where('details', 'like', '%'.$keyword_filtered.'%');
                }
            })
            ->first();

        return $data;
    }


    public function update($request) {
        if ($request->id) {
            $shippingDelivery = ShippingDelivery::where('id', $request->id)
                ->where('deleted', ShippingDelivery::DELETED_NO)
                ->where('status', ShippingDelivery::STATUS_ACTIVE)
                ->first();
            $shippingDelivery->updated_at = now();
            $shippingDelivery->updated_by = Auth::user()->id;
        }else {
            $shippingDelivery = new ShippingDelivery();
            $shippingDelivery->created_at = now();
            $shippingDelivery->created_by = Auth::user()->id;
        }

        $shippingDelivery->details = $request->details;
        $shippingDelivery->save();
        
        return $shippingDelivery;
    }
}
