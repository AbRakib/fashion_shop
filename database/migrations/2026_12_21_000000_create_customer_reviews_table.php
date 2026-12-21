<?php

use App\Helpers\MigrationHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id')->index();
            $table->string('title');
            $table->text('review_text');

            MigrationHelper::getCommonColumns($table);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_reviews');
    }
};
