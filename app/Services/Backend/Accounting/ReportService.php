<?php

namespace App\Services\Backend\Accounting;

use App\Models\Accounting\Account;
use App\Models\Accounting\Transaction;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportService
{
    /**
     * Generate a Profit and Loss report for a given date range.
     *
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function getProfitLossReport($startDate, $endDate)
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $sales = $this->sumTransactionsByAccountType(Account::TYPE_SALES, $start, $end);
        $salesReturn = $this->sumTransactionsByAccountType(Account::TYPE_SALES_RETURN, $start, $end);
        $netSales = $sales - $salesReturn;

        $cogs = $this->sumTransactionsByAccountType(Account::TYPE_COGS, $start, $end);
        $salesReturnCogs = $this->sumTransactionsByAccountType(Account::TYPE_SALES_RETURN_COGS, $start, $end);
        $netCogs = $cogs - $salesReturnCogs;

        $expenses = $this->sumTransactionsByAccountType(Account::TYPE_EXPENSE, $start, $end);

        $grossProfit = $netSales - $netCogs;
        $netProfit = $grossProfit - $expenses;

        // Get breakdown of expenses by account name using Join
        $expenseBreakdown = Transaction::join('accounts', 'transactions.account_id', '=', 'accounts.id')
            ->select('accounts.name as account_name', DB::raw('SUM(transactions.amount) as total_amount'))
            ->whereBetween('transactions.date', [$start, $end])
            ->where('accounts.type', Account::TYPE_EXPENSE)
            ->groupBy('accounts.id', 'accounts.name')
            ->get()
            ->map(function ($row) {
                return [
                    'account_name' => $row->account_name,
                    'amount' => (float) $row->total_amount,
                ];
            });

        return [
            'sales' => (float) $sales,
            'sales_return' => (float) $salesReturn,
            'net_sales' => (float) $netSales,
            'revenue' => (float) $netSales,
            'cogs' => (float) $cogs,
            'sales_return_cogs' => (float) $salesReturnCogs,
            'net_cogs' => (float) $netCogs,
            'gross_profit' => (float) $grossProfit,
            'total_expenses' => (float) $expenses,
            'expense_breakdown' => $expenseBreakdown,
            'net_profit' => (float) $netProfit,
        ];
    }

    private function sumTransactionsByAccountType($accountType, Carbon $start, Carbon $end)
    {
        return Transaction::join('accounts', 'transactions.account_id', '=', 'accounts.id')
            ->whereBetween('transactions.date', [$start, $end])
            ->where('accounts.type', $accountType)
            ->sum('transactions.amount');
    }
}
