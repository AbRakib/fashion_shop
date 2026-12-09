<?php

namespace App\Services\Backend\Purchase;

use App\Models\Accounting\Account;
use App\Models\Accounting\Transaction;
use App\Models\Purchase\Purchase;
use App\Models\Purchase\PurchasePayment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchasePaymentService
{
    public function getPaymentData($id){
        try {
            $data['purchase'] = Purchase::where('id', $id)
                ->where('status', Purchase::STATUS_ACTIVE)
                ->where('deleted', Purchase::DELETED_NO)
                ->where('payment_status', '!=', Purchase::PAYMENT_STATUS_PAID)
                ->first();

            if(!$data['purchase']){
                throw new \Exception('Purchase not found.');
            }

            $data['accounts'] = Account::where('type', Account::TYPE_CASH_BANK)
                ->where('deleted', Account::DELETED_NO)
                ->where('status', Account::STATUS_ACTIVE)
                ->get();
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
        return $data;
    }

    public function store($request, $id){
        $validated = $request->validate([
            'date' => 'required|date',
            'account_id' => 'required',
            'amount' => 'required|numeric'
        ]);
        
        DB::beginTransaction();
        try {
            $purchase = Purchase::where('id', $id)
                ->where('status', Purchase::STATUS_ACTIVE)
                ->where('deleted', Purchase::DELETED_NO)
                ->where('payment_status', '!=', Purchase::PAYMENT_STATUS_PAID)
                ->first();

            if(!$purchase){
                throw new \Exception('Purchase not found.');
            }

            if ($request->amount > $purchase->due_amount) {
                return  redirect()->back()->with(['failed' => ___("Your can't pay more then the due amount!")]);
            }

            $account = Account::where('type', Account::TYPE_CASH_BANK)
                ->where('id', $request->account_id)
                ->where('deleted', Account::DELETED_NO)
                ->where('status', Account::STATUS_ACTIVE)
                ->first();
            if(!$account){
                throw new \Exception('Account not found.');
            }

            $payableAccount = Account::where('type', Account::TYPE_PAYABLE)
                ->where('deleted', Account::DELETED_NO)
                ->where('status', Account::STATUS_ACTIVE)
                ->orderByDesc('is_default')
                ->first();
            if(!$payableAccount){
                throw new \Exception('Payable account not found.');
            }

            $purchase->paid_amount += $request->amount;
            $purchase->due_amount -= $request->amount;
            if($purchase->due_amount == 0){
                $purchase->payment_status = Purchase::PAYMENT_STATUS_PAID;
            }else {
                $purchase->payment_status = Purchase::PAYMENT_STATUS_PARTIAL;
            }
            $purchase->save();

            $reference_description = 'Purchase payment for - '. $purchase->supplier->name. '. #PUR-' . $purchase->purchase_no;
            $batchNo = 'PURPAY-' . $purchase->id . '-' . now()->format('YmdHis');

            $transaction = new Transaction();
            $transaction->batch_no = $batchNo;
            $transaction->date = $request->date;
            $transaction->type = Transaction::TYPE_PURCHASE_PAYMENT;
            $transaction->account_id = $account->id;
            $transaction->flow = Transaction::FLOW_OUT;
            $transaction->amount = $request->amount;
            $transaction->reference_id = $purchase->id;
            $transaction->description = $reference_description; 
            $transaction->created_by = Auth::id();
            $transaction->created_at = now();
            $transaction->updated_by = Auth::id();
            $transaction->updated_at = now();
            $transaction->save();

            $payableTransaction = new Transaction();
            $payableTransaction->batch_no = $batchNo;
            $payableTransaction->date = $request->date;
            $payableTransaction->type = Transaction::TYPE_PURCHASE_PAYMENT;
            $payableTransaction->account_id = $payableAccount->id;
            $payableTransaction->flow = Transaction::FLOW_OUT;
            $payableTransaction->amount = $request->amount;
            $payableTransaction->reference_id = $purchase->id;
            $payableTransaction->description = $reference_description;
            $payableTransaction->created_by = Auth::id();
            $payableTransaction->created_at = now();
            $payableTransaction->updated_by = Auth::id();
            $payableTransaction->updated_at = now();
            $payableTransaction->save();

            $account->available_balance -= $request->amount;
            $account->save();

            $payableAccount->available_balance -= $request->amount;
            $payableAccount->save();

            $purchase->supplier->current_balance -= $request->amount;
            $purchase->supplier->updated_by = Auth::id();
            $purchase->supplier->updated_at = now();
            $purchase->supplier->save();

            $purchasePayment = new PurchasePayment();
            $purchasePayment->purchase_id = $purchase->id;
            $purchasePayment->account_id = $request->account_id;
            $purchasePayment->transaction_id = $transaction->id;
            $purchasePayment->amount = $request->amount;
            $purchasePayment->date = $request->date;
            $purchasePayment->note = $request->note??null;
            $purchasePayment->created_by = Auth::id();
            $purchasePayment->created_at = now();
            $purchasePayment->updated_by = Auth::id();
            $purchasePayment->updated_at = now();
            $purchasePayment->save();

        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }

        DB::commit();
    }
}
