<?php

namespace App\Http\Controllers\Backend\Accounting;

use App\Http\Controllers\BaseController;
use App\Services\Backend\Accounting\ReportService;
use Illuminate\Http\Request;

class ReportController extends BaseController
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Reports');
        $this->setPageTitle('Profit and Loss Report');
    }

    public function profitLoss(Request $request)
    {
        $this->setActiveMenu('backend.reports.profit_loss');
        
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $reportData = $this->reportService->getProfitLossReport($startDate, $endDate);

        return $this->view('admin.accounting.report.profit_loss')->with([
            'report' => $reportData,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }
}
