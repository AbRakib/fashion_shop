<?php

namespace App\Services\Backend\Accounting;

use App\Models\Accounting\Account;
use App\Models\Accounting\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OpeningBalanceService
{
    public static function createOpeningBalanceTransactions($type, $reference_id, $name, $amount)
    {
        DB::beginTransaction();

        try {
            if ($type === 'product') {
                $accountType = Account::TYPE_INVENTORY;
                $flow = Transaction::FLOW_IN;
                $transactionType = Transaction::TYPE_OPENING_PRODUCT;
                $referenceDescription = 'Opening inventory for product: ' . $name;
            } elseif ($type === 'supplier') {
                $accountType = Account::TYPE_PAYABLE;
                $flow = Transaction::FLOW_IN;
                $transactionType = Transaction::TYPE_OPENING_SUPPLIER;
                $referenceDescription = 'Opening payable for supplier: ' . $name;
            } elseif ($type === 'customer') {
                $accountType = Account::TYPE_RECEIVABLE;
                $flow = Transaction::FLOW_IN;
                $transactionType = Transaction::TYPE_OPENING_CUSTOMER;
                $referenceDescription = 'Opening receivable for customer: ' . $name;
            } else {
                throw new \Exception('Invalid opening balance type.');
            }

            $account = Account::where('type', $accountType)
                ->where('deleted', Account::DELETED_NO)
                ->where('status', Account::STATUS_ACTIVE)
                ->orderByDesc('is_default')
                ->first();

            if (!$account) {
                throw new \Exception('Account not found.');
            }

            $batchNo = 'OPEN-' . now()->format('YmdHis') . '-' . $reference_id;

            $transaction = new Transaction();
            $transaction->batch_no = $batchNo;
            $transaction->date = now()->toDateString();
            $transaction->type = $transactionType;
            $transaction->account_id = $account->id;
            $transaction->flow = $flow;
            $transaction->amount = $amount;
            $transaction->reference_id = $reference_id;
            $transaction->description = $referenceDescription;
            $transaction->created_by = Auth::id();
            $transaction->created_at = now();
            $transaction->updated_by = Auth::id();
            $transaction->updated_at = now();
            $transaction->save();

            if ($flow === Transaction::FLOW_IN) {
                $account->available_balance += $amount;
            } else {
                $account->available_balance -= $amount;
            }
            $account->updated_by = Auth::id();
            $account->updated_at = now();
            $account->save();

        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }

        DB::commit();
    }
}
