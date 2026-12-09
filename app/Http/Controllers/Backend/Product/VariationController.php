<?php

namespace App\Http\Controllers\Backend\Product;

use App\Http\Controllers\BaseController;
use App\Services\Backend\Product\VariationService;
use Illuminate\Http\Request;

class VariationController extends BaseController {
    public $service;
    public function __construct() {
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Product Variation');
        $this->setPageTitle('Product Variations');
        $this->setPageHeaderTitle('Product Variation');
        $this->service = new VariationService();
    }

    public function index() {
        $this->setActiveMenu('backend.variations.index');
        return $this->view('admin.product.variation.index');
    }
    
    public function indexFiltered(Request $request) {
        $data = $this->service->indexFilteredData($request);
        $view = $this->view('admin.product.variation._index')
            ->with($data)
            ->render();

        return $this->returnAjaxSuccess(['view' => $view]);
    }

    public function store(Request $request) {
        try {
            $this->service->store($request);
        } catch (\Exception $e) {
            return $this->returnAjaxError([], $e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'Variation created successfully');
    }


    public function edit($id) {
        try {
            $data = $this->service->editData($id);
            $view = $this->view('admin.product.variation._edit_data')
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
        return $this->returnAjaxSuccess([], 'variation updated successfully');
    }

    public function delete($id) {
        try {
            $this->service->delete($id);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'variation deleted successfully');
    }
}
