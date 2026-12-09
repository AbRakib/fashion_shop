<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use HasFactory, Notifiable;
    protected $table   = 'users';
    public $timestamps = false;

    const USER_TYPE_SUPER_ADMIN = 0;
    const USER_TYPE_ADMIN       = 1;
    const USER_TYPE_EMPLOYEE    = 2;
    const USER_TYPE_REFERRER    = 3;
    const USER_TYPES            = [
        self::USER_TYPE_SUPER_ADMIN => 'Super Admin',
        self::USER_TYPE_ADMIN       => 'Admin',
        self::USER_TYPE_EMPLOYEE    => 'Employee',
        self::USER_TYPE_REFERRER    => 'Referrer',
    ];

    const IS_VERIFIED_NO  = 0;
    const IS_VERIFIED_YES = 1;

    const GENDER_MALE   = 0;
    const GENDER_FEMALE = 1;
    const GENDERS       = [
        self::GENDER_MALE   => 'Male',
        self::GENDER_FEMALE => 'Female',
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
        'type', //0=super admin, 1=admin, 2=employee, 3=referrer
        'role_id',
        'employee_id', //unique employee id
        'name',
        'email',
        'phone',
        'address',
        'image',
        'gender_id',
        'joining_date',
        'password',
        'verification_code',
        'is_verified',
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

    protected function casts(): array {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function getShowImageAttribute() {
        if ($this->image != null && $this->image != '') {
            return asset($this->image);
        }
        return asset('images/default.png');
    }
}
