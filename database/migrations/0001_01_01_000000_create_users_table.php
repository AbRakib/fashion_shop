<?php

use App\Helpers\MigrationHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('type')->default(1)->comment('0=super-admin, 1=admin, 2=employee, 3=reffer');
            $table->unsignedBigInteger('role_id')->nullable();
            $table->string('employee_id')->nullable()->index();
            $table->string('name');
            $table->string('email')->nullable()->index();
            $table->string('phone',32)->nullable()->index();
            $table->text('address')->nullable();
            $table->string('image')->nullable();
            $table->unsignedTinyInteger('gender_id')->default(0)->comment('0=male, 1=female');
            $table->date('joining_date')->nullable();
            $table->string('password');
            $table->string('verification_code', 32)->nullable();
            $table->unsignedTinyInteger('is_verified')->default(0)->comment('0=not verified, 1=verified');
            $table->timestamp('last_login_at')->nullable();
            $table->timestamp('last_activity_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();

            MigrationHelper::getCommonColumns($table);
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
