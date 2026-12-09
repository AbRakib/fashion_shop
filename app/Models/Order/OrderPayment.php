<?php
namespace App\Models\Order;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderPayment extends Model {
    use HasFactory;

    protected $table = 'order_payments';
    public $timestamps = false;

    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;
    const STATUSES = [
        self::STATUS_INACTIVE => 'Inactive',
        self::STATUS_ACTIVE => 'Active',
    ];

    const DELETED_NO = 0;
    const DELETED_YES = 1;
    const DELETEDS = [
        self::DELETED_NO => 'No',
        self::DELETED_YES => 'Yes',
    ];

    protected $fillable = [
        'order_id',
        'account_id',
        'transaction_id',
        'delivery_expense_transaction_id',
        'amount',
        'delivery_charge_amount',
        'date',
        'note',
        'status',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'deleted',
        'deleted_at',
        'deleted_by',
    ];

    public function order() {
        return $this->belongsTo(Order::class, 'order_id', 'id')
            ->where('deleted', Order::DELETED_NO)
            ->where('status', Order::STATUS_ACTIVE);
    }
}
