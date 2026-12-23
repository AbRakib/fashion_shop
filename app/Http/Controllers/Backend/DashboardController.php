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

    public function index(\Illuminate\Http\Request $request) {
        $validated = $request->validate([
            'sales_period' => ['sometimes', 'string', \Illuminate\Validation\Rule::in(array_keys(DashboardService::SALES_PERIODS))],
        ]);
        $period = $validated['sales_period'] ?? 'last_30_days';
        if ($request->expectsJson()) {
            return response()->json([
                'html' => view('admin.dashboard.sales-overview', [
                    'salesOverview' => $this->service->getSalesOverview($period),
                ])->render(),
            ]);
        }
        return $this->view('admin.dashboard')->with($this->service->getDashboardData($period));
    }
}
