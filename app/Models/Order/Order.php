<?php
namespace App\Models\Order;

use App\Models\Sales\Customer;
use App\Models\Settings\DeliveryCharge;
use App\Models\Settings\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model {
    use HasFactory;
    protected $table   = 'orders';
    public $timestamps = false;

    const STATUS_ACTIVE   = 1;
    const STATUS_INACTIVE = 0;
    const STATUSES        = [
        self::STATUS_INACTIVE => 'Inactive',
        self::STATUS_ACTIVE   => 'Active',
    ];

    const DELETED_NO  = 0;
    const DELETED_YES = 1;
    const DELETEDS    = [
        self::DELETED_NO  => 'No',
        self::DELETED_YES => 'Yes',
    ];

    const ORDER_STATUS_PENDING  = 0;
    const ORDER_STATUS_CONFIRMED = 1;
    const ORDER_SENT_TO_COURIER = 2;
    const ORDER_STATUS_DELIVERED = 3;
    const ORDER_STATUS_COMPLETED = 4;
    const ORDER_STATUS_CANCEL = 5;
    const ORDER_STATUS_REFUND = 6;
    const ORDER_STATUSS = [
        self::ORDER_STATUS_PENDING  => 'Pending',
        self::ORDER_STATUS_CONFIRMED => 'Confirmed',
        self::ORDER_SENT_TO_COURIER   => 'Sent to Courier',
        self::ORDER_STATUS_DELIVERED   => 'Delivered',
        self::ORDER_STATUS_COMPLETED   => 'Completed',
        self::ORDER_STATUS_CANCEL   => 'Cancelled',
        self::ORDER_STATUS_REFUND   => 'Refunded',
    ];

    const INVOICE_STATUS_PENDING = self::ORDER_STATUS_PENDING;
    const INVOICE_STATUS_CONFIRMED = self::ORDER_STATUS_CONFIRMED;
    const INVOICE_STATUS_SENT_TO_COURIER = self::ORDER_SENT_TO_COURIER;
    const INVOICE_STATUS_DELIVERED = self::ORDER_STATUS_DELIVERED;
    const INVOICE_STATUS_COMPLETED = self::ORDER_STATUS_COMPLETED;
    const INVOICE_STATUS_CANCELLED = self::ORDER_STATUS_CANCEL;
    const INVOICE_STATUS_REFUNDED = self::ORDER_STATUS_REFUND;
    const INVOICE_STATUSS = [
        self::INVOICE_STATUS_PENDING => 'Pending',
        self::INVOICE_STATUS_CONFIRMED => 'Confirmed',
        self::INVOICE_STATUS_SENT_TO_COURIER => 'Sent to Courier',
        self::INVOICE_STATUS_DELIVERED => 'Delivered',
        self::INVOICE_STATUS_COMPLETED => 'Completed',
        self::INVOICE_STATUS_CANCELLED => 'Cancelled',
        self::INVOICE_STATUS_REFUNDED => 'Refunded',
    ];

    const IS_DISPATCH_NO  = 0;
    const IS_DISPATCH_YES = 1;
    const IS_DISPATCHS    = [
        self::IS_DISPATCH_NO  => 'No',
        self::IS_DISPATCH_YES => 'Yes',
    ];

    const IS_DELIVERED_NO  = 0;
    const IS_DELIVERED_YES = 1;
    const IS_DELIVEREDS    = [
        self::IS_DELIVERED_NO  => 'No',
        self::IS_DELIVERED_YES => 'Yes',
    ];

    protected $fillable = [
        'order_no',
        'customer_id',
        'payment_method_id',
        'shipping_method_id',
        'order_date',
        'delivery_date',
        'subtotal',
        'discount',
        'shipping_cost',
        'additional_shipping_cost',
        'total',
        'paid_amount',
        'due_amount',
        'tracking_code',
        'consignment_id',
        'invoice_status',
        'is_dispatch',
        'dispatched_by',
        'dispatched_at',
        'is_delivered',
        'order_note',
        'status',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'deleted',
        'deleted_at',
        'deleted_by',
    ];

    public function customer() {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function paymentMethod() {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id', 'id');
    }

    public function shippingMethod() {
        return $this->belongsTo(DeliveryCharge::class, 'shipping_method_id', 'id');
    }

    public function orderItems() {
        return $this->hasMany(OrderDetail::class, 'order_id', 'id')
            ->where('deleted', OrderDetail::DELETED_NO)
            ->where('status', OrderDetail::STATUS_ACTIVE);
    }

    public function payments() {
        return $this->hasMany(OrderPayment::class, 'order_id', 'id')
            ->where('deleted', OrderPayment::DELETED_NO)
            ->where('status', OrderPayment::STATUS_ACTIVE);
    }
}
