<?php

namespace App\Services\Backend\Accounting;

use App\Models\Accounting\Account;

class ChartOfAccountService
{
    public function getGroupedAccounts()
    {
        $accounts = Account::where('deleted', Account::DELETED_NO)
            ->where('status', Account::STATUS_ACTIVE)
            ->orderBy('type')
            ->orderByDesc('is_default')
            // ->orderBy('name')
            ->get();

        $groups = $accounts->groupBy('type');

        $data['groupedAccounts'] = $groups;
        $data['typeLabels'] = Account::TYPES;

        return $data;
    }
}

