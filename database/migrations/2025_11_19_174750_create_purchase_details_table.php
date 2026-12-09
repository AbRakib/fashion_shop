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
        Schema::create('purchase_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('purchase_id')->index();
            $table->unsignedBigInteger('product_id')->index();
            $table->unsignedBigInteger('variation_id')->index();
            $table->string('barcode')->nullable()->index();
            $table->decimal('cost_price', 12,2)->default(0);
            $table->decimal('sell_price', 12,2)->default(0);
            $table->decimal('purchase_qty', 12,2)->default(0);
            $table->decimal('qty', 12,2)->default(0)->comment('received qty');
            $table->decimal('sell_qty', 12,2)->default(0);
            $table->decimal('return_qty', 12,2)->default(0);
            $table->decimal('available_qty', 12,2)->default(0)->comment('qty - sell_qty - return_qty');
            $table->decimal('subtotal', 12,2)->default(0);
            $table->date('expire_date')->nullable();

            \App\Helpers\MigrationHelper::getCommonColumns($table);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_details');
    }
};
