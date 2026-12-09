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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->index();
            $table->unsignedTinyInteger('type')->default(0)->index()->comment('0=cash_bank,1=sales,2=receivable,3=payable,4=inventory,5=cogs,6=expense,7=income,8=owner_equity,9=sales_return,10=sales_return_cogs');
            $table->string('slug', 255)->nullable();
            $table->string('account_no', 255)->nullable();
            $table->text('description')->nullable();
            $table->decimal('opening_balance', 12, 2)->default(0.00);
            $table->decimal('available_balance', 12, 2)->default(0.00)->comment('current balance');
            $table->unsignedTinyInteger('is_default')->default(0)->comment('0=No,1=Yes');

            \App\Helpers\MigrationHelper::getCommonColumns($table);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
