<?php

namespace App\Models\Products;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;
    protected $table = 'categories';
    public $timestamps = false;

    const TYPE_DEFAULT = 0;
    const TYPE_OTHER = 1;
    const TYPES = [
        self::TYPE_DEFAULT => 'Default',
        self::TYPE_OTHER   => 'Other',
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
        'type', // 0: default, 1: other
        'name',
        'slug',
        'image',
        'is_featured',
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
        if ($this->image != null && $this->image != '') {
            return asset($this->image);
        }
        return asset('admin/images/category.png');
    }

    public function subcategories() {
        return $this->hasMany(SubCategory::class, 'category_id', 'id')
            ->where('status', SubCategory::STATUS_ACTIVE)
            ->where('deleted', SubCategory::DELETED_NO);
    }

    public function createdBy() {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function products() {
        return $this->hasMany(Product::class, 'product_category_id', 'id')
            ->where('deleted', Product::DELETED_NO);
    }

}