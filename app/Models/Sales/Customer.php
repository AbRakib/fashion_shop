<?php
namespace App\Models\Sales;
use App\Models\Sales\Wishlist;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable {
    use Notifiable;
    protected $table   = 'customers';
    public $timestamps = false;

    const CUSTOMER_TYPE_DEFAULT = 0;
    const CUSTOMER_TYPE_OTHER   = 1;

    const IS_VERIFIED_NO  = 0;
    const IS_VERIFIED_YES = 1;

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
        'type', // 0=default, 1=other
        'name',
        'email',
        'phone',
        'image',
        'division_id',
        'district_id',
        'thana_id',
        'address',
        'notes',
        'opening_balance',
        'current_balance',
        'password',
        'verification_code',
        'is_verified',
        'verified_at',
        'last_login_at',
        'last_activity_at',
        'status',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
        'deleted',
        'deleted_at',
        'deleted_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getShowImageAttribute() {
        if ($this->image != null && $this->image != '') {
            return asset($this->image);
        }
        return asset('images/default.png');
    }

    public function wishlists() {
        return $this->hasMany(Wishlist::class, 'customer_id', 'id')
            ->where('deleted', Wishlist::DELETED_NO)
            ->where('status', Wishlist::STATUS_ACTIVE);
    }
}
