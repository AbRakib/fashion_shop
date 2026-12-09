<?php

namespace App\Models\Accounting;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $table = 'accounts';
    public $timestamps = false;

    const TYPE_CASH_BANK = 0;
    const TYPE_SALES = 1;
    const TYPE_RECEIVABLE = 2;
    const TYPE_PAYABLE = 3;
    const TYPE_INVENTORY = 4;
    const TYPE_COGS = 5;
    const TYPE_EXPENSE = 6;
    const TYPE_INCOME = 7;
    const TYPE_OWNER_EQUITY = 8;
    const TYPE_SALES_RETURN = 9;
    const TYPE_SALES_RETURN_COGS = 10;
    const TYPES = [
        self::TYPE_CASH_BANK => 'Cash/Bank',
        self::TYPE_SALES => 'Sales',
        self::TYPE_RECEIVABLE => 'Receivable',
        self::TYPE_PAYABLE => 'Payable',
        self::TYPE_INVENTORY => 'Inventory',
        self::TYPE_COGS => 'COGS',
        self::TYPE_EXPENSE => 'Expense',
        self::TYPE_INCOME => 'Income',
        self::TYPE_OWNER_EQUITY => 'Owner Equity',
        self::TYPE_SALES_RETURN => 'Sales Return',
        self::TYPE_SALES_RETURN_COGS => 'Sales Return COGS',
    ];

    const IS_DEFAULT_NO = 0;
    const IS_DEFAULT_YES = 1;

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
        'name',
        'type',
        'slug',
        'account_no',
        'description',
        'opening_balance',
        'available_balance',
        'is_default',
        'status',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
        'deleted',
        'deleted_at',
        'deleted_by'
    ];
}
