<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bs_orders', fn (Blueprint $table) => $table->string('reject_reason', 200)->nullable());
    }

    public function down(): void
    {
        Schema::table('bs_orders', fn (Blueprint $table) => $table->dropColumn('reject_reason'));
    }
};
