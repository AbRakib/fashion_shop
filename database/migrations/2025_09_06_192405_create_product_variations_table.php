<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_variations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id')->nullable()->index();
            $table->unsignedTinyInteger('type')->default(0)->comment('0=single,1=variant');
            $table->string('name')->nullable()->index();
            $table->string('sku')->nullable()->index();
            $table->decimal('cost_price', 10,2)->default(0);
            $table->decimal('base_price', 10,2)->default(0);
            $table->unsignedTinyInteger('discount_type')->default(0)->comment('0=percent, 1=amount');
            $table->decimal('discount_value', 12,2)->default(0);
            $table->decimal('discount_amount', 12,2)->default(0);
            $table->decimal('sell_price', 12,2)->default(0);
            $table->decimal('purchase_qty', 12,2)->default(0);
            $table->decimal('sell_qty', 12,2)->default(0);
            $table->decimal('purchase_return_qty', 12,2)->default(0);
            $table->decimal('sale_return_qty', 12,2)->default(0);
            $table->decimal('damage_qty', 12,2)->default(0);
            $table->decimal('expired_qty', 12,2)->default(0);
            $table->decimal('available_qty', 12,2)->default(0)->comment('available_qty = purchase_qty - sell_qty - purchase_return_qty - sale_return_qty - damage_qty - expired_qty');
            $table->decimal('alert_qty', 12,2)->default(0);

            \App\Helpers\MigrationHelper::getCommonColumns($table);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variations');
    }
};
