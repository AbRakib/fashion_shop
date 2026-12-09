<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\BaseController;
use App\Http\Controllers\Controller;
use App\Services\Backend\SubCategoryService;
use Illuminate\Http\Request;

class SubCategoryController extends BaseController {
    public $service;
    public function __construct() {
        $this->addBreadcrumbs('Categories', route('backend.categories.index'), 'fa fa-home');
        $this->service = new SubCategoryService();
    }

    public function index(Request $request) {
        $this->addBreadcrumbs('Subcategory List');
        $this->setActiveMenu('backend.subcategory.index');
        $data = $this->service->indexFilteredData($request);
        return $this->view('admin.subcategory.index')->with($data);
    }
    
    public function indexFiltered(Request $request) {
        $data = $this->service->indexFilteredData($request);
        $view = $this->view('admin.subcategory._index')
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
        return $this->returnAjaxSuccess([], 'Subcategory created successfully');
    }

    public function edit($id) {
        try {
            $data = $this->service->editData($id);
            $view = $this->view('admin.subcategory._edit_data')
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
        return $this->returnAjaxSuccess([], 'Subcategory updated successfully');
    }

    public function destroy($id) {
        try {
            $this->service->delete($id);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'Subcategory deleted successfully');
    }
}
