<?php

namespace App\Http\Controllers\Backend\Purchase;

use App\Http\Controllers\BaseController;
use App\Http\Controllers\Controller;
use App\Services\Backend\Purchase\PurchasePaymentService;
use Illuminate\Http\Request;

class PurchasePaymentController extends BaseController
{
    public $service;
    public function __construct() {
        $this->service = new PurchasePaymentService();
    }

    public function getPaymentData($id){
        try {
            $data = $this->service->getPaymentData($id);
            $view = $this->view('admin.purchase.product-purchase.payment._payment_modal_data')
                ->with($data)
                ->render();
            return $this->returnAjaxSuccess(['view' => $view]);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
    }

    public function store(Request $request, $id) {
        try {
            $this->service->store($request, $id);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'Purchase payment created successfully');
    }
}
