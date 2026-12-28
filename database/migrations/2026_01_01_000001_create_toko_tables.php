<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bs_products', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('name');
            $table->unsignedInteger('price');
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('bs_orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('customer_name');
            $table->string('phone', 20);
            $table->string('delivery_method');
            $table->text('address')->nullable();
            $table->text('note')->nullable();
            $table->json('custom')->nullable();
            $table->string('payment_method');
            $table->string('payment_status')->default('menunggu');
            $table->string('payment_proof')->nullable();
            $table->string('status')->default('baru');
            $table->unsignedInteger('total');
            $table->timestamps();
        });

        Schema::create('bs_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('bs_orders')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('bs_products')->nullOnDelete();
            $table->string('product_name');
            $table->unsignedInteger('price');
            $table->unsignedInteger('qty');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bs_order_items');
        Schema::dropIfExists('bs_orders');
        Schema::dropIfExists('bs_products');
    }
};
