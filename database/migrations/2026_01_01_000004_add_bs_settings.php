<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bs_settings', function (Blueprint $table) {
            $table->string('key', 50)->primary();
            $table->string('value', 500)->nullable();
        });

        Schema::table('bs_products', function (Blueprint $table) {
            $table->string('description', 200)->nullable();
            $table->boolean('is_available')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bs_settings');
        Schema::table('bs_products', fn (Blueprint $table) => $table->dropColumn(['description', 'is_available']));
    }
};
