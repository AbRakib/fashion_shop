<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE `orders` MODIFY `invoice_status` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '0=pending, 1=confirmed, 2=sent to courier, 3=delivered, 4=completed, 5=cancelled, 6=refunded'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `orders` MODIFY `invoice_status` BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '0=pending, 1=completed, 2=cancelled, 3=refunded'");
    }
};
