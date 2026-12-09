<?php

namespace App\Http\Controllers\Backend\Accounting;

use App\Http\Controllers\BaseController;
use App\Models\Accounting\Account;
use App\Services\Backend\Accounting\ChartOfAccountService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ChartOfAccountController extends BaseController
{
    public $service;

    public function __construct()
    {
        $this->addBreadcrumbs('Dashboard', route('backend.dashboard'), 'fa fa-home');
        $this->addBreadcrumbs('Accounts');
        $this->setPageTitle('Accounts');
        $this->setPageHeaderTitle('Accounts');
        $this->service = new ChartOfAccountService();
    }

    public function index()
    {
        $this->setActiveMenu('admin.accounting.accounts.index');
        $data = $this->service->getGroupedAccounts();
        return $this->view('admin.accounting.chart_of_account.index')->with($data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|integer|in:' . Account::TYPE_CASH_BANK . ',' . Account::TYPE_EXPENSE . ',' . Account::TYPE_INCOME . ',' . Account::TYPE_OWNER_EQUITY,
            'account_no' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'opening_balance' => 'nullable|numeric|min:0',
        ]);

        $account = new Account();
        $account->name = $request->name;
        $account->type = (int) $request->type;
        $account->slug = Str::slug($request->name) . '-' . time();
        $account->account_no = $request->account_no ?? null;
        $account->description = $request->description ?? null;
        $account->opening_balance = (float) ($request->opening_balance ?? 0);
        $account->available_balance = (float) ($request->opening_balance ?? 0);
        $account->is_default = Account::IS_DEFAULT_NO;
        $account->status = Account::STATUS_ACTIVE;
        $account->created_by = Auth::id();
        $account->created_at = now();
        $account->updated_by = Auth::id();
        $account->updated_at = now();
        $account->save();

        return redirect()->back()->with('success', 'Account created successfully.');
    }
}
