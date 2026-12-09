<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserTableSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $user = new User();
        $user->type = User::USER_TYPE_SUPER_ADMIN;
        $user->name = 'Super Admin';
        $user->phone = '01680651229';
        $user->address = 'Mirpur-1, Dhaka, Bangladesh';
        $user->gender_id = User::GENDER_MALE;
        $user->email = 'superadmin@gmail.com';
        $user->password = bcrypt('123456');
        $user->status = User::STATUS_ACTIVE;
        $user->created_at = now();
        $user->created_by = 1;
        $user->updated_at = now();
        $user->updated_by = 1;
        $user->save();

        $user = new User();
        $user->type = User::USER_TYPE_ADMIN;
        $user->name = 'Admin';
        $user->phone = '01700000001';
        $user->address = 'Dhaka, Bangladesh';
        $user->gender_id = User::GENDER_MALE;
        $user->email = 'admin@gmail.com';
        $user->password = bcrypt('123456');
        $user->status = User::STATUS_ACTIVE;
        $user->created_at = now();
        $user->created_by = 1;
        $user->updated_at = now();
        $user->updated_by = 1;
        $user->save();
    }
}
