<?php

use App\Helpers\MigrationHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_no')->index();
            $table->unsignedBigInteger('customer_id')->index();
            $table->unsignedBigInteger('payment_method_id')->index();
            $table->unsignedBigInteger('shipping_method_id')->index();
            $table->dateTime('order_date')->nullable();
            $table->dateTime('delivery_date')->nullable();
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->decimal('due_amount', 12, 2)->default(0);

            $table->string('tracking_code')->nullable();
            $table->string('consignment_id')->nullable();

            $table->unsignedBigInteger('invoice_status')->default(0)->index()->comment('0=pending, 1=completed, 2=cancelled, 3=refunded');
            $table->tinyInteger('is_dispatch')->default(0)->comment('0=no, 1=yes');
            $table->unsignedBigInteger('dispatched_by')->nullable();
            $table->dateTime('dispatched_at')->nullable();

            $table->tinyInteger('is_delivered')->default(0)->comment('0=no, 1=yes');
            $table->text('order_note')->nullable();
            MigrationHelper::getCommonColumns($table);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
