<?php

namespace App\Models\Purchase;

use App\Models\Products\Product;
use App\Models\Products\ProductVariation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseDetails extends Model
{
    use HasFactory;
    protected $table = 'purchase_details';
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
    
    protected $fillable = [
        'purchase_id',
        'product_id',
        'variation_id',  
        'barcode',
        'cost_price',
        'sell_price',
        'purchase_qty', 
        'qty',
        'sell_qty',
        'return_qty',
        'available_qty',
        'subtotal',
        'expire_date',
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
        static::creating(function ($details) {
            if (empty($details->barcode)) {
                do {
                    $barcode = random_int(1000000, 9999999); 
                } while (self::where('barcode', $barcode)->exists());

                $details->barcode = $barcode;
            }
        });
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id')
            ->where('deleted', Product::DELETED_NO)
            ->where('status', Product::STATUS_ACTIVE);
    }

    public function variation(){
        return $this->belongsTo(ProductVariation::class, 'variation_id', 'id')
            ->where('deleted', ProductVariation::DELETED_NO)
            ->where('status', ProductVariation::STATUS_ACTIVE);
    }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'purchase_id', 'id')
            ->where('deleted', Purchase::DELETED_NO)
            ->where('status', Purchase::STATUS_ACTIVE);
    }
}
