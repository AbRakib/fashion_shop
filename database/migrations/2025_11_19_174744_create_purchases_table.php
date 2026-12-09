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
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->string('purchase_no')->nullable()->index();
            $table->unsignedBigInteger('supplier_id')->index();
            $table->date('purchase_date')->nullable()->index();
            $table->date('payment_date')->nullable();
            $table->decimal('subtotal', 12,2)->default(0);
            $table->integer('discount_type')->default(0);
            $table->decimal('discount_value', 12,2)->default(0);
            $table->decimal('discount_amount', 12,2)->default(0);
            $table->decimal('total_amount', 12,2)->default(0)->comment('subtotal - discount amount');
            $table->decimal('delivery_charge', 12,2)->default(0);
            $table->decimal('payable_amount', 12,2)->default(0)->comment('total amount + shipping cost');
            $table->decimal('paid_amount', 12,2)->default(0);
            $table->decimal('due_amount', 12,2)->default(0);
            $table->unsignedTinyInteger('payment_status')->default(0)->comment('0=unpaid, 1=partial, 2=paid');
            $table->text('note')->nullable();

            \App\Helpers\MigrationHelper::getCommonColumns($table);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
