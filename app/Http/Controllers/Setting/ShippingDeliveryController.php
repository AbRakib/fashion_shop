<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\BaseController;
use App\Http\Controllers\Controller;
use App\Services\Setting\ShippingDeliveryService;
use Illuminate\Http\Request;

class ShippingDeliveryController extends BaseController {
    public $service;
    public function __construct() {
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Shipping Delivery');
        $this->setPageTitle('Shipping Delivery');
        $this->setPageHeaderTitle('Shipping Delivery');
        $this->service = new ShippingDeliveryService();
    }
    public function index() {
        $this->setActiveMenu('backend.shipping.delivery.index');
        return $this->view('admin.setting.shipping-delivery.index');
    }

    public function indexFiltered(Request $request) {
        $data = $this->service->indexFilteredData($request);
        $view = $this->view('admin.setting.shipping-delivery._index')
            ->with($data)
            ->render();
        return $this->returnAjaxSuccess(['view' => $view]);
    }

    public function update(Request $request) {
        try {
            $this->service->update($request);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'Setting updated successfully');
    }
}
