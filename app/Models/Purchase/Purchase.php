<?php

namespace App\Models\Purchase;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;
    protected $table = 'purchases';
    public $timestamps = false;

    const PAYMENT_STATUS_UNPAID   = 0;
    const PAYMENT_STATUS_PARTIAL = 1;
    const PAYMENT_STATUS_PAID = 2;
    const PAYMENT_STATUSES = [
        self::PAYMENT_STATUS_UNPAID => 'Unpaid',
        self::PAYMENT_STATUS_PARTIAL   => 'Partial',
        self::PAYMENT_STATUS_PAID   => 'Paid',
    ];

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
    
    protected $fillable = [
        'purchase_no',
        'supplier_id',
        'purchase_date',
        'payment_date',  
        'subtotal',
        'discount_type',
        'discount_value',
        'discount_amount',
        'total_amount',
        'delivery_charge',
        'payable_amount',
        'paid_amount',
        'due_amount',
        'payment_status',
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

    protected static function booted()
    {
        static::creating(function ($pruchase) {
            $lastNo = self::max('purchase_no') ?? 1000;
            $pruchase->purchase_no = $lastNo + 1;
        });
    }

    public function supplier() {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id')
            ->where('deleted', Supplier::DELETED_NO)
            ->where('status', Supplier::STATUS_ACTIVE);
    }

    public function details() {
        return $this->hasMany(PurchaseDetails::class, 'purchase_id', 'id')
            ->where('deleted', PurchaseDetails::DELETED_NO)
            ->where('status', PurchaseDetails::STATUS_ACTIVE);
    }
}
