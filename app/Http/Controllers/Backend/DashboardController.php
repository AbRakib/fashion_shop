<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\BaseController;
use App\Services\Backend\DashboardService;

class DashboardController extends BaseController {
    protected DashboardService $service;

    public function __construct() {
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Dashboard');
        $this->service = new DashboardService();
    }

    public function index() {
        return $this->view('admin.dashboard')->with($this->service->getDashboardData());
    }
}
