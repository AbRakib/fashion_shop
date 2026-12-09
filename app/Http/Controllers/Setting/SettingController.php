<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\BaseController;
use App\Http\Controllers\Controller;
use App\Services\Setting\SettingService;
use Illuminate\Http\Request;

class SettingController extends BaseController {
    public $service;
    public function __construct() {
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Company Settings');
        $this->setPageTitle('Company Settings');
        $this->setPageHeaderTitle('Settings');
        $this->service = new SettingService();
    }
    public function index() {
        $this->setActiveMenu('backend.setting.index');
        return $this->view('admin.setting.index');
    }

    public function indexFiltered(Request $request) {
        $data = $this->service->indexFilteredData($request);
        $view = $this->view('admin.setting._index')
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
