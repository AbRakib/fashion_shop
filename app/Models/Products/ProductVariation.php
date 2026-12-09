<?php

namespace App\Models\Products;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariation extends Model
{
    use HasFactory;
    protected $table = 'product_variations';
    public $timestamps = false;

    const VARIATION_TYPE_SINGLE = 0;
    const VARIATION_TYPE_VARIANT = 1;
    const VARIATION_TYPES = [
        self::VARIATION_TYPE_SINGLE => 'Single',
        self::VARIATION_TYPE_VARIANT => 'Variant',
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

    const DISCOUNT_TYPE_PERCENT = 0;
    const DISCOUNT_TYPE_FIXED = 1;

    protected $fillable = [
        'product_id',
        'type', // 0: single, 1: variant
        'name',
        'sku',
        'cost_price',
        'base_price',
        'discount_type',
        'discount_value',
        'discount_amount',
        'sell_price',
        'purchase_qty',
        'sell_qty',
        'purchase_return_qty',
        'sale_return_qty',
        'damage_qty',
        'expired_qty',
        'available_qty',
        'alert_qty',
        'status',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'deleted',
        'deleted_at',
        'deleted_by',
    ];

    protected $appends = ['variation_name', 'full_name'];

    public function product()
    {
        return $this->belongsTo(Product::class)
            ->where('deleted', Product::DELETED_NO)
            ->where('status', Product::STATUS_ACTIVE);
    }

    public function details()
    {
        return $this->hasMany(ProductVariationDetails::class, 'product_variation_id')
            ->where('deleted', ProductVariationDetails::DELETED_NO)
            ->where('status', ProductVariationDetails::STATUS_ACTIVE);
    }

    //variation name only
    public function getVariationNameAttribute()
    {
        return $this->details
            ->map(function ($detail) {
                return $detail->variationTemplate->name . ': ' . $detail->variationTemplateValue->name;
            })
            ->join(', ');
    }

    // product full name with variation
    public function getFullNameAttribute()
    {
        $variationName = $this->variation_name;
        return $this->product->name . ($variationName ? ' (' . $variationName . ')' : '');
    }
}
