<?php

namespace App\Models\Accounting;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transactions';
    public $timestamps = false;

    const TYPE_INVOICE = 0;
    const TYPE_INVOICE_PAYMENT = 1;
    const TYPE_PURCHASE = 2;
    const TYPE_PURCHASE_PAYMENT = 3;
    const TYPE_INVOICE_RETURN = 4;
    const TYPE_INVOICE_RETURN_PAYMENT = 5;
    const TYPE_PURCHASE_RETURN = 6;
    const TYPE_PURCHASE_RETURN_PAYMENT = 7;
    const TYPE_EXPENSE = 8;
    const TYPE_INCOME = 9;
    const TYPE_OPENING_PRODUCT = 10;
    const TYPE_OPENING_CUSTOMER = 11;
    const TYPE_OPENING_SUPPLIER = 12;
    const TYPES = [
        self::TYPE_INVOICE => 'Invoice',
        self::TYPE_INVOICE_PAYMENT => 'Invoice Payment',
        self::TYPE_PURCHASE => 'Purchase',
        self::TYPE_PURCHASE_PAYMENT => 'Purchase Payment',
        self::TYPE_INVOICE_RETURN => 'Invoice Return',
        self::TYPE_INVOICE_RETURN_PAYMENT => 'Invoice Return Payment',
        self::TYPE_PURCHASE_RETURN => 'Purchase Return',
        self::TYPE_PURCHASE_RETURN_PAYMENT => 'Purchase Return Payment',
        self::TYPE_EXPENSE => 'Expense',
        self::TYPE_INCOME => 'Income',
        self::TYPE_OPENING_PRODUCT => 'Opening Product',
        self::TYPE_OPENING_CUSTOMER => 'Opening Customer',
        self::TYPE_OPENING_SUPPLIER => 'Opening Supplier',
    ];

    const FLOW_IN = 0;
    const FLOW_OUT = 1;
    const FLOWS = [
        self::FLOW_IN => 'In',
        self::FLOW_OUT => 'Out',
    ];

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
        'transaction_no',
        'batch_no',
        'date',
        'type',
        'account_id',
        'flow',
        'amount',
        'reference_id',
        'description',
        'status',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
        'deleted',
        'deleted_at',
        'deleted_by'
    ];

    protected static function booted()
    {
        static::creating(function ($transaction) {
            if (empty($transaction->transaction_no)) {
                $transaction->transaction_no = 'TRNS-' . ((self::max('id') ?? 0) + 1001);
            }
        });
    }
}
