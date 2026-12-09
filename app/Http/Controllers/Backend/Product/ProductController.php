<?php

namespace App\Http\Controllers\Backend\Product;

use App\Http\Controllers\BaseController;
use App\Services\Backend\Product\ProductService;
use Illuminate\Http\Request;

class ProductController extends BaseController {
    public $service;
    public function __construct() {
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Product');
        $this->setPageTitle('Products');
        $this->setPageHeaderTitle('Product List');
        $this->service = new ProductService();
    }

    public function index(Request $request) {
        $this->setActiveMenu('backend.product.index');
        $data = $this->service->indexFilteredData($request);
        return $this->view('admin.product.index')->with($data);
    }
    
    public function indexFiltered(Request $request) {
        $data = $this->service->indexFilteredData($request);
        $view = $this->view('admin.product._index')
            ->with($data)
            ->render();

        return $this->returnAjaxSuccess(['view' => $view]);
    }

    public function create() {
        $this->setPageTitle('Products');
        $this->setPageHeaderTitle('Create Product');
        $data = $this->service->createData();
        return $this->view('admin.product.create')->with($data);
    }

    public function store(Request $request) {
        try {
            $this->service->store($request);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'product created successfully');
    }

    public function edit($id) {
        $this->setPageTitle('Products');
        $this->setPageHeaderTitle('Edit Product');
        try {
            $data = $this->service->editData($id);
            $view = $this->view('admin.product.edit')->with($data);
            return $view;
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
        return $this->returnAjaxSuccess([], 'product updated successfully');
    }
    public function publish(Request $request, $id) {
        try {
            $this->service->publish($request, $id);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'Status Updated Successfully');
    }

    public function delete($id) {
        try {
            $this->service->delete($id);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'product deleted successfully');
    }

    public function getTemplateValue(Request $request) {
        try {
            $data = $this->service->getTemplateValue($request);
            $view = $this->view('admin.product._template_value')
                ->with($data)
                ->render();
            return $this->returnAjaxSuccess(['view' => $view]);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
    }

    public function getSubCategoriesByCategory($id) {
        try {
            $data = $this->service->getSubCategoriesByCategory($id);
            return $this->returnAjaxSuccess($data);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
    }
}
