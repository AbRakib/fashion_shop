<?php

namespace App\Services\Backend\Accounting;

use App\Models\Accounting\Account;
use App\Models\Accounting\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CashInService
{
    public function getData($request = null)
    {
        $trxId = $request->trnx_id ?? ($request->transaction_no ?? null);
        $dateFrom = $request->date_from ?? null;
        $dateTo = $request->date_to ?? null;
        $cashAccountIds = Account::where('type', Account::TYPE_CASH_BANK)
            ->where('deleted', Account::DELETED_NO)
            ->where('status', Account::STATUS_ACTIVE)
            ->pluck('id');

        $entries = Transaction::where('type', Transaction::TYPE_INCOME)
            ->where('flow', Transaction::FLOW_IN)
            ->whereIn('account_id', $cashAccountIds)
            ->when($trxId, function ($query, $trxId) {
                $query->where('transaction_no', 'like', '%' . $trxId . '%');
            })
            ->when($dateFrom, fn($query, $dateFrom) => $query->whereDate('date', '>=', $dateFrom))
            ->when($dateTo, fn($query, $dateTo) => $query->whereDate('date', '<=', $dateTo))
            ->orderByDesc('id')
            ->paginate(config('commonData.paginate_limit'));

        $accountNames = Account::pluck('name', 'id');
        $sourceAccountIds = Account::where('type', Account::TYPE_INCOME)
            ->where('deleted', Account::DELETED_NO)
            ->where('status', Account::STATUS_ACTIVE)
            ->pluck('id')
            ->merge(
                Account::where('type', Account::TYPE_OWNER_EQUITY)
                    ->where('slug', 'owners-investment')
                    ->where('deleted', Account::DELETED_NO)
                    ->where('status', Account::STATUS_ACTIVE)
                    ->pluck('id')
            )
            ->unique()
            ->values();

        $counterpartAccountNames = [];
        $batchNos = $entries->getCollection()->pluck('batch_no')->filter()->unique()->values();
        if ($batchNos->isNotEmpty()) {
            $counterpartAccountIds = Transaction::where('type', Transaction::TYPE_INCOME)
                ->whereIn('batch_no', $batchNos)
                ->whereIn('account_id', $sourceAccountIds)
                ->get(['batch_no', 'account_id'])
                ->groupBy('batch_no')
                ->map(function ($rows) {
                    return $rows->first()->account_id;
                });

            foreach ($counterpartAccountIds as $batchNo => $accountId) {
                $counterpartAccountNames[$batchNo] = $accountNames[$accountId] ?? '-';
            }
        }

        return [
            'cashAccounts' => Account::where('type', Account::TYPE_CASH_BANK)
                ->where('deleted', Account::DELETED_NO)
                ->where('status', Account::STATUS_ACTIVE)
                ->orderBy('name')
                ->get(),
            'sourceAccounts' => Account::where('type', Account::TYPE_INCOME)
                ->where('deleted', Account::DELETED_NO)
                ->where('status', Account::STATUS_ACTIVE)
                ->orderBy('type')
                ->orderBy('name')
                ->get()
                ->merge(
                    Account::where('type', Account::TYPE_OWNER_EQUITY)
                        ->where('slug', 'owners-investment')
                        ->where('deleted', Account::DELETED_NO)
                        ->where('status', Account::STATUS_ACTIVE)
                        ->get()
                ),
            'entries' => $entries,
            'accountNames' => $accountNames,
            'counterpartAccountNames' => $counterpartAccountNames,
        ];
    }

    public function store($request)
    {
        $request->validate([
            'date' => 'required|date',
            'cash_account_id' => 'required|integer',
            'source_account_id' => 'required|integer|different:cash_account_id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();
        try {
            $cashAccount = Account::where('id', $request->cash_account_id)
                ->where('type', Account::TYPE_CASH_BANK)
                ->where('deleted', Account::DELETED_NO)
                ->where('status', Account::STATUS_ACTIVE)
                ->first();
            if (!$cashAccount) {
                throw new \Exception('Cash/Bank account not found.');
            }

            $sourceAccount = Account::where('id', $request->source_account_id)
                ->where(function ($query) {
                    $query->where('type', Account::TYPE_INCOME)
                        ->orWhere(function ($q) {
                            $q->where('type', Account::TYPE_OWNER_EQUITY)
                                ->where('slug', 'owners-investment');
                        });
                })
                ->where('deleted', Account::DELETED_NO)
                ->where('status', Account::STATUS_ACTIVE)
                ->first();
            if (!$sourceAccount) {
                throw new \Exception('Source account not found.');
            }

            $amount = (float) $request->amount;
            $batchNo = 'CIN-' . now()->format('YmdHis') . '-' . Auth::id();
            $description = $request->description ?: 'Cash in entry';

            $this->createTransactionRow($batchNo, $request->date, Transaction::TYPE_INCOME, $cashAccount->id, Transaction::FLOW_IN, $amount, null, $description);
            $this->createTransactionRow($batchNo, $request->date, Transaction::TYPE_INCOME, $sourceAccount->id, Transaction::FLOW_IN, $amount, null, $description);

            $this->applyBalance($cashAccount, Transaction::FLOW_IN, $amount);
            $this->applyBalance($sourceAccount, Transaction::FLOW_IN, $amount);
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
        DB::commit();
    }

    private function createTransactionRow($batchNo, $date, $type, $accountId, $flow, $amount, $referenceId, $description)
    {
        $transaction = new Transaction();
        $transaction->batch_no = $batchNo;
        $transaction->date = $date;
        $transaction->type = $type;
        $transaction->account_id = $accountId;
        $transaction->flow = $flow;
        $transaction->amount = $amount;
        $transaction->reference_id = $referenceId;
        $transaction->description = $description;
        $transaction->created_by = Auth::id();
        $transaction->created_at = now();
        $transaction->updated_by = Auth::id();
        $transaction->updated_at = now();
        $transaction->save();
    }

    private function applyBalance(Account $account, int $flow, float $amount)
    {
        if ($flow === Transaction::FLOW_IN) {
            $account->available_balance += $amount;
        } else {
            $account->available_balance -= $amount;
        }

        $account->updated_by = Auth::id();
        $account->updated_at = now();
        $account->save();
    }
}
