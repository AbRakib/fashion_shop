<?php

namespace App\Models\Order;

use App\Models\Products\Product;
use App\Models\Products\ProductVariation;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    protected $table = 'order_details';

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
        'order_id',
        'product_id',
        'variation_id',
        'purchase_id',
        'purchase_price',
        'sell_price',
        'qty',
        'total_amount',
        'status',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'deleted',
        'deleted_at',
        'deleted_by',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function variation()
    {
        return $this->belongsTo(ProductVariation::class, 'variation_id', 'id')
            ->where('deleted', ProductVariation::DELETED_NO)
            ->where('status', ProductVariation::STATUS_ACTIVE);
    }
}
