<?php

namespace App\Models\Products;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;
    protected $table = 'brands';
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


    public function createdBy() {
        return $this->belongsTo(User::class, 'created_by');
    }
}
