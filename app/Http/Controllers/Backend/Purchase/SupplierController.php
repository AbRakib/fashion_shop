<?php

namespace App\Http\Controllers\Backend\Purchase;

use App\Http\Controllers\BaseController;
use App\Http\Controllers\Controller;
use App\Services\Backend\Purchase\SupplierService;
use Illuminate\Http\Request;

class SupplierController extends BaseController
{
    public $service;
    public function __construct() {
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Suppliers');
        $this->setPageTitle('Suppliers');
        $this->setPageHeaderTitle('Suppliers');
        $this->service = new SupplierService();
    }

    public function index(Request $request) {
        $this->setActiveMenu('backend.category.index');
        $data = $this->service->indexFilteredData($request);
        return $this->view('admin.purchase.supplier.index')->with($data);
    }
    
    public function indexFiltered(Request $request) {
        $data = $this->service->indexFilteredData($request);
        $view = $this->view('admin.purchase.supplier._index')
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
        return $this->returnAjaxSuccess([], 'Supplier created successfully');
    }

    public function edit($id) {
        try {
            $data = $this->service->editData($id);
            $view = $this->view('admin.purchase.supplier._edit_data')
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
        return $this->returnAjaxSuccess([], 'Supplier updated successfully');
    }

    public function delete($id) {
        try {
            $this->service->delete($id);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'Supplier deleted successfully');
    }
}
