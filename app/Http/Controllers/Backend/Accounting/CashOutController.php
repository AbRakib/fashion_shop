<?php

namespace App\Http\Controllers\Backend\Accounting;

use App\Http\Controllers\BaseController;
use App\Services\Backend\Accounting\CashOutService;
use Illuminate\Http\Request;

class CashOutController extends BaseController
{
    public $service;

    public function __construct()
    {
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Accounting');
        $this->addBreadcrumbs('Cash Out');
        $this->setPageTitle('Cash Out');
        $this->setPageHeaderTitle('Cash Out');
        $this->service = new CashOutService();
    }

    public function index(Request $request)
    {
        $this->setActiveMenu('backend.accounting.cash_out.index');
        $data = $this->service->getData($request);
        return $this->view('admin.accounting.cash-out.index')->with($data);
    }

    public function indexFiltered(Request $request)
    {
        $data = $this->service->getData($request);
        $view = $this->view('admin.accounting.cash-out._index_filtered')
            ->with($data)
            ->render();
        return $this->returnAjaxSuccess(['view' => $view]);
    }

    public function store(Request $request)
    {
        try {
            $this->service->store($request);
        } catch (\Exception $e) {
            if ($request->ajax() || $request->expectsJson()) {
                return $this->returnAjaxError([], $e->getMessage());
            }
            return redirect()->back()->with(['failed' => $e->getMessage()]);
        }

        if ($request->ajax() || $request->expectsJson()) {
            return $this->returnAjaxSuccess([], 'Cash out entry created successfully');
        }

        return redirect()->back()->with(['success' => 'Cash out entry created successfully']);
    }
}
