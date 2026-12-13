<?php

use App\Helpers\MigrationHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('image', 255)->nullable();
            $table->string('link', 255)->nullable();
            MigrationHelper::getCommonColumns($table);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
