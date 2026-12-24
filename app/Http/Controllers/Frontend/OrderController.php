<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order\Order;
use App\Models\AdminNotification;
use App\Models\Order\OrderDetail;
use App\Models\Products\Product;
use App\Models\Products\ProductVariation;
use App\Models\Sales\Customer;
use App\Models\Settings\DeliveryCharge;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use function Pest\Laravel\session;

class OrderController extends Controller {
    public function orderSubmit(Request $request) {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'nullable|email',
            'phone' => 'required',
            'address' => 'required',
            'delivery_charge_id' => 'required',
            'payment_method_id' => 'required',
            'paid_amount' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $phone = trim((string) $request->phone);
            $customer = Customer::where('phone', $phone)
                ->where('deleted', Customer::DELETED_NO)
                ->first();

            if (! $customer) {
                $customer = new Customer();
                $customer->type = Customer::CUSTOMER_TYPE_OTHER;
                $customer->password = bcrypt('123456');
                $customer->status = Customer::STATUS_ACTIVE;
                $customer->deleted = Customer::DELETED_NO;
                $customer->created_at = now();
            }

            $customer->name = $request->name;
            $customer->email = $request->email;
            $customer->phone = $phone;
            $customer->address = $request->address;
            $customer->status = Customer::STATUS_ACTIVE;
            $customer->deleted = Customer::DELETED_NO;
            $customer->updated_at = now();
            $customer->save();

            Auth::guard('customer')->login($customer);

            //create order no
            $orders = Order::where('deleted', Order::DELETED_NO)
                ->where('status', Order::STATUS_ACTIVE)
                ->get();

            if ($orders->count() > 0) {
                $order_no = 1000 + $orders->count();
            } else {
                $order_no = 1000;
            }

            $order = new Order();
            $order->order_no = $order_no;
            $order->customer_id = $customer->id;
            $order->shipping_method_id = $request->delivery_charge_id;
            $order->payment_method_id = $request->payment_method_id;
            $order->invoice_status = Order::INVOICE_STATUS_PENDING;
            $order->order_date = now();
            $order->order_note = $request->notes;
            $order->save();

            $shipping_cost = DeliveryCharge::where('id', $request->delivery_charge_id)->first()->amount;
            $subtotal = 0;
            $total = 0;
            
            if (is_array($request->product_ids)) {
                foreach ($request->product_ids as $key => $variation_id) {
                    
                    $variation = ProductVariation::where('id', $variation_id)
                        ->where('deleted', ProductVariation::DELETED_NO)
                        ->first();
                    
                    $orderDetail = new OrderDetail();
                    $orderDetail->order_id = $order->id;
                    $orderDetail->variation_id = $variation->id;
                    $orderDetail->purchase_id = 0;
                    $orderDetail->product_id = $variation->product->id;
                    $orderDetail->purchase_price = (float) ($variation->cost_price ?? $variation->product->cost_price ?? 0);
                    $orderDetail->sell_price = $variation->product->sell_price;
                    $orderDetail->qty = $request->quantities[$key];
                    $orderDetail->total_amount = $variation->product->sell_price * $request->quantities[$key];
                    $orderDetail->created_at = now();
                    $orderDetail->save();
                    
                    $subtotal += $variation->product->sell_price * $request->quantities[$key];
                    $total += $variation->product->sell_price * $request->quantities[$key];
                }
            }

            $grandTotal = round($total + $shipping_cost, 2);
            $paidAmount = round((float) ($request->paid_amount ?? 0), 2);

            if ($paidAmount > $grandTotal) {
                throw new \Exception('Paid amount cannot be greater than total order amount.');
            }

            $order->subtotal = $subtotal;
            $order->total = $grandTotal;
            $order->shipping_cost = $shipping_cost;
            $order->paid_amount = $paidAmount;
            $order->due_amount = round($grandTotal - $paidAmount, 2);
            $order->created_at = now();
            $order->save();

            AdminNotification::create([
                'order_id' => $order->id,
                'message' => 'New order #ORD-' . $order->order_no . ' from ' . $customer->name,
            ]);

            DB::commit();

            // Clear Cart
            $request->session()->forget('cart');

            return response()->json([
                'status' => 200,
                'message' => 'Order has been submitted successfully',
                'redirectUri' => route('frontend.customer.account'),
            ]);
        } catch (Exception $error) {
            DB::rollBack();
            return response()->json([
                'status' => 400,
                'message' => $error->getMessage()
            ]);
        }
    }
}
