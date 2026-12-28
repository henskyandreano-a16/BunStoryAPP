<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bs_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('bs_orders')->cascadeOnDelete();
            $table->string('sender', 10); // pembeli | admin
            $table->string('body', 1000);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bs_messages');
    }
};
