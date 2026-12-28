<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bs_customers', function (Blueprint $table) {
            $table->string('security_question', 20)->nullable();
            $table->string('security_answer')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('bs_customers', fn (Blueprint $table) => $table->dropColumn(['security_question', 'security_answer']));
    }
};
