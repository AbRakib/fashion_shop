<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminNotification extends Model {
    protected $fillable = ['order_id', 'message', 'read_at'];
    protected $casts = ['read_at' => 'datetime'];
}
