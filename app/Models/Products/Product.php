<?php

namespace App\Models\Products;

use App\Models\Sales\Wishlist;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $table = 'products';
    public $timestamps = false;

    const UNIT_TYPE_SINGLE = 0;
    const UNIT_TYPE_MULTIPLE= 1;
    const UNIT_TYPES = [
        self::UNIT_TYPE_SINGLE => 'Single',
        self::UNIT_TYPE_MULTIPLE => 'Multiple',
    ];

    const VARIATION_TYPE_SINGLE = 0;
    const VARIATION_TYPE_VARIANT= 1;
    const VARIATION_TYPES = [
        self::VARIATION_TYPE_SINGLE => 'Single',
        self::VARIATION_TYPE_VARIANT => 'Variant',
    ];

    const DISCOUNT_TYPE_PERCENT = 0;
    const DISCOUNT_TYPE_FIXED= 1; 

    const IS_PUBLISHED_NO = 0;
    const IS_PUBLISHED_YES = 1;

    const HAS_WHOLESALE_PRICE_NO = 0;
    const HAS_WHOLESALE_PRICE_YES = 1; 

    const HAS_SERIAL_NO_NO = 0;
    const HAS_SERIAL_NO_YES = 1; 

    const HAS_WARRANTY_NO = 0;
    const HAS_WARRANTY_YES = 1; 

    const IS_FEATURED_NO = 0;
    const IS_FEATURED_YES = 1; 

    const IS_BEST_SELL_NO = 0;
    const IS_BEST_SELL_YES = 1; 

    const IS_NEW_ARRIVAL_NO = 0;
    const IS_NEW_ARRIVAL_YES = 1; 

    const IS_STOCK_OUT_NO = 0;
    const IS_STOCK_OUT_YES = 1;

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
        'product_category_id',
        'product_sub_category_id',
        'product_brand_id',   
        'type', // 0: single, 1: variant
        'name',
        'slug',
        'sku',
        'unit_type', // 0: single, 1: multiple
        'unit_id',
        'secondary_unit_id',
        'tax_id',
        'cost_price',
        'base_price',
        'discount_type', // 0: percentage, 1: fixed
        'discount_value',
        'discount_amount',
        'sell_price',
        'min_purchase_price',
        'max_purchase_price',
        'min_sell_price',
        'max_sell_price',
        'has_wholesale_price', // 0: no, 1: yes
        'wholesale_discount_percent',
        'wholesale_min_qty',
        'purchase_qty',
        'sell_qty',
        'purchase_return_qty',
        'sale_return_qty',
        'damage_qty',
        'expired_qty',
        'available_qty',
        'alert_qty',
        'has_serial_no', // 0: no, 1: yes
        'rate_code',
        'has_warranty', // 0: no, 1: yes
        'warranty_days',
        'expiry_days',
        'is_published', // 0: no, 1: yes
        'is_featured', // 0: no, 1: yes
        'is_best_sell', // 0: no, 1: yes
        'is_new_arrival', // 0: no, 1: yes
        'is_stock_out', // 0: no, 1: yes
        'short_description',
        'description',
        'specification',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'meta_robots_tag',
        'canonical_url',
        'og_title',
        'og_description',
        'og_image',
        'og_url',
        'og_site_name',
        'article_published_at',
        'article_updated_at',
        'status',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'deleted',
        'deleted_at',
        'deleted_by',
    ];

    public function variations(){
        return $this->hasMany(ProductVariation::class, 'product_id', 'id')
            ->where('deleted', ProductVariation::DELETED_NO)
            ->where('status', ProductVariation::STATUS_ACTIVE);
    }

    public function category() {
        return $this->belongsTo(Category::class, 'product_category_id', 'id')
            ->where('deleted', Category::DELETED_NO)
            ->where('status', Category::STATUS_ACTIVE);
    }

    public function productImages() {
        return $this->hasMany(ProductImage::class, 'product_id', 'id')
            ->where('deleted', ProductImage::DELETED_NO)
            ->where('status', ProductImage::STATUS_ACTIVE);
    }

    public function unit() {
        return $this->belongsTo(Unit::class, 'unit_id', 'id')
            ->where('deleted', Unit::DELETED_NO)
            ->where('status', Unit::STATUS_ACTIVE);
    }

    public function brand() {
        return $this->belongsTo(Brand::class, 'product_brand_id', 'id')
            ->where('deleted', Brand::DELETED_NO)
            ->where('status', Brand::STATUS_ACTIVE);
    }

    public function wishlists() {
        return $this->hasMany(Wishlist::class, 'product_id', 'id')
            ->where('deleted', Wishlist::DELETED_NO)
            ->where('status', Wishlist::STATUS_ACTIVE);
    }
}
