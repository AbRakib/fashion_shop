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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_no', 32)->unique()->index()->nullable()->comment('unique transaction no');
            $table->string('batch_no', 64)->nullable()->index()->comment('same batch for related transaction rows');
            $table->date('date')->index()->comment('transaction date');
            $table->unsignedTinyInteger('type')->index()->comment('0=invoice,1=invoice_payment,2=purchase,3=purchase_payment,4=invoice_return,5=invoice_return_payment,6=purchase_return,7=purchase_return_payment,8=expense,9=income,10=opening_product,11=opening_customer,12=opening_supplier');
            $table->unsignedBigInteger('account_id')->index();
            $table->unsignedTinyInteger('flow')->index()->comment('0=in,1=out');
            $table->decimal('amount', 12, 2)->default(0)->comment('transaction amount');
            $table->unsignedBigInteger('reference_id')->nullable()->comment('id from respective table');
            $table->text('description')->nullable()->comment('transaction description');

            \App\Helpers\MigrationHelper::getCommonColumns($table);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
