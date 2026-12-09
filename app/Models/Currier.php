<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currier extends Model {
    
    protected $table = 'curriers';
    public $timestamps = false;

    const DELETED_NO = 0;
    const DELETED_YES = 1;
    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;

    protected $fillable = [
        'currier_url',
        'currier_api',
        'currier_key',
        'status',
        'deleted',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
    ];
}
