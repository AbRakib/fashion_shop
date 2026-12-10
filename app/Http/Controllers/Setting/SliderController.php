<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\BaseController;
use App\Models\Settings\Slider;
use App\Services\Setting\SliderService;
use Illuminate\Http\Request;

class SliderController extends BaseController {
    public $service;
    public function __construct() {
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Slider & Banners');
        $this->setPageTitle('Slider & Banners');
        $this->setPageHeaderTitle('Slider & Banners');
        $this->service = new SliderService();
    }

    public function index(Request $request) {
        $this->setActiveMenu('backend.slider.index');
        $data = $this->service->indexFilteredData($request);
        return $this->view('admin.setting.slider.index')->with($data);
    }
    
    public function indexFiltered(Request $request) {
        $data = $this->service->indexFilteredData($request);
        $view = $this->view('admin.setting.slider._index')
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
        return $this->returnAjaxSuccess([], 'slider created successfully');
    }

    public function edit($id) {
        try {
            $data = $this->service->editData($id);
            $view = $this->view('admin.setting.slider._edit_data')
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
        return $this->returnAjaxSuccess([], 'slider updated successfully');
    }

    public function delete($id) {
        try {
            $this->service->delete($id);
        }catch (\Exception $e) {
            return $this->returnAjaxError([],$e->getMessage());
        }
        return $this->returnAjaxSuccess([], 'slider deleted successfully');
    }

    public function toggleStatus($id) {
        try {
            $slider = $this->service->toggleStatus($id);
        } catch (\Exception $e) {
            return $this->returnAjaxError([], $e->getMessage());
        }

        $message = (int) $slider->status === Slider::STATUS_ACTIVE
            ? 'Slider activated successfully'
            : 'Slider deactivated successfully';

        return $this->returnAjaxSuccess([], $message);
    }
}
