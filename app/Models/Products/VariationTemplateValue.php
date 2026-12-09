<?php

namespace App\Models\Products;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VariationTemplateValue extends Model
{
    use HasFactory;
    protected $table = 'variation_template_values';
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
        'variation_template_id',
        'name',
        'status',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'deleted',
        'deleted_at',
        'deleted_by',
    ];

    public function variationTemplate()
    {
        return $this->belongsTo(VariationTemplate::class)
            ->where('status', VariationTemplate::STATUS_ACTIVE)
            ->where('deleted', VariationTemplate::DELETED_NO);
    }
}
