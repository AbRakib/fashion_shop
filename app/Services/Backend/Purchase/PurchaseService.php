<?php

namespace App\Services\Backend\Purchase;

use App\Models\Accounting\Account;
use App\Models\Accounting\Transaction;
use App\Models\Products\Product;
use App\Models\Products\ProductVariation;
use App\Models\Purchase\Purchase;
use App\Models\Purchase\PurchaseDetails;
use App\Models\Purchase\PurchasePayment;
use App\Models\Purchase\Supplier;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseService
{
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }
    public function indexFilteredData($request) {
        $keyword = $request->keyword_filtered;
        $data['purchases'] = Purchase::with('supplier', 'details')
            ->where('deleted', Purchase::DELETED_NO)
            ->where('status', Purchase::STATUS_ACTIVE)
            ->when($keyword, function ($query, $keyword) {
                $query->where('purchase_no', 'like', '%' . $keyword . '%');
            })
            ->latest()
            ->paginate($this->paginate_limit);
        return $data;
    }

    public function getSupplierData($request)
    {
        $search_keyword = $request->q ?? null;
        $data['suppliers'] = Supplier::where('status', Supplier::STATUS_ACTIVE)
            ->where('deleted', Supplier::DELETED_NO)
            ->when($search_keyword, function ($q) use ($search_keyword) {
                $q->where(function ($j) use ($search_keyword) {
                    $j->where('name', 'LIKE', '%' . $search_keyword . '%')
                        ->orWhere('company_name', 'LIKE', '%' . $search_keyword . '%')
                        ->orWhere('phone', 'LIKE', '%' . $search_keyword . '%');
                });
            })
            ->get()
            ->map(function ($supplier) {
                return [
                    'id' => $supplier->id,
                    'name' => $supplier->name ?? '',
                    'company_name' => $supplier->company_name ?? '',
                    'phone' => $supplier->phone ?? '',
                    'image' => $supplier->show_image ?? null,
                ];
            });

        return $data;
    }

    public function getProducts()
    {
        $data['variations'] = ProductVariation::with('product.productImages')
            ->where('status', ProductVariation::STATUS_ACTIVE)
            ->where('deleted', ProductVariation::DELETED_NO)
            ->orderBy('id', 'DESC')
            ->get()
            ->map(function ($variation) {
                return [
                    'id' => $variation->id,
                    'product_id' => $variation->product_id ?? '',
                    'image' => $variation->product?->productImages->first()?->show_image ?? asset('/images/default.png'),
                    'name' => $variation->name ?? '',
                    'product_name' => $variation->full_name ?? '',
                    'sku' => $variation->sku ?? '',
                    'type' => $variation->type ?? '',
                    'cost_price' => format_number($variation->cost_price) ?? 0,
                    'sell_price' => format_number($variation->sell_price) ?? 0,
                ];
            });

        return $data;
    }

    public function editData($id)
    {
        $purchase = Purchase::with(['supplier', 'details.product', 'details.variation'])
            ->where('id', $id)
            ->where('deleted', Purchase::DELETED_NO)
            ->where('status', Purchase::STATUS_ACTIVE)
            ->first();

        if (! $purchase) {
            throw new \Exception('Purchase not found.');
        }

        $this->ensurePurchaseIsEditable($purchase, 'edit');

        return [
            'purchase' => $purchase,
            'initialSelectedSupplier' => $purchase->supplier ? [
                'id' => $purchase->supplier->id,
                'name' => $purchase->supplier->name ?? '',
                'company_name' => $purchase->supplier->company_name ?? '',
                'phone' => $purchase->supplier->phone ?? '',
                'image' => $purchase->supplier->show_image ?? null,
            ] : null,
            'initialCartItems' => $purchase->details->map(function ($detail) {
                return [
                    'id' => (int) $detail->variation_id,
                    'product_id' => (int) $detail->product_id,
                    'name' => $detail->variation->full_name ?? $detail->variation->name ?? $detail->product->name ?? 'Product',
                    'sku' => $detail->variation->sku ?? '',
                    'type' => $detail->variation->type ?? null,
                    'qty' => (float) $detail->qty,
                    'cost_price' => (float) $detail->cost_price,
                    'sell_price' => (float) $detail->sell_price,
                    'subtotal' => (float) $detail->subtotal,
                ];
            })->values(),
        ];
    }

    public function store($request)
    {
        $request->validate([
            'supplier_id' => 'required',
            'purchase_date' => 'required'
        ]);
        // dd($request->all());
        DB::beginTransaction();
        try {
            $purchase = new Purchase();
            $purchase->supplier_id = $request->supplier_id;
            $purchase->purchase_date = $request->purchase_date;
            $purchase->payment_date = $request->payment_date;
            $purchase->subtotal = 0;
            $purchase->paid_amount = 0;
            $purchase->due_amount = 0;
            $purchase->payment_status = 0;
            $purchase->note = $request->purchase_note ?? null;
            $purchase->created_at = Carbon::now();
            $purchase->created_by = Auth::id();
            $purchase->save();

            $subtotal_amount = 0;
            if (isset($request->product_id) && is_array($request->product_id)) {
                foreach ($request->product_id as $serial => $product) {

                    $variation_id = $request->variation_id[$serial];
                    $product_id = $request->product_id[$serial];
                    $qty = $request->qty[$serial];
                    $cost_price = $request->cost_price[$serial];
                    $sell_price = $request->sell_price[$serial];

                    $variation = ProductVariation::where('id', $variation_id)
                        ->where('product_id', $product_id)
                        ->where('deleted', ProductVariation::DELETED_NO)
                        ->where('status', ProductVariation::STATUS_ACTIVE)
                        ->first();

                    if (empty($variation)) {
                        continue;
                    }

                    $product = Product::where('id', $product_id)
                        ->where('deleted', Product::DELETED_NO)
                        ->where('status', Product::STATUS_ACTIVE)
                        ->first();

                    if(empty($product)) {
                        continue;
                    }

                    $variation->purchase_qty += $qty;
                    $variation->available_qty += $qty;
                    $variation->save();

                    $product->purchase_qty += $qty;
                    $product->available_qty += $qty;
                    $product->save();

                    $details_subtotal = $qty * $cost_price;
                    $details = new PurchaseDetails();
                    $details->purchase_id = $purchase->id;
                    $details->product_id = $product_id;
                    $details->variation_id = $variation_id;
                    do {
                        $barcode = mt_rand(100000, 999999);
                    } while (PurchaseDetails::where('barcode', $barcode)->exists());

                    $details->barcode = $barcode;
                    $details->cost_price = $cost_price;
                    $details->sell_price = $sell_price;
                    $details->purchase_qty = $qty;
                    $details->qty = $qty;
                    $details->available_qty = $qty;
                    $details->subtotal = $details_subtotal;
                    $details->expire_date = null;
                    $details->status = 1;
                    $details->created_by = Auth::user()->id;
                    $details->updated_by = Auth::user()->id;
                    $details->created_at = Carbon::now();
                    $details->updated_at = Carbon::now();
                    $details->save();

                    $subtotal_amount += $details_subtotal;
                }
            }

            $purchase->subtotal = $subtotal_amount;
            $purchase->total_amount = $subtotal_amount;
            $purchase->payable_amount    = $subtotal_amount;
            $purchase->due_amount = $subtotal_amount;
            $lastPurchase = Purchase::latest('id')->first();
            $purchase->purchase_no = $lastPurchase ? $lastPurchase->purchase_no + 1 : 1001;
            $purchase->updated_at = Carbon::now();
            $purchase->updated_by = Auth::user()->id;
            $purchase->save();

            $payableAccount = Account::where('type', Account::TYPE_PAYABLE)
                ->where('deleted', Account::DELETED_NO)
                ->where('status', Account::STATUS_ACTIVE)
                ->orderByDesc('is_default')
                ->first();
            $inventoryAccount = Account::where('type', Account::TYPE_INVENTORY)
                ->where('deleted', Account::DELETED_NO)
                ->where('status', Account::STATUS_ACTIVE)
                ->orderByDesc('is_default')
                ->first();

            if (!$payableAccount || !$inventoryAccount) {
                throw new \Exception('Required inventory/payable account not found.');
            }

            $batchNo = 'PUR-' . $purchase->id . '-' . now()->format('YmdHis');
            $description = 'Purchase created. #PUR-' . $purchase->purchase_no;

            $inventoryTransaction = new Transaction();
            $inventoryTransaction->batch_no = $batchNo;
            $inventoryTransaction->date = Carbon::parse($purchase->purchase_date)->toDateString();
            $inventoryTransaction->type = Transaction::TYPE_PURCHASE;
            $inventoryTransaction->account_id = $inventoryAccount->id;
            $inventoryTransaction->flow = Transaction::FLOW_IN;
            $inventoryTransaction->amount = $subtotal_amount;
            $inventoryTransaction->reference_id = $purchase->id;
            $inventoryTransaction->description = $description;
            $inventoryTransaction->created_by = Auth::id();
            $inventoryTransaction->created_at = now();
            $inventoryTransaction->updated_by = Auth::id();
            $inventoryTransaction->updated_at = now();
            $inventoryTransaction->save();

            $payableTransaction = new Transaction();
            $payableTransaction->batch_no = $batchNo;
            $payableTransaction->date = Carbon::parse($purchase->purchase_date)->toDateString();
            $payableTransaction->type = Transaction::TYPE_PURCHASE;
            $payableTransaction->account_id = $payableAccount->id;
            $payableTransaction->flow = Transaction::FLOW_IN;
            $payableTransaction->amount = $subtotal_amount;
            $payableTransaction->reference_id = $purchase->id;
            $payableTransaction->description = $description;
            $payableTransaction->created_by = Auth::id();
            $payableTransaction->created_at = now();
            $payableTransaction->updated_by = Auth::id();
            $payableTransaction->updated_at = now();
            $payableTransaction->save();

            $inventoryAccount->available_balance += $subtotal_amount;
            $inventoryAccount->save();

            $payableAccount->available_balance += $subtotal_amount;
            $payableAccount->save();

            $supplier = $purchase->supplier;
            if ($supplier) {
                $supplier->current_balance += $subtotal_amount;
                $supplier->updated_by = Auth::id();
                $supplier->updated_at = now();
                $supplier->save();
            }
        } catch (\Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
        DB::commit();
        return true;
    }

    public function update($request, $id)
    {
        $request->validate([
            'supplier_id' => 'required',
            'purchase_date' => 'required',
        ]);

        DB::beginTransaction();

        try {
            $purchase = Purchase::with(['supplier', 'details'])
                ->where('id', $id)
                ->where('deleted', Purchase::DELETED_NO)
                ->where('status', Purchase::STATUS_ACTIVE)
                ->first();

            if (! $purchase) {
                throw new \Exception('Purchase not found.');
            }

            $this->ensurePurchaseIsEditable($purchase, 'update');

            if ((string) $request->supplier_id !== (string) $purchase->supplier_id) {
                throw new \Exception('The supplier cannot be changed when editing a purchase.');
            }

            $oldTotal = (float) ($purchase->payable_amount ?? 0);
            $oldSupplier = $purchase->supplier;
            $oldDetails = $purchase->details;

            $purchaseTransactions = Transaction::where('type', Transaction::TYPE_PURCHASE)
                ->where('reference_id', $purchase->id)
                ->where('deleted', Transaction::DELETED_NO)
                ->get();

            $inventoryTransaction = $purchaseTransactions->first(function ($transaction) {
                $account = Account::find($transaction->account_id);
                return $account && (int) $account->type === Account::TYPE_INVENTORY;
            });

            $payableTransaction = $purchaseTransactions->first(function ($transaction) {
                $account = Account::find($transaction->account_id);
                return $account && (int) $account->type === Account::TYPE_PAYABLE;
            });

            if (! $inventoryTransaction || ! $payableTransaction) {
                throw new \Exception('Purchase transactions not found.');
            }

            $inventoryAccount = Account::find($inventoryTransaction->account_id);
            $payableAccount = Account::find($payableTransaction->account_id);

            if (! $inventoryAccount || ! $payableAccount) {
                throw new \Exception('Purchase accounts not found.');
            }

            $this->rollbackPurchaseStock($oldDetails);
            $this->softDeletePurchaseDetails($oldDetails);

            $inventoryAccount->available_balance -= $oldTotal;
            $inventoryAccount->save();

            $payableAccount->available_balance -= $oldTotal;
            $payableAccount->save();

            if ($oldSupplier) {
                $oldSupplier->current_balance -= $oldTotal;
                $oldSupplier->updated_by = Auth::id();
                $oldSupplier->updated_at = now();
                $oldSupplier->save();
            }

            $purchase->purchase_date = $request->purchase_date;
            $purchase->payment_date = $request->payment_date;
            $purchase->subtotal = 0;
            $purchase->total_amount = 0;
            $purchase->payable_amount = 0;
            $purchase->paid_amount = 0;
            $purchase->due_amount = 0;
            $purchase->payment_status = Purchase::PAYMENT_STATUS_UNPAID;
            $purchase->note = $request->purchase_note ?? null;
            $purchase->updated_at = now();
            $purchase->updated_by = Auth::id();
            $purchase->save();

            $subtotalAmount = $this->storePurchaseDetails($purchase, $request);

            $purchase->subtotal = $subtotalAmount;
            $purchase->total_amount = $subtotalAmount;
            $purchase->payable_amount = $subtotalAmount;
            $purchase->due_amount = $subtotalAmount;
            $purchase->updated_at = now();
            $purchase->updated_by = Auth::id();
            $purchase->save();

            $description = 'Purchase updated. #PUR-' . $purchase->purchase_no;

            $inventoryTransaction->date = Carbon::parse($purchase->purchase_date)->toDateString();
            $inventoryTransaction->amount = $subtotalAmount;
            $inventoryTransaction->description = $description;
            $inventoryTransaction->updated_by = Auth::id();
            $inventoryTransaction->updated_at = now();
            $inventoryTransaction->save();

            $payableTransaction->date = Carbon::parse($purchase->purchase_date)->toDateString();
            $payableTransaction->amount = $subtotalAmount;
            $payableTransaction->description = $description;
            $payableTransaction->updated_by = Auth::id();
            $payableTransaction->updated_at = now();
            $payableTransaction->save();

            $inventoryAccount->available_balance += $subtotalAmount;
            $inventoryAccount->save();

            $payableAccount->available_balance += $subtotalAmount;
            $payableAccount->save();

            $supplier = Supplier::where('id', $purchase->supplier_id)
                ->where('deleted', Supplier::DELETED_NO)
                ->where('status', Supplier::STATUS_ACTIVE)
                ->first();

            if ($supplier) {
                $supplier->current_balance += $subtotalAmount;
                $supplier->updated_by = Auth::id();
                $supplier->updated_at = now();
                $supplier->save();
            }
        } catch (\Exception $exception) {
            DB::rollBack();
            throw $exception;
        }

        DB::commit();
        return true;
    }

    public function delete($id)
    {
        DB::beginTransaction();

        try {
            $purchase = Purchase::with(['supplier', 'details'])
                ->where('id', $id)
                ->where('deleted', Purchase::DELETED_NO)
                ->where('status', Purchase::STATUS_ACTIVE)
                ->first();

            if (! $purchase) {
                throw new \Exception('Purchase not found.');
            }

            $this->ensurePurchaseIsEditable($purchase, 'delete');

            $oldTotal = (float) ($purchase->payable_amount ?? 0);

            $this->rollbackPurchaseStock($purchase->details);
            $this->softDeletePurchaseDetails($purchase->details);

            $purchaseTransactions = Transaction::where('type', Transaction::TYPE_PURCHASE)
                ->where('reference_id', $purchase->id)
                ->where('deleted', Transaction::DELETED_NO)
                ->get();

            foreach ($purchaseTransactions as $transaction) {
                $account = Account::find($transaction->account_id);
                if ($account) {
                    $account->available_balance -= $oldTotal;
                    $account->save();
                }

                $transaction->deleted = Transaction::DELETED_YES;
                $transaction->deleted_by = Auth::id();
                $transaction->deleted_at = now();
                $transaction->updated_by = Auth::id();
                $transaction->updated_at = now();
                $transaction->save();
            }

            if ($purchase->supplier) {
                $purchase->supplier->current_balance -= $oldTotal;
                $purchase->supplier->updated_by = Auth::id();
                $purchase->supplier->updated_at = now();
                $purchase->supplier->save();
            }

            $purchase->deleted = Purchase::DELETED_YES;
            $purchase->deleted_by = Auth::id();
            $purchase->deleted_at = now();
            $purchase->updated_by = Auth::id();
            $purchase->updated_at = now();
            $purchase->save();
        } catch (\Exception $exception) {
            DB::rollBack();
            throw $exception;
        }

        DB::commit();
        return true;
    }

    protected function ensurePurchaseIsEditable($purchase, $action = 'edit')
    {
        if ((float) ($purchase->paid_amount ?? 0) > 0 || (int) $purchase->payment_status !== Purchase::PAYMENT_STATUS_UNPAID) {
            throw new \Exception('Only unpaid purchases can be edited or deleted.');
        }

        $hasPayment = PurchasePayment::where('purchase_id', $purchase->id)
            ->where('deleted', PurchasePayment::DELETED_NO)
            ->where('status', PurchasePayment::STATUS_ACTIVE)
            ->exists();

        if ($hasPayment) {
            throw new \Exception('This purchase already has payment records and cannot be modified.');
        }

        foreach ($purchase->details as $detail) {
            if ((float) ($detail->sell_qty ?? 0) > 0) {
                throw new \Exception("Order already created with this purchase product. You can't edit this purchase.");
            }

            if ((float) ($detail->return_qty ?? 0) > 0 || (float) ($detail->available_qty ?? 0) < (float) ($detail->qty ?? 0)) {
                throw new \Exception('This purchase already has stock movement and cannot be edited or deleted.');
            }
        }
    }

    protected function rollbackPurchaseStock($details)
    {
        foreach ($details as $detail) {
            $variation = ProductVariation::where('id', $detail->variation_id)
                ->where('deleted', ProductVariation::DELETED_NO)
                ->where('status', ProductVariation::STATUS_ACTIVE)
                ->first();

            if ($variation) {
                $variation->purchase_qty -= (float) $detail->qty;
                $variation->available_qty -= (float) $detail->available_qty;
                $variation->save();
            }

            $product = Product::where('id', $detail->product_id)
                ->where('deleted', Product::DELETED_NO)
                ->where('status', Product::STATUS_ACTIVE)
                ->first();

            if ($product) {
                $product->purchase_qty -= (float) $detail->qty;
                $product->available_qty -= (float) $detail->available_qty;
                $product->save();
            }
        }
    }

    protected function softDeletePurchaseDetails($details)
    {
        foreach ($details as $detail) {
            $detail->deleted = PurchaseDetails::DELETED_YES;
            $detail->deleted_by = Auth::id();
            $detail->deleted_at = now();
            $detail->updated_by = Auth::id();
            $detail->updated_at = now();
            $detail->save();
        }
    }

    protected function storePurchaseDetails($purchase, $request)
    {
        $subtotalAmount = 0;

        if (! isset($request->product_id) || ! is_array($request->product_id)) {
            return $subtotalAmount;
        }

        foreach ($request->product_id as $serial => $product) {
            $variationId = $request->variation_id[$serial] ?? null;
            $productId = $request->product_id[$serial] ?? null;
            $qty = (float) ($request->qty[$serial] ?? 0);
            $costPrice = (float) ($request->cost_price[$serial] ?? 0);
            $sellPrice = (float) ($request->sell_price[$serial] ?? 0);

            $variation = ProductVariation::where('id', $variationId)
                ->where('product_id', $productId)
                ->where('deleted', ProductVariation::DELETED_NO)
                ->where('status', ProductVariation::STATUS_ACTIVE)
                ->first();

            if (empty($variation) || $qty <= 0) {
                continue;
            }

            $product = Product::where('id', $productId)
                ->where('deleted', Product::DELETED_NO)
                ->where('status', Product::STATUS_ACTIVE)
                ->first();

            if (empty($product)) {
                continue;
            }

            $variation->purchase_qty += $qty;
            $variation->available_qty += $qty;
            $variation->save();

            $product->purchase_qty += $qty;
            $product->available_qty += $qty;
            $product->save();

            $detailsSubtotal = $qty * $costPrice;

            $details = new PurchaseDetails();
            $details->purchase_id = $purchase->id;
            $details->product_id = $productId;
            $details->variation_id = $variationId;

            do {
                $barcode = mt_rand(100000, 999999);
            } while (PurchaseDetails::where('barcode', $barcode)->exists());

            $details->barcode = $barcode;
            $details->cost_price = $costPrice;
            $details->sell_price = $sellPrice;
            $details->purchase_qty = $qty;
            $details->qty = $qty;
            $details->available_qty = $qty;
            $details->subtotal = $detailsSubtotal;
            $details->expire_date = null;
            $details->status = PurchaseDetails::STATUS_ACTIVE;
            $details->created_by = Auth::id();
            $details->updated_by = Auth::id();
            $details->created_at = now();
            $details->updated_at = now();
            $details->save();

            $subtotalAmount += $detailsSubtotal;
        }

        return $subtotalAmount;
    }
}
