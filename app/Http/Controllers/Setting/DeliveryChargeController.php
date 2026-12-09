<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\BaseController;
use App\Services\Setting\DeliveryChargeService;
use Illuminate\Http\Request;

class DeliveryChargeController extends BaseController {
    public $service;
    public function __construct() {
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Delivery Charge');
        $this->setPageTitle('Delivery Charge');
        $this->setPageHeaderTitle('Delivery Charge');
        $this->service = new DeliveryChargeService();
    }

    public function index() {
        $this->setActiveMenu('backend.delivery.charge.index');
        return $this->view('admin.setting.delivery-charge.index');
    }
    
    public function indexFiltered(Request $request) {
        $data = $this->service->indexFilteredData($request);
        $view = $this->view('admin.setting.delivery-charge._index')
            ->with($data)
            ->render();

        return $this->returnAjaxSuccess(['view' => $view]);
    }

    public function store(Request $request) {
        try {
            $this->service->store($request);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'Delivery Charge created successfully');
    }

    public function edit($id) {
        try {
            $data = $this->service->editData($id);
            $view = $this->view('admin.setting.delivery-charge._edit_data')
                ->with($data)
                ->render();
            return $this->returnAjaxSuccess(['view' => $view]);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        try {
            $this->service->update($request, $id);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'Delivery Charge updated successfully');
    }

    public function delete($id) {
        try {
            $this->service->delete($id);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'Delivery Charge deleted successfully');
    }
}
