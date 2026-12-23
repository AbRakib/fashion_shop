<?php
namespace App\Services\Backend\Order;

use App\Models\Accounting\Account;
use App\Models\Accounting\Transaction;
use App\Models\Currier;
use App\Models\Order\Order;
use App\Models\Order\OrderDetail;
use App\Models\Order\OrderPayment;
use App\Models\Products\Product;
use App\Models\Products\ProductVariation;
use App\Models\Purchase\PurchaseDetails;
use App\Models\Sales\Customer;
use App\Models\Settings\DeliveryCharge;
use App\Models\Settings\PaymentMethod;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OrderService {
    public $paginate_limit;

    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $keyword_filtered = $request->keyword_filtered;
        $orders = Order::with(['customer', 'orderItems.product', 'orderItems.variation.details.variationTemplate', 'orderItems.variation.details.variationTemplateValue'])
            ->where('deleted', Order::DELETED_NO)
            ->where(function ($q) use ($keyword_filtered) {
                if ($keyword_filtered != '') {
                    $q->where('order_no', 'like', '%' . $keyword_filtered . '%')
                        ->orWhereHas('customer', function ($customerQuery) use ($keyword_filtered) {
                            $customerQuery->where('name', 'like', '%' . $keyword_filtered . '%')
                                ->orWhere('phone', 'like', '%' . $keyword_filtered . '%');
                        });
                }
            })
            ->latest()
            ->paginate($this->paginate_limit);

        $orders->setCollection(
            $orders->getCollection()->map(function ($order) {
                $order->modal_order_payload = $this->buildOrderPayload($order);
                return $order;
            })
        );

        $data['orders'] = $orders;
        return $data;
    }

    public function createData(): array {
        return [
            'deliveryCharges' => DeliveryCharge::where('deleted', DeliveryCharge::DELETED_NO)
                ->where('status', DeliveryCharge::STATUS_ACTIVE)
                ->orderBy('id')
                ->get(),
            'paymentMethods' => PaymentMethod::where('deleted', PaymentMethod::DELETED_NO)
                ->where('status', PaymentMethod::STATUS_ACTIVE)
                ->orderBy('id')
                ->get(),
        ];
    }

    public function getCustomerData($request): array {
        $keyword = trim((string) ($request->q ?? ''));

        $customers = Customer::where('deleted', Customer::DELETED_NO)
            ->where('status', Customer::STATUS_ACTIVE)
            ->where(function ($query) use ($keyword) {
                if ($keyword !== '') {
                    $query->where('name', 'like', '%' . $keyword . '%')
                        ->orWhere('phone', 'like', '%' . $keyword . '%')
                        ->orWhere('email', 'like', '%' . $keyword . '%');
                }
            })
            ->latest()
            ->limit(30)
            ->get()
            ->map(function ($customer) {
                return [
                    'id' => $customer->id,
                    'name' => $customer->name ?? '',
                    'phone' => $customer->phone ?? '',
                    'email' => $customer->email ?? '',
                    'address' => $customer->address ?? '',
                    'image' => $customer->show_image ?? null,
                ];
            });

        return ['customers' => $customers];
    }

    public function getProducts($request): array {
        $keyword = trim((string) ($request->q ?? ''));

        $variations = ProductVariation::with(['product.productImages', 'details.variationTemplate', 'details.variationTemplateValue'])
            ->where('status', ProductVariation::STATUS_ACTIVE)
            ->where('deleted', ProductVariation::DELETED_NO)
            ->where('available_qty', '>', 0)
            ->where(function ($query) use ($keyword) {
                if ($keyword !== '') {
                    $query->where('name', 'like', '%' . $keyword . '%')
                        ->orWhere('sku', 'like', '%' . $keyword . '%')
                        ->orWhereHas('product', function ($productQuery) use ($keyword) {
                            $productQuery->where('name', 'like', '%' . $keyword . '%')
                                ->orWhere('sku', 'like', '%' . $keyword . '%');
                        });
                }
            })
            ->orderBy('id', 'DESC')
            ->limit(80)
            ->get()
            ->map(function ($variation) {
                $fifoAvailableQty = (int) PurchaseDetails::where('variation_id', $variation->id)
                    ->where('available_qty', '>', 0)
                    ->where('status', PurchaseDetails::STATUS_ACTIVE)
                    ->where('deleted', PurchaseDetails::DELETED_NO)
                    ->sum('available_qty');
                $availableQty = min((int) ($variation->available_qty ?? 0), $fifoAvailableQty);

                return [
                    'id' => $variation->id,
                    'product_id' => $variation->product_id,
                    'image' => $variation->product?->productImages->first()?->show_image ?? asset('/images/default.png'),
                    'name' => $variation->full_name ?? $variation->name,
                    'sku' => $variation->sku ?? optional($variation->product)->sku ?? '',
                    'cost_price' => (float) ($variation->cost_price ?? optional($variation->product)->cost_price ?? 0),
                    'sell_price' => (float) ($variation->sell_price ?? optional($variation->product)->sell_price ?? 0),
                    'available_qty' => $availableQty,
                ];
            })
            ->filter(fn ($variation) => $variation['available_qty'] > 0)
            ->values();

        return ['variations' => $variations];
    }

    public function store(Request $request) {
        $request->validate([
            'customer_id' => 'required|integer',
            'payment_method_id' => 'required|integer',
            'delivery_charge_id' => 'required|integer',
            'delivery_charge_amount' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'order_date' => 'required|date',
            'order_note' => 'nullable|string|max:1000',
            'variation_id' => 'required|array|min:1',
            'variation_id.*' => 'required|integer',
            'qty' => 'required|array|min:1',
            'qty.*' => 'required|integer|min:1',
            'sell_price' => 'required|array|min:1',
            'sell_price.*' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            $customer = Customer::where('id', $request->customer_id)
                ->where('deleted', Customer::DELETED_NO)
                ->where('status', Customer::STATUS_ACTIVE)
                ->first();

            if (! $customer) {
                throw new \Exception('Customer not found');
            }

            $paymentMethod = PaymentMethod::where('id', $request->payment_method_id)
                ->where('deleted', PaymentMethod::DELETED_NO)
                ->where('status', PaymentMethod::STATUS_ACTIVE)
                ->first();

            if (! $paymentMethod) {
                throw new \Exception('Payment method not found');
            }

            $deliveryCharge = DeliveryCharge::where('id', $request->delivery_charge_id)
                ->where('deleted', DeliveryCharge::DELETED_NO)
                ->where('status', DeliveryCharge::STATUS_ACTIVE)
                ->first();

            if (! $deliveryCharge) {
                throw new \Exception('Delivery charge not found');
            }

            $shippingCost = round((float) ($request->delivery_charge_amount ?? ($deliveryCharge->amount ?? 0)), 2);
            $subtotal = 0;
            $totalQty = 0;
            $allocatedItems = [];
            $variationIds = collect($request->variation_id)->map(fn ($id) => (int) $id)->values();
            if ($variationIds->unique()->count() !== $variationIds->count()) {
                throw new \Exception('Duplicate products are not allowed in the same order. Please update the item quantity instead.');
            }
            $variations = ProductVariation::with('product')
                ->whereIn('id', $variationIds)
                ->where('deleted', ProductVariation::DELETED_NO)
                ->where('status', ProductVariation::STATUS_ACTIVE)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $products = Product::whereIn('id', $variations->pluck('product_id')->filter()->unique())
                ->where('deleted', Product::DELETED_NO)
                ->where('status', Product::STATUS_ACTIVE)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($variationIds as $index => $variationId) {
                $variation = $variations->get($variationId);
                $product = $variation ? $products->get($variation->product_id) : null;
                $qty = (int) ($request->qty[$index] ?? 0);
                $sellPrice = round((float) ($request->sell_price[$index] ?? 0), 2);

                if (! $variation || ! $product) {
                    throw new \Exception('Selected product was not found');
                }

                if ($qty <= 0) {
                    throw new \Exception('Invalid quantity for ' . ($variation->full_name ?? $variation->name));
                }

                if ((int) $variation->available_qty < $qty) {
                    throw new \Exception('Insufficient variation stock for ' . ($variation->full_name ?? $variation->name));
                }

                $purchaseDetails = PurchaseDetails::where('variation_id', $variationId)
                    ->where('available_qty', '>', 0)
                    ->where('status', PurchaseDetails::STATUS_ACTIVE)
                    ->where('deleted', PurchaseDetails::DELETED_NO)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $remainingQty = $qty;
                foreach ($purchaseDetails as $purchaseDetail) {
                    if ($remainingQty <= 0) {
                        break;
                    }

                    $takeQty = min($remainingQty, (int) $purchaseDetail->available_qty);
                    if ($takeQty <= 0) {
                        continue;
                    }

                    $allocatedItems[] = [
                        'product' => $product,
                        'variation' => $variation,
                        'purchase_detail' => $purchaseDetail,
                        'qty' => $takeQty,
                        'sell_price' => $sellPrice,
                        'purchase_price' => (float) ($purchaseDetail->cost_price ?? 0),
                    ];

                    $remainingQty -= $takeQty;
                }

                if ($remainingQty > 0) {
                    throw new \Exception('Insufficient FIFO purchase stock for ' . ($variation->full_name ?? $variation->name));
                }

                $subtotal += $qty * $sellPrice;
                $totalQty += $qty;
            }

            if (empty($allocatedItems)) {
                throw new \Exception('Please add at least 1 item');
            }

            $discount = round((float) ($request->discount ?? 0), 2);
            if ($discount > $subtotal) {
                throw new \Exception('Discount cannot be greater than subtotal');
            }
            $grandTotal = round(max(0, $subtotal - $discount) + $shippingCost, 2);

            $order = new Order();
            $order->order_no = $this->nextOrderNo();
            $order->customer_id = $customer->id;
            $order->shipping_method_id = $deliveryCharge->id ?? 0;
            $order->payment_method_id = $paymentMethod->id;
            $order->invoice_status = Order::ORDER_STATUS_PENDING;
            $order->order_date = $request->order_date;
            $order->subtotal = round($subtotal, 2);
            $order->discount = $discount;
            $order->shipping_cost = $shippingCost;
            $order->total = $grandTotal;
            $order->due_amount = $grandTotal;
            $order->is_dispatch = Order::IS_DISPATCH_NO;
            $order->order_note = $request->order_note;
            $order->status = Order::STATUS_ACTIVE;
            $order->created_by = Auth::id();
            $order->created_at = now();
            $order->updated_by = Auth::id();
            $order->updated_at = now();
            $order->save();

            foreach ($allocatedItems as $allocatedItem) {
                $lineQty = (int) $allocatedItem['qty'];
                $sellPrice = (float) $allocatedItem['sell_price'];
                $purchasePrice = (float) $allocatedItem['purchase_price'];
                $purchaseDetail = $allocatedItem['purchase_detail'];
                $variation = $allocatedItem['variation'];
                $product = $allocatedItem['product'];

                $detail = new OrderDetail();
                $detail->order_id = $order->id;
                $detail->product_id = $product->id;
                $detail->variation_id = $variation->id;
                $detail->purchase_id = $purchaseDetail->id;
                $detail->purchase_price = $purchasePrice;
                $detail->sell_price = $sellPrice;
                $detail->qty = $lineQty;
                $detail->total_amount = round($lineQty * $sellPrice, 2);
                $detail->status = OrderDetail::STATUS_ACTIVE;
                $detail->created_by = Auth::id();
                $detail->created_at = now();
                $detail->updated_by = Auth::id();
                $detail->updated_at = now();
                $detail->save();

            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function nextOrderNo(): int {
        $lastOrder = Order::where('deleted', Order::DELETED_NO)
            ->orderByDesc('order_no')
            ->lockForUpdate()
            ->first(['order_no']);
        $lastOrderNo = (int) ($lastOrder->order_no ?? 0);

        return $lastOrderNo > 0 ? $lastOrderNo + 1 : 1000;
    }

    private function createConfirmedInvoiceTransactions(Order $order, float $cogsAmount): void {
        $salesAccount = Account::where('type', Account::TYPE_SALES)
            ->where('deleted', Account::DELETED_NO)
            ->where('status', Account::STATUS_ACTIVE)
            ->orderByDesc('is_default')
            ->first();

        $receivableAccount = Account::where('type', Account::TYPE_RECEIVABLE)
            ->where('deleted', Account::DELETED_NO)
            ->where('status', Account::STATUS_ACTIVE)
            ->orderByDesc('is_default')
            ->first();

        $inventoryAccount = Account::where('type', Account::TYPE_INVENTORY)
            ->where('deleted', Account::DELETED_NO)
            ->where('status', Account::STATUS_ACTIVE)
            ->orderByDesc('is_default')
            ->first();

        $cogsAccount = Account::where('type', Account::TYPE_COGS)
            ->where('deleted', Account::DELETED_NO)
            ->where('status', Account::STATUS_ACTIVE)
            ->orderByDesc('is_default')
            ->first();

        if (! $salesAccount || ! $receivableAccount || ! $inventoryAccount || ! $cogsAccount) {
            throw new \Exception('Required account(s) not found for sales, receivable, inventory or COGS.');
        }

        $batchNo = 'INV-' . $order->order_no;
        $description = 'Invoice created. #INV-' . $order->order_no;
        $transactionDate = $order->order_date ? Carbon::parse($order->order_date)->toDateString() : now()->toDateString();
        $invoiceAmount = (float) ($order->total ?? 0);

        $this->createOrderTransaction($batchNo, $transactionDate, Transaction::TYPE_INVOICE, $receivableAccount->id, Transaction::FLOW_IN, $invoiceAmount, $order->id, $description);
        $this->createOrderTransaction($batchNo, $transactionDate, Transaction::TYPE_INVOICE, $salesAccount->id, Transaction::FLOW_IN, $invoiceAmount, $order->id, $description);
        $this->createOrderTransaction($batchNo, $transactionDate, Transaction::TYPE_INVOICE, $inventoryAccount->id, Transaction::FLOW_OUT, $cogsAmount, $order->id, $description);
        $this->createOrderTransaction($batchNo, $transactionDate, Transaction::TYPE_INVOICE, $cogsAccount->id, Transaction::FLOW_OUT, $cogsAmount, $order->id, $description);

        $this->applyBalance($receivableAccount, Transaction::FLOW_IN, $invoiceAmount);
        $this->applyBalance($salesAccount, Transaction::FLOW_IN, $invoiceAmount);
        $this->applyBalance($inventoryAccount, Transaction::FLOW_OUT, $cogsAmount);
        $this->applyBalance($cogsAccount, Transaction::FLOW_IN, $cogsAmount);
    }

    private function buildOrderPayload(Order $order): array {
        return [
            'order_no' => $order->order_no,
            'date' => $order->order_date ? date('d M Y', strtotime($order->order_date)) : '',
            'customer_name' => $order->customer->name ?? 'N/A',
            'customer_phone' => $order->customer->phone ?? 'N/A',
            'customer_address' => $order->customer->address ?? 'N/A',
            'status' => $order::INVOICE_STATUSS[$order->invoice_status] ?? 'Pending',
            'subtotal' => (float) ($order->subtotal ?? 0),
            'discount' => (float) ($order->discount ?? 0),
            'shipping_cost' => (float) ($order->shipping_cost ?? 0),
            'total' => (float) ($order->total ?? 0),
            'due_amount' => (float) ($order->due_amount ?? 0),
            'tracking_code' => $order->tracking_code,
            'consignment_id' => $order->consignment_id,
            'items' => $order->orderItems->map(function ($item) {
                return [
                    'name' => $item->product->name ?? 'Product',
                    'variation' => $item->variation->variation_name ?? $item->variation->name ?? '',
                    'qty' => (int) ($item->qty ?? 0),
                    'price' => (float) ($item->sell_price ?? 0),
                    'total' => (float) ($item->total_amount ?? 0),
                ];
            })->values()->all(),
        ];
    }

    public function editData($id) {
        $data['order'] = Order::with(['customer', 'orderItems.product', 'orderItems.variation.details.variationTemplate', 'orderItems.variation.details.variationTemplateValue'])
            ->where('id', $id)
            ->where('deleted', Order::DELETED_NO)
            ->first();

        if (! $data['order']) {
            throw new \Exception('Order not found');
        }

        if ((int) $data['order']->invoice_status !== Order::ORDER_STATUS_PENDING) {
            throw new \Exception('Only pending orders can be edited');
        }

        $data['deliveryCharges'] = DeliveryCharge::where('deleted', DeliveryCharge::DELETED_NO)
            ->where('status', DeliveryCharge::STATUS_ACTIVE)
            ->orderBy('id')
            ->get();

        $data['paymentMethods'] = PaymentMethod::where('deleted', PaymentMethod::DELETED_NO)
            ->where('status', PaymentMethod::STATUS_ACTIVE)
            ->orderBy('id')
            ->get();

        return $data;
    }

    public function update(Request $request, $id) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string|max:500',
            'delivery_charge_id' => 'required|integer',
            'payment_method_id' => 'required|integer',
            'order_date' => 'required|date',
            'order_note' => 'nullable|string|max:1000',
            'delivery_charge_amount' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0',
            'order_detail_ids' => 'required|array|min:1',
            'order_detail_ids.*' => 'required|integer',
            'quantities' => 'required|array|min:1',
            'quantities.*' => 'required|integer|min:1',
            'sell_prices' => 'required|array|min:1',
            'sell_prices.*' => 'required|numeric|min:0',
            'new_items' => 'nullable|array',
            'new_items.*.variation_id' => 'required|integer|distinct',
            'new_items.*.quantity' => 'required|integer|min:1',
            'new_items.*.sell_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            $order = Order::with(['customer', 'orderItems'])
                ->where('id', $id)
                ->where('deleted', Order::DELETED_NO)
                ->first();

            if (! $order) {
                throw new \Exception('Order not found');
            }

            if ((int) $order->invoice_status !== Order::ORDER_STATUS_PENDING) {
                throw new \Exception('Only pending orders can be edited');
            }

            $deliveryCharge = DeliveryCharge::where('id', $request->delivery_charge_id)
                ->where('deleted', DeliveryCharge::DELETED_NO)
                ->where('status', DeliveryCharge::STATUS_ACTIVE)
                ->first();

            if (! $deliveryCharge) {
                throw new \Exception('Delivery charge not found');
            }

            $paymentMethod = PaymentMethod::where('id', $request->payment_method_id)
                ->where('deleted', PaymentMethod::DELETED_NO)
                ->where('status', PaymentMethod::STATUS_ACTIVE)
                ->first();

            if (! $paymentMethod) {
                throw new \Exception('Payment method not found');
            }

            if (! $order->customer) {
                throw new \Exception('Customer not found');
            }

            $detailIds = collect($request->order_detail_ids)->map(fn ($id) => (int) $id)->values();
            $details = OrderDetail::with(['product', 'variation'])
                ->where('order_id', $order->id)
                ->where('deleted', OrderDetail::DELETED_NO)
                ->whereIn('id', $detailIds)
                ->get()
                ->keyBy('id');

            if ($details->count() !== $detailIds->count()) {
                throw new \Exception('Some order items were not found');
            }

            $subtotal = 0;

            foreach ($detailIds as $index => $detailId) {
                $detail = $details->get($detailId);
                $qty = (int) ($request->quantities[$index] ?? 0);
                $sellPrice = (float) ($request->sell_prices[$index] ?? 0);

                if (! $detail || $qty <= 0) {
                    throw new \Exception('Invalid order item data');
                }

                if ($detail->variation && (int) $detail->variation->available_qty < $qty) {
                    $productName = optional($detail->product)->name ?: 'this product';
                    throw new \Exception('Insufficient stock for ' . $productName);
                }

                $lineTotal = round($qty * $sellPrice, 2);

                $detail->qty = $qty;
                $detail->sell_price = $sellPrice;
                $detail->total_amount = $lineTotal;
                $detail->updated_by = Auth::id();
                $detail->updated_at = now();
                $detail->save();

                $subtotal += $lineTotal;
            }

            $existingVariationIds = $order->orderItems->pluck('variation_id')->map(fn ($id) => (int) $id)->all();
            foreach ($validated['new_items'] ?? [] as $item) {
                $variationId = (int) $item['variation_id'];
                if (in_array($variationId, $existingVariationIds, true)) {
                    throw new \Exception('Product is already in the order. Update its quantity instead.');
                }
                $variation = ProductVariation::with('product')->where('id', $variationId)
                    ->where('deleted', ProductVariation::DELETED_NO)->where('status', ProductVariation::STATUS_ACTIVE)
                    ->lockForUpdate()->first();
                if (! $variation || ! $variation->product) {
                    throw new \Exception('Selected product was not found');
                }
                $qty = (int) $item['quantity'];
                if ((int) $variation->available_qty < $qty) {
                    throw new \Exception('Insufficient stock for ' . $variation->product->name);
                }
                $remaining = $qty;
                $batches = PurchaseDetails::where('variation_id', $variationId)->where('available_qty', '>', 0)
                    ->where('status', PurchaseDetails::STATUS_ACTIVE)->where('deleted', PurchaseDetails::DELETED_NO)
                    ->orderBy('id')->lockForUpdate()->get();
                foreach ($batches as $batch) {
                    $allocated = min($remaining, (int) $batch->available_qty);
                    if ($allocated <= 0) continue;
                    $price = round((float) $item['sell_price'], 2);
                    $detail = new OrderDetail();
                    $detail->order_id = $order->id;
                    $detail->product_id = $variation->product_id;
                    $detail->variation_id = $variationId;
                    $detail->purchase_id = $batch->id;
                    $detail->purchase_price = $batch->cost_price ?? 0;
                    $detail->sell_price = $price;
                    $detail->qty = $allocated;
                    $detail->total_amount = round($allocated * $price, 2);
                    $detail->status = OrderDetail::STATUS_ACTIVE;
                    $detail->created_by = $detail->updated_by = Auth::id();
                    $detail->created_at = $detail->updated_at = now();
                    $detail->save();
                    $subtotal += $detail->total_amount;
                    $remaining -= $allocated;
                    if ($remaining === 0) break;
                }
                if ($remaining > 0) {
                    throw new \Exception('Insufficient purchase stock for ' . $variation->product->name);
                }
            }

            $shippingCost = (float) $request->delivery_charge_amount;
            $discount = (float) $request->discount;
            if ($discount > $subtotal) {
                throw new \Exception('Discount cannot be greater than subtotal');
            }
            $grandTotal = $subtotal - $discount + $shippingCost;

            $order->customer->name = $request->name;
            $order->customer->phone = $request->phone;
            $order->customer->email = $request->email;
            $order->customer->address = $request->address;
            $order->customer->updated_at = now();
            $order->customer->save();

            $order->shipping_method_id = $deliveryCharge->id;
            $order->payment_method_id = $paymentMethod->id;
            $order->order_date = $request->order_date;
            $order->order_note = $request->order_note;
            $order->subtotal = $subtotal;
            $order->discount = $discount;
            $order->shipping_cost = $shippingCost;
            $order->total = $grandTotal;
            $order->due_amount = $grandTotal;
            $order->updated_by = Auth::id();
            $order->updated_at = now();
            $order->save();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete($id) {
        DB::beginTransaction();

        try {
            $order = Order::where('id', $id)
                ->where('deleted', Order::DELETED_NO)
                ->first();

            if (! $order) {
                throw new \Exception('Order not found');
            }

            OrderDetail::where('order_id', $order->id)
                ->where('deleted', OrderDetail::DELETED_NO)
                ->update([
                    'status' => OrderDetail::STATUS_INACTIVE,
                    'deleted' => OrderDetail::DELETED_YES,
                    'deleted_by' => Auth::id(),
                    'deleted_at' => now(),
                    'updated_by' => Auth::id(),
                    'updated_at' => now(),
                ]);

            $order->status     = Order::STATUS_INACTIVE;
            $order->deleted    = Order::DELETED_YES;
            $order->deleted_by = Auth::id();
            $order->deleted_at = now();
            $order->updated_by = Auth::id();
            $order->updated_at = now();
            $order->save();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getPaymentData($id) {
        $data['order'] = Order::where('id', $id)
            ->where('deleted', Order::DELETED_NO)
            ->where('status', Order::STATUS_ACTIVE)
            ->whereIn('invoice_status', [
                Order::ORDER_STATUS_CONFIRMED,
                Order::ORDER_SENT_TO_COURIER,
                Order::ORDER_STATUS_DELIVERED,
            ])
            ->where('due_amount', '>', 0)
            ->first();

        if (! $data['order']) {
            throw new \Exception('Order not found or payment is not available.');
        }

        $data['accounts'] = Account::where('type', Account::TYPE_CASH_BANK)
            ->where('deleted', Account::DELETED_NO)
            ->where('status', Account::STATUS_ACTIVE)
            ->get();

        $data['hasDeliveryChargeExpenseTransaction'] = $this->hasDeliveryChargeExpenseTransaction($data['order']);
        $data['deliveryChargeDue'] = max(0, (float) $data['order']->shipping_cost);

        return $data;
    }

    public function storePayment(Request $request, $id) {
        $request->validate([
            'date' => 'required|date',
            'account_id' => 'required|integer',
            'amount' => 'required|numeric|min:0.01',
            'delivery_charge_amount' => 'nullable|numeric|min:0',
            'note' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();

        try {
            $order = Order::where('id', $id)
                ->where('deleted', Order::DELETED_NO)
                ->where('status', Order::STATUS_ACTIVE)
                ->whereIn('invoice_status', [
                    Order::ORDER_STATUS_CONFIRMED,
                    Order::ORDER_SENT_TO_COURIER,
                    Order::ORDER_STATUS_DELIVERED,
                ])
                ->lockForUpdate()
                ->first();

            if (! $order) {
                throw new \Exception('Order not found.');
            }

            $dueAmount = round((float) $order->due_amount, 2);
            $amount = round((float) $request->amount, 2);
            $hasDeliveryChargeExpenseTransaction = $this->hasDeliveryChargeExpenseTransaction($order);
            $deliveryChargeAmount = $hasDeliveryChargeExpenseTransaction
                ? 0
                : round((float) ($request->delivery_charge_amount ?? 0), 2);

            if ($dueAmount <= 0) {
                throw new \Exception('No due amount left for this order.');
            }
            if ($amount > $dueAmount) {
                throw new \Exception('Payment amount cannot be greater than due amount.');
            }

            $account = Account::where('type', Account::TYPE_CASH_BANK)
                ->where('id', $request->account_id)
                ->where('deleted', Account::DELETED_NO)
                ->where('status', Account::STATUS_ACTIVE)
                ->first();

            if (! $account) {
                throw new \Exception('Account not found.');
            }

            $receivableAccount = Account::where('type', Account::TYPE_RECEIVABLE)
                ->where('deleted', Account::DELETED_NO)
                ->where('status', Account::STATUS_ACTIVE)
                ->orderByDesc('is_default')
                ->first();

            if (! $receivableAccount) {
                throw new \Exception('Receivable account not found.');
            }

            $deliveryExpenseAccount = Account::where('slug', 'delivery-charge-expense')
                ->where('type', Account::TYPE_EXPENSE)
                ->where('deleted', Account::DELETED_NO)
                ->where('status', Account::STATUS_ACTIVE)
                ->first();

            if ($deliveryChargeAmount > 0 && ! $deliveryExpenseAccount) {
                throw new \Exception('Delivery Charge Expense account not found.');
            }

            $batchNo = 'INVPAY-' . $order->id . '-' . now()->format('YmdHis');
            $description = $request->note ?: 'Invoice payment received. #INV-' . $order->order_no;

            $paymentTransaction = $this->createOrderTransaction($batchNo, $request->date, Transaction::TYPE_INVOICE_PAYMENT, $account->id, Transaction::FLOW_IN, $amount, $order->id, $description);
            $this->createOrderTransaction($batchNo, $request->date, Transaction::TYPE_INVOICE_PAYMENT, $receivableAccount->id, Transaction::FLOW_OUT, $amount, $order->id, $description);

            $this->applyBalance($account, Transaction::FLOW_IN, $amount);
            $this->applyBalance($receivableAccount, Transaction::FLOW_OUT, $amount);

            $deliveryExpenseTransactionId = null;
            if ($deliveryChargeAmount > 0) {
                $expenseDescription = 'Delivery charge expense. #INV-' . $order->order_no;
                $this->createOrderTransaction($batchNo, $request->date, Transaction::TYPE_EXPENSE, $account->id, Transaction::FLOW_OUT, $deliveryChargeAmount, $order->id, $expenseDescription);
                $expenseTransaction = $this->createOrderTransaction($batchNo, $request->date, Transaction::TYPE_EXPENSE, $deliveryExpenseAccount->id, Transaction::FLOW_OUT, $deliveryChargeAmount, $order->id, $expenseDescription);
                $deliveryExpenseTransactionId = $expenseTransaction->id;

                $this->applyBalance($account, Transaction::FLOW_OUT, $deliveryChargeAmount);
                $this->applyBalance($deliveryExpenseAccount, Transaction::FLOW_IN, $deliveryChargeAmount);
            }

            $additionalShippingCost = max(0, $deliveryChargeAmount - (float) ($order->shipping_cost ?? 0));
            if ($additionalShippingCost > (float) ($order->additional_shipping_cost ?? 0)) {
                $order->additional_shipping_cost = $additionalShippingCost;
            }

            $order->paid_amount = (float) ($order->paid_amount ?? 0) + $amount;
            $order->due_amount = max(0, round($dueAmount - $amount, 2));
            if ((float) $order->due_amount <= 0) {
                $order->invoice_status = Order::ORDER_STATUS_COMPLETED;
            }
            $order->updated_by = Auth::id();
            $order->updated_at = now();
            $order->save();

            $orderPayment = new OrderPayment();
            $orderPayment->order_id = $order->id;
            $orderPayment->account_id = $account->id;
            $orderPayment->transaction_id = $paymentTransaction->id;
            $orderPayment->delivery_expense_transaction_id = $deliveryExpenseTransactionId;
            $orderPayment->amount = $amount;
            $orderPayment->delivery_charge_amount = $deliveryChargeAmount;
            $orderPayment->date = $request->date;
            $orderPayment->note = $request->note;
            $orderPayment->created_by = Auth::id();
            $orderPayment->created_at = now();
            $orderPayment->updated_by = Auth::id();
            $orderPayment->updated_at = now();
            $orderPayment->save();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function hasDeliveryChargeExpenseTransaction(Order $order): bool {
        $deliveryExpenseAccountIds = Account::where('slug', 'delivery-charge-expense')
            ->where('type', Account::TYPE_EXPENSE)
            ->where('deleted', Account::DELETED_NO)
            ->pluck('id');

        if ($deliveryExpenseAccountIds->isEmpty()) {
            return false;
        }

        return Transaction::where('type', Transaction::TYPE_EXPENSE)
            ->where('reference_id', $order->id)
            ->whereIn('account_id', $deliveryExpenseAccountIds)
            ->where('amount', '>', 0)
            ->where('deleted', Transaction::DELETED_NO)
            ->exists();
    }

    public function updateStatus($request) {
        DB::beginTransaction();
        try {
            $order = Order::with('orderItems.product')
                ->where('id', $request->id)
                ->where('deleted', Order::DELETED_NO)
                ->lockForUpdate()
                ->first();
            if (! $order) {
                throw new \Exception('Order not found');
            }

            $previousStatus = $order->invoice_status;
            $newStatus = $request->status;

            if ((int) $newStatus === Order::ORDER_SENT_TO_COURIER && (int) $previousStatus !== Order::ORDER_STATUS_CONFIRMED) {
                throw new \Exception('Only confirmed orders can be dispatched.');
            }

            if ($previousStatus == Order::ORDER_STATUS_PENDING && $newStatus == Order::ORDER_STATUS_CONFIRMED) {
                $salesAccount = Account::where('type', Account::TYPE_SALES)
                    ->where('deleted', Account::DELETED_NO)
                    ->where('status', Account::STATUS_ACTIVE)
                    ->orderByDesc('is_default')
                    ->first();

                $receivableAccount = Account::where('type', Account::TYPE_RECEIVABLE)
                    ->where('deleted', Account::DELETED_NO)
                    ->where('status', Account::STATUS_ACTIVE)
                    ->orderByDesc('is_default')
                    ->first();

                $inventoryAccount = Account::where('type', Account::TYPE_INVENTORY)
                    ->where('deleted', Account::DELETED_NO)
                    ->where('status', Account::STATUS_ACTIVE)
                    ->orderByDesc('is_default')
                    ->first();

                $cogsAccount = Account::where('type', Account::TYPE_COGS)
                    ->where('deleted', Account::DELETED_NO)
                    ->where('status', Account::STATUS_ACTIVE)
                    ->orderByDesc('is_default')
                    ->first();

                if (! $salesAccount || ! $receivableAccount || ! $inventoryAccount || ! $cogsAccount) {
                    throw new \Exception('Required account(s) not found for sales, receivable, inventory or COGS.');
                }

                $batchNo = 'INV-' . $order->order_no;
                $description = 'Invoice created. #INV-' . $order->order_no;
                $transactionDate = $order->order_date ? Carbon::parse($order->order_date)->toDateString() : now()->toDateString();
                $invoiceAmount = (float) ($order->total ?? 0);

                $cogsAmount = 0;
                $variationIds = $order->orderItems->pluck('variation_id')->filter()->unique()->values();
                $variations = [];
                if ($variationIds->isNotEmpty()) {
                    $variations = ProductVariation::whereIn('id', $variationIds)->get()->keyBy('id');
                }

                foreach ($order->orderItems as $item) {
                    $itemCost = (float) ($item->purchase_price ?? 0);
                    if ($itemCost <= 0 && isset($variations[$item->variation_id])) {
                        $itemCost = (float) $variations[$item->variation_id]->cost_price;
                    }
                    if ($itemCost <= 0 && $item->product) {
                        $itemCost = (float) ($item->product->cost_price ?? 0);
                    }
                    $cogsAmount += $itemCost * (float) ($item->qty ?? 0);
                }

                $this->createOrderTransaction($batchNo, $transactionDate, Transaction::TYPE_INVOICE, $receivableAccount->id, Transaction::FLOW_IN, $invoiceAmount, $order->id, $description);
                $this->createOrderTransaction($batchNo, $transactionDate, Transaction::TYPE_INVOICE, $salesAccount->id, Transaction::FLOW_IN, $invoiceAmount, $order->id, $description);
                $this->createOrderTransaction($batchNo, $transactionDate, Transaction::TYPE_INVOICE, $inventoryAccount->id, Transaction::FLOW_OUT, $cogsAmount, $order->id, $description);
                $this->createOrderTransaction($batchNo, $transactionDate, Transaction::TYPE_INVOICE, $cogsAccount->id, Transaction::FLOW_OUT, $cogsAmount, $order->id, $description);

                $this->applyBalance($receivableAccount, Transaction::FLOW_IN, $invoiceAmount);
                $this->applyBalance($salesAccount, Transaction::FLOW_IN, $invoiceAmount);
                $this->applyBalance($inventoryAccount, Transaction::FLOW_OUT, $cogsAmount);
                $this->applyBalance($cogsAccount, Transaction::FLOW_IN, $cogsAmount);

            }

            if ((int) $previousStatus === Order::ORDER_STATUS_CONFIRMED && in_array((int) $newStatus, [Order::ORDER_SENT_TO_COURIER, Order::ORDER_STATUS_DELIVERED], true)) {
                $this->dispatchStock($order);
            }

            if ((int) $newStatus === Order::ORDER_STATUS_DELIVERED && (float) ($order->due_amount ?? 0) <= 0) {
                $newStatus = Order::ORDER_STATUS_COMPLETED;
            }

            $order->invoice_status = $newStatus;
            $order->updated_by = Auth::id();
            $order->updated_at = now();
            $order->save();

            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => 'Status Update Successfully',
            ]);
        } catch (\Exception $err) {
            DB::rollBack();
            return response()->json([
                'status'  => 500,
                'message' => $err->getMessage(),
            ]);
        }
    }

    private function createOrderTransaction($batchNo, $date, $type, $accountId, $flow, $amount, $referenceId, $description)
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

        return $transaction;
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

    private function dispatchStock(Order $order): void {
        if ((int) $order->is_dispatch === Order::IS_DISPATCH_YES) {
            return;
        }

        $dispatchQty = 0;
        foreach ($order->orderItems as $item) {
            $lineQty = (int) ($item->qty ?? 0);
            if ($lineQty <= 0) {
                continue;
            }

            $dispatchQty += $lineQty;
            $remainingQty = $lineQty;
            $selectedPurchaseDetailId = null;
            $selectedPurchasePrice = null;
            $purchaseDetails = PurchaseDetails::where('variation_id', $item->variation_id)
                ->where('available_qty', '>', 0)
                ->where('status', PurchaseDetails::STATUS_ACTIVE)
                ->where('deleted', PurchaseDetails::DELETED_NO)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            foreach ($purchaseDetails as $detail) {
                if ($remainingQty <= 0) {
                    break;
                }

                $available = (int) $detail->available_qty;
                if ($available <= 0) {
                    continue;
                }

                $takeQty = min($remainingQty, $available);
                $detail->available_qty = $available - $takeQty;
                $detail->sell_qty = (int) $detail->sell_qty + $takeQty;
                $detail->updated_by = Auth::id();
                $detail->updated_at = now();
                $detail->save();

                if ($selectedPurchaseDetailId === null) {
                    $selectedPurchaseDetailId = $detail->id;
                    $selectedPurchasePrice = (float) $detail->cost_price;
                }

                $remainingQty -= $takeQty;
            }

            if ($remainingQty > 0) {
                throw new \Exception('Insufficient stock for order item variation ID: ' . $item->variation_id);
            }

            if ($selectedPurchaseDetailId !== null) {
                $item->purchase_id = $selectedPurchaseDetailId;
                $item->purchase_price = $selectedPurchasePrice;
                $item->updated_at = now();
                $item->updated_by = Auth::id();
                $item->save();
            }

            $variation = ProductVariation::where('id', $item->variation_id)->lockForUpdate()->first();
            if ($variation) {
                $variation->available_qty = max(0, $variation->available_qty - $lineQty);
                $variation->sell_qty = (int) $variation->sell_qty + $lineQty;
                $variation->updated_by = Auth::id();
                $variation->updated_at = now();
                $variation->save();
            }

            if ($item->product) {
                $product = $item->product->newQuery()->whereKey($item->product->id)->lockForUpdate()->firstOrFail();
                $product->available_qty = max(0, $product->available_qty - $lineQty);
                $product->sell_qty = (int) $product->sell_qty + $lineQty;
                $product->updated_by = Auth::id();
                $product->updated_at = now();
                $product->save();
            }
        }

        if ($dispatchQty > 0) {
            $order->is_dispatch = Order::IS_DISPATCH_YES;
            $order->dispatched_by = Auth::id();
            $order->dispatched_at = now();
        }
    }

    public function sendCurrier($request) {
        try {
            $order = Order::with(['customer', 'orderItems.product', 'orderItems.variation'])
                ->where('id', $request->id)
                ->where('deleted', Order::DELETED_NO)
                ->first();

            if (! $order) {
                throw new \Exception('Order not found');
            }

            if (! $order->customer) {
                throw new \Exception('Customer information not found for this order');
            }

            if ($order->orderItems->isEmpty()) {
                throw new \Exception('No order items found for this order');
            }

            if ((int) $order->invoice_status !== Order::ORDER_STATUS_CONFIRMED) {
                throw new \Exception('Only confirmed orders can be sent to courier.');
            }

            $codAmount = (float) ($request->cod_amount ?? 0);

            if ($codAmount <= 0) {
                throw new \Exception('COD amount is required');
            }

            $currier = Currier::where('deleted', Currier::DELETED_NO)
                ->where('status', Currier::STATUS_ACTIVE)
                ->first();

            if (! $currier) {
                throw new \Exception('No active courier is configured. Please add and activate a courier first.');
            }

            $baseUrl   = rtrim((string) $currier->currier_url, '/');
            $apiKey    = trim((string) $currier->currier_api);
            $secretKey = trim((string) $currier->currier_key);
            if ($baseUrl === '' || $apiKey === '' || $secretKey === '') {
                throw new \Exception('Courier configuration is incomplete');
            }

            $recipientPhone = preg_replace('/[^0-9]/', '', (string) $order->customer->phone);

            if ($recipientPhone === '' || strlen($recipientPhone) !== 11) {
                throw new \Exception('Recipient phone must be 11 digits.');
            }

            DB::beginTransaction();
            $order = Order::with(['customer', 'orderItems.product', 'orderItems.variation'])->whereKey($order->id)->lockForUpdate()->firstOrFail();
            if ((int) $order->invoice_status !== Order::ORDER_STATUS_CONFIRMED) {
                throw new \Exception('Only confirmed orders can be sent to courier.');
            }
            $this->dispatchStock($order);

            $response = null;
            $endpoint = null;
            $attemptedEndpoints = [];

            foreach ($this->resolveSteadfastEndpoints($baseUrl) as $candidateEndpoint) {
                $attemptedEndpoints[] = $candidateEndpoint;

                $response = Http::withHeaders($this->buildCourierHeaders($candidateEndpoint, $apiKey, $secretKey))
                    ->timeout(30)
                    ->retry(2, 100)
                    ->post($candidateEndpoint, $this->buildCourierPayload($candidateEndpoint, $order, $codAmount, $recipientPhone));

                $endpoint = $candidateEndpoint;

                if ($response->successful() || $this->isSteadfastSuccessResponse($response->json() ?? [])) {
                    break;
                }

                if ($response->status() !== 404) {
                    break;
                }
            }

            if (! $response || (! $response->successful() && ! $this->isSteadfastSuccessResponse($response->json() ?? []))) {
                DB::rollBack();
                Log::error('Steadfast API Error', [
                    'currier_id' => $currier->id,
                    'currier_url' => $baseUrl,
                    'endpoint'   => $endpoint,
                    'attempted_endpoints' => $attemptedEndpoints,
                    'status'     => $response?->status(),
                    'response'   => $response?->body(),
                    'headers'    => $this->buildCourierHeaders($endpoint, $apiKey, $secretKey),
                    'payload'    => $this->buildCourierPayload($endpoint, $order, $codAmount, $recipientPhone),
                ]);

                if ($response && $response->status() === 401 && str_contains($response->body(), 'Account is not active')) {
                    return response()->json([
                        'status'  => 422,
                        'message' => 'Steadfast account is inactive. Please activate API access or verify the courier URL and API keys.',
                    ], 422);
                }

                return response()->json([
                    'status'  => 422,
                    'message' => 'Courier API request failed for ' . ($endpoint ?: 'configured endpoint') . ': ' . $this->extractCourierErrorMessage($response?->body() ?? ''),
                ], 422);
            }

            $data = $response->json() ?? [];

            $order->consignment_id = $this->extractCourierValue($data, [
                'consignment.consignment_id',
                'consignment_id',
                'ConsignmentReference',
                'ConsReference',
            ]);
            $order->tracking_code  = $this->extractCourierValue($data, [
                'consignment.tracking_code',
                'tracking_code',
                'TrackingCode',
                'JobNumber',
            ]);
            $order->invoice_status = Order::ORDER_SENT_TO_COURIER;
            $order->is_delivered   = Order::IS_DELIVERED_NO;
            $order->updated_by     = Auth::id();
            $order->updated_at     = now();
            $order->save();
            DB::commit();

            return response()->json([
                'status'        => 200,
                'message'       => 'Invoice sent to courier successfully',
                'tracking_code' => $order->tracking_code,
            ]);

        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            return response()->json([
                'status'  => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    private function extractCourierErrorMessage(string $body): string {
        $decoded = json_decode($body, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            if (isset($decoded['ValidationErrors']) && is_array($decoded['ValidationErrors']) && ! empty($decoded['ValidationErrors'])) {
                return implode(', ', array_map('strval', $decoded['ValidationErrors']));
            }

            if (isset($decoded['ResponseMessage']) && is_array($decoded['ResponseMessage'])) {
                if (! empty($decoded['ResponseMessage']['ErrorMessage'])) {
                    return (string) $decoded['ResponseMessage']['ErrorMessage'];
                }

                if (isset($decoded['ResponseMessage']['Success']) && $decoded['ResponseMessage']['Success'] === false) {
                    return 'Request was rejected by Steadfast';
                }
            }

            if (! empty($decoded['ErrorMessage'])) {
                return (string) $decoded['ErrorMessage'];
            }

            if (! empty($decoded['Message'])) {
                return (string) $decoded['Message'];
            }

            if (! empty($decoded['message'])) {
                return (string) $decoded['message'];
            }

            if (! empty($decoded['error'])) {
                return (string) $decoded['error'];
            }

            if (! empty($decoded['StatusCode']) && ! empty($decoded['ErrorMessage'])) {
                return trim($decoded['StatusCode'] . ': ' . $decoded['ErrorMessage']);
            }
        }

        return trim($body) !== '' ? trim($body) : 'Unknown courier error';
    }

    private function resolveSteadfastEndpoints(string $baseUrl): array {
        $baseUrl = rtrim($baseUrl, '/');

        if ($baseUrl === '') {
            return ['https://middleware.podapp.com.au/passthrough/customerorder'];
        }

        $candidates = [];
        $path = (string) (parse_url($baseUrl, PHP_URL_PATH) ?? '');
        $host = strtolower((string) (parse_url($baseUrl, PHP_URL_HOST) ?? ''));

        if (str_contains($host, 'portal.packzy.com')) {
            if (preg_match('#/api/v\d+/create_order$#', $path)) {
                $candidates[] = $baseUrl;
            } elseif (preg_match('#/api/v\d+$#', $path)) {
                $candidates[] = $baseUrl . '/create_order';
            } elseif ($path === '' || $path === '/') {
                $candidates[] = $baseUrl . '/api/v1/create_order';
            } else {
                $candidates[] = $baseUrl;
                $candidates[] = rtrim(preg_replace('#/create_order$#', '', $baseUrl), '/') . '/create_order';
            }
        }

        if (preg_match('#/passthrough/customerorder$#', $path)) {
            $candidates[] = $baseUrl;
        } elseif ($path === '' || $path === '/') {
            $candidates[] = $baseUrl . '/passthrough/customerorder';
        } else {
            $candidates[] = $baseUrl;
        }

        $candidates[] = 'https://middleware.podapp.com.au/passthrough/customerorder';

        return array_values(array_unique($candidates));
    }

    private function buildCourierHeaders(?string $endpoint, string $apiKey, string $secretKey = ''): array {
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];

        if ($endpoint && str_contains($endpoint, 'portal.packzy.com')) {
            $headers['Api-Key'] = $apiKey;

            if ($secretKey !== '') {
                $headers['Secret-Key'] = $secretKey;
            }

            return $headers;
        }

        $headers['X-Steadfast-Api-Key'] = $apiKey;

        return $headers;
    }

    private function buildCourierPayload(?string $endpoint, Order $order, float $codAmount, string $recipientPhone): array {
        if ($endpoint && str_contains($endpoint, 'portal.packzy.com')) {
            return $this->buildPackzyPayload($order, $codAmount, $recipientPhone);
        }

        return $this->buildSteadfastOfficialPayload($order, $codAmount, $recipientPhone);
    }

    private function buildSteadfastOfficialPayload(Order $order, float $codAmount, string $recipientPhone): array {
        $customer = $order->customer;

        return [
            'CusRef' => (string) ($order->order_no ?? 'N/A'),
            'UserName' => (string) ($order->order_no ?? 'N/A'),
            'Email' => $customer->email ?: null,
            'OrderDate' => Carbon::parse($order->order_date ?: now())->toIso8601String(),
            'ReceiverName' => $customer->name ?? 'John Smith',
            'ReceiverAddress' => [
                'Address1' => $customer->address ?? 'N/A',
                'Address2' => null,
                'Suburb' => null,
                'State' => null,
                'Postcode' => null,
                'Country' => 'Bangladesh',
            ],
            'Phone' => $recipientPhone,
            'Value' => (float) round($codAmount, 2),
            'DelInstructions' => $order->order_note ?: null,
            'Items' => $order->orderItems->map(function ($detail) {
                $productCode = $this->resolveSteadfastProductCode($detail);

                return [
                    'ProductCode' => $productCode,
                    'Quantity'    => (int) ($detail->qty ?? 0),
                ];
            })->values()->all(),
        ];
    }

    private function buildPackzyPayload(Order $order, float $codAmount, string $recipientPhone): array {
        $customer = $order->customer;
        $itemSummary = $order->orderItems
            ->map(function ($detail) {
                $name = trim((string) optional($detail->product)->name);
                $qty = (int) ($detail->qty ?? 0);

                if ($name === '') {
                    $name = 'Product';
                }

                return $qty > 0 ? $name . ' x ' . $qty : $name;
            })
            ->filter()
            ->implode(', ');

        $payload = [
            'invoice' => (string) ($order->order_no ?? 'N/A'),
            'recipient_name' => (string) ($customer->name ?? 'Customer'),
            'recipient_phone' => $recipientPhone,
            'recipient_address' => (string) ($customer->address ?? 'N/A'),
            'cod_amount' => (float) round($codAmount, 2),
            'note' => (string) ($order->order_note ?? ''),
            'item_description' => $itemSummary !== '' ? $itemSummary : (string) ($order->order_no ?? 'Order item'),
            'total_lot' => max(1, (int) $order->orderItems->sum('qty')),
            'delivery_type' => 0,
        ];

        $recipientEmail = trim((string) ($customer->email ?? ''));
        if ($recipientEmail !== '') {
            $payload['recipient_email'] = $recipientEmail;
        }

        return $payload;
    }

    private function resolveSteadfastProductCode($detail): string {
        $variationSku = trim((string) optional($detail->variation)->sku);
        if ($variationSku !== '') {
            return $variationSku;
        }

        $productSku = trim((string) optional($detail->product)->sku);
        if ($productSku !== '') {
            return $productSku;
        }

        if (! empty($detail->variation_id)) {
            return (string) $detail->variation_id;
        }

        return (string) ($detail->product_id ?? 'UNKNOWN');
    }

    private function extractCourierValue(array $data, array $pathCandidates) {
        foreach ($pathCandidates as $candidate) {
            $segments = explode('.', $candidate);
            $current = $data;
            $found = true;

            foreach ($segments as $segment) {
                if (! is_array($current) || ! array_key_exists($segment, $current)) {
                    $found = false;
                    break;
                }

                $current = $current[$segment];
            }

            if ($found && $current !== null && $current !== '') {
                return $current;
            }
        }

        return null;
    }

    private function isSteadfastSuccessResponse(array $data): bool {
        if (isset($data['status']) && (int) $data['status'] === 200) {
            return true;
        }

        if (isset($data['Success']) && $data['Success'] === true) {
            return true;
        }

        if (isset($data['ResponseMessage']['Success']) && $data['ResponseMessage']['Success'] === true) {
            return true;
        }

        if (isset($data['Message']) && strcasecmp((string) $data['Message'], 'Ok') === 0) {
            return true;
        }

        return isset($data['consignment']) || isset($data['tracking_code']) || isset($data['ConsignmentReference']) || isset($data['JobNumber']);
    }

}
