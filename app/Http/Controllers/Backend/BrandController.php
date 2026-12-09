<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\BaseController;
use App\Services\Backend\BrandService;
use Illuminate\Http\Request;

class BrandController extends BaseController
{
    public $service;
    public function __construct()
    {
        $this->addBreadcrumbs('Brands', route('backend.brands.index'), 'fa fa-home');
        $this->service = new BrandService();
    }

    public function index(Request $request)
    {
        $this->addBreadcrumbs('Brand List');
        $this->setActiveMenu('backend.brands.index');
        $data = $this->service->indexFilteredData($request);
        return $this->view('admin.brand.index')->with($data);
    }

    public function indexFiltered(Request $request)
    {
        $data = $this->service->indexFilteredData($request);
        $view = $this->view('admin.brand._index')
            ->with($data)
            ->render();

        return $this->returnAjaxSuccess(['view' => $view]);
    }

    public function store(Request $request)
    {
        try {
            $this->service->store($request);
        } catch (\Exception $e) {
            return $this->returnAjaxError([], $e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'Brand created successfully');
    }

    public function edit($id)
    {
        try {
            $data = $this->service->editData($id);
            $view = $this->view('admin.brand._edit_data')
                ->with($data)
                ->render();
            return $this->returnAjaxSuccess(['view' => $view]);
        } catch (\Exception $e) {
            return $this->returnAjaxError([], $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $this->service->update($request, $id);
        } catch (\Exception $e) {
            return $this->returnAjaxError([], $e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'Brand updated successfully');
    }

    public function destroy($id)
    {
        try {
            $this->service->delete($id);
        } catch (\Exception $e) {
            return $this->returnAjaxError([], $e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'Brand deleted successfully');
    }
}
