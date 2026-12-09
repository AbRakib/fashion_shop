<?php

namespace App\Services\Backend\Accounting;

use App\Models\Accounting\Account;
use App\Models\Accounting\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CashOutService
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

        $entries = Transaction::where('type', Transaction::TYPE_EXPENSE)
            ->where('flow', Transaction::FLOW_OUT)
            ->whereIn('account_id', $cashAccountIds)
            ->when($trxId, function ($query, $trxId) {
                $query->where('transaction_no', 'like', '%' . $trxId . '%');
            })
            ->when($dateFrom, fn($query, $dateFrom) => $query->whereDate('date', '>=', $dateFrom))
            ->when($dateTo, fn($query, $dateTo) => $query->whereDate('date', '<=', $dateTo))
            ->orderByDesc('id')
            ->paginate(config('commonData.paginate_limit'));

        $accountNames = Account::pluck('name', 'id');
        $targetAccountIds = Account::where('type', Account::TYPE_EXPENSE)
            ->where('deleted', Account::DELETED_NO)
            ->where('status', Account::STATUS_ACTIVE)
            ->pluck('id')
            ->merge(
                Account::where('type', Account::TYPE_OWNER_EQUITY)
                    ->where('slug', 'owner-drawings')
                    ->where('deleted', Account::DELETED_NO)
                    ->where('status', Account::STATUS_ACTIVE)
                    ->pluck('id')
            )
            ->unique()
            ->values();

        $counterpartAccountNames = [];
        $batchNos = $entries->getCollection()->pluck('batch_no')->filter()->unique()->values();
        if ($batchNos->isNotEmpty()) {
            $counterpartAccountIds = Transaction::where('type', Transaction::TYPE_EXPENSE)
                ->whereIn('batch_no', $batchNos)
                ->whereIn('account_id', $targetAccountIds)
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
            'targetAccounts' => Account::where('type', Account::TYPE_EXPENSE)
                ->where('deleted', Account::DELETED_NO)
                ->where('status', Account::STATUS_ACTIVE)
                ->orderBy('type')
                ->orderBy('name')
                ->get()
                ->merge(
                    Account::where('type', Account::TYPE_OWNER_EQUITY)
                        ->where('slug', 'owner-drawings')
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
            'target_account_id' => 'required|integer|different:cash_account_id',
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

            $targetAccount = Account::where('id', $request->target_account_id)
                ->where(function ($query) {
                    $query->where('type', Account::TYPE_EXPENSE)
                        ->orWhere(function ($q) {
                            $q->where('type', Account::TYPE_OWNER_EQUITY)
                                ->where('slug', 'owner-drawings');
                        });
                })
                ->where('deleted', Account::DELETED_NO)
                ->where('status', Account::STATUS_ACTIVE)
                ->first();
            if (!$targetAccount) {
                throw new \Exception('Target account not found.');
            }

            $amount = (float) $request->amount;
            $batchNo = 'COUT-' . now()->format('YmdHis') . '-' . Auth::id();
            $description = $request->description ?: 'Cash out entry';

            $this->createTransactionRow($batchNo, $request->date, Transaction::TYPE_EXPENSE, $cashAccount->id, Transaction::FLOW_OUT, $amount, null, $description);
            $this->createTransactionRow($batchNo, $request->date, Transaction::TYPE_EXPENSE, $targetAccount->id, Transaction::FLOW_OUT, $amount, null, $description);

            $this->applyBalance($cashAccount, Transaction::FLOW_OUT, $amount);
            $this->applyBalance($targetAccount, Transaction::FLOW_OUT, $amount);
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
        if (
            $account->type === Account::TYPE_EXPENSE ||
            ($account->type === Account::TYPE_OWNER_EQUITY && $account->slug === 'owner-drawings')
        ) {
            $account->available_balance += $amount;
        } elseif ($flow === Transaction::FLOW_IN) {
            $account->available_balance += $amount;
        } else {
            $account->available_balance -= $amount;
        }

        $account->updated_by = Auth::id();
        $account->updated_at = now();
        $account->save();
    }
}
