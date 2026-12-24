<?php

use App\Helpers\MigrationHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outlets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address');
            $table->string('phone');
            $table->string('shopping_hours');
            $table->string('weekly_closed_day');
            $table->text('map_link');

            MigrationHelper::getCommonColumns($table);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outlets');
    }
};
