<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\BaseController;
use App\Http\Controllers\Controller;
use App\Services\Setting\TaxService;
use Illuminate\Http\Request;

class TaxController extends BaseController {
    public $service;
    public function __construct() {
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Tax & Legal');
        $this->setPageTitle('Tax & Legal');
        $this->setPageHeaderTitle('Tax & Legal');
        $this->service = new TaxService();
    }

    public function index() {
        $this->setActiveMenu('backend.taxes.index');
        return $this->view('admin.setting.tax.index');
    }
    
    public function indexFiltered(Request $request) {
        $data = $this->service->indexFilteredData($request);
        $view = $this->view('admin.setting.tax._index')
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
        return $this->returnAjaxSuccess([], 'Tax created successfully');
    }

    public function edit($id) {
        try {
            $data = $this->service->editData($id);
            $view = $this->view('admin.setting.tax._edit_data')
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
        return $this->returnAjaxSuccess([], 'Tax updated successfully');
    }

    public function delete($id) {
        try {
            $this->service->delete($id);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'Tax deleted successfully');
    }
}
