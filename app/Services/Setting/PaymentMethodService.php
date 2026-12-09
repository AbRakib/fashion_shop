<?php

namespace App\Services\Setting;

use App\Models\Settings\PaymentMethod;
use Faker\Provider\Payment;
use Illuminate\Support\Facades\Auth;

class PaymentMethodService {
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $keyword_filtered = $request->keyword_filtered;
        $data['payment_methods'] = PaymentMethod::where('deleted', PaymentMethod::DELETED_NO)
            ->where('status', PaymentMethod::STATUS_ACTIVE)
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
        $check = PaymentMethod::where('status', PaymentMethod::STATUS_ACTIVE)
            ->where('deleted', PaymentMethod::DELETED_NO)
            ->where('name', $request->name)
            ->first();

        if ($check) {
            throw new \Exception('Delivery Charge already exists');
        }

        $paymentMethod = new PaymentMethod();
        $paymentMethod->name = $request->name;
        $paymentMethod->created_by = Auth::id();
        $paymentMethod->created_at = now();
        $paymentMethod->save();
    }


    public function editData($id) {
        $data['item'] = PaymentMethod::where('id', $id)
            ->where('deleted', PaymentMethod::DELETED_NO)
            ->where('status', PaymentMethod::STATUS_ACTIVE)
            ->first();
        if (!$data['item']) {
            throw new \Exception('Payment method not found');
        }
        return $data;
    }

    public function update($request, $id) {
        $paymentMethod = PaymentMethod::where('id', $id)
            ->where('deleted', PaymentMethod::DELETED_NO)
            ->where('status', PaymentMethod::STATUS_ACTIVE)
            ->first();
        
        if (!$paymentMethod) {
            throw new \Exception('Delivery Charge not found');
        }
        
        $check_duplicate = PaymentMethod::where('name', $request->name)
            ->where('deleted', PaymentMethod::DELETED_NO)
            ->where('status', PaymentMethod::STATUS_ACTIVE)
            ->where('id', '!=', $id)
            ->first();
        
        if (!empty($check_duplicate)) {
            throw new \Exception("payment method already exists");
        }

        $paymentMethod->name = $request->name;
        $paymentMethod->updated_by = Auth::user()->id;
        $paymentMethod->updated_at = now();
        $paymentMethod->save();
        
        return $paymentMethod;
    }

    public function delete($id) {
        $paymentMethod = PaymentMethod::where('id', $id)
            ->where('deleted', PaymentMethod::DELETED_NO)
            ->where('status', PaymentMethod::STATUS_ACTIVE)
            ->first();
        if (!$paymentMethod) {
            throw new \Exception('Payment method not found');
        }
        $paymentMethod->deleted = PaymentMethod::DELETED_YES;
        $paymentMethod->deleted_by = Auth::user()->id;
        $paymentMethod->deleted_at = now();
        $paymentMethod->save();
    }
}
