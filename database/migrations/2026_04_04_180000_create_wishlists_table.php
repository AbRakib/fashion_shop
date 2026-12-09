<?php

use App\Helpers\MigrationHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id')->index();
            $table->unsignedBigInteger('product_id')->index();

            MigrationHelper::getCommonColumns($table);

            $table->unique(['customer_id', 'product_id', 'deleted'], 'wishlists_customer_product_deleted_unique');
        });
    }

    public function down(): void {
        Schema::dropIfExists('wishlists');
    }
};
