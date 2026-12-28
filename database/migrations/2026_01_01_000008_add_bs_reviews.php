<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bs_customers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->string('password');
            $table->timestamps();
        });

        Schema::create('bs_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('bs_customers')->cascadeOnDelete();
            $table->string('type', 10); // ulasan | saran | komplain
            $table->unsignedTinyInteger('rating')->nullable();
            $table->string('body', 1000);
            $table->string('reply', 1000)->nullable();
            $table->boolean('is_hidden')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bs_reviews');
        Schema::dropIfExists('bs_customers');
    }
};
