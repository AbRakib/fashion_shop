<?php

namespace App\Models\Products;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;
    protected $table = 'product_images';
    public $timestamps = false;

    const IMAGE_TYPE_PRIMARY = 0;
    const IMAGE_TYPE_OTHER = 1;
    const IMAGE_TYPE_VARIATION = 2;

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
        'product_variation_id',
        'product_id',
        'type', // 0: primary, 1: other, 2: variation   
        'color_value_id',
        'image',
        'status',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'deleted',
        'deleted_at',
        'deleted_by',
    ];

    public function getShowImageAttribute() {
        if (!empty($this->image)) {
            return asset('storage/' . $this->image);
        }
        return asset('/images/default.png');
    }

}
