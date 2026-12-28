<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bs_orders', function (Blueprint $table) {
            $table->string('cancel_reason', 200)->nullable();
            $table->boolean('no_refund')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('bs_orders', fn (Blueprint $table) => $table->dropColumn(['cancel_reason', 'no_refund']));
    }
};
