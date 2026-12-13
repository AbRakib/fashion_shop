<?php

namespace App\Models\Settings;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;
    const DELETED_NO = 0;
    const DELETED_YES = 1;

    public function getShowImageAttribute(): string
    {
        return asset($this->image ?: 'admin/images/logo-placeholder.png');
    }
}
