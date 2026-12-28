<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bs_options', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->unsignedInteger('price')->default(0);
            $table->boolean('is_available')->default(true);
        });

        // Pilihan lama dari config/toko.php dipindahkan ke database
        foreach (config('toko.custom', []) as $name => $price) {
            DB::table('bs_options')->insert(['name' => $name, 'price' => $price]);
        }

        Schema::table('bs_orders', fn (Blueprint $table) => $table->timestamp('paid_at')->nullable());
        DB::table('bs_orders')->where('payment_status', 'lunas')->update(['paid_at' => DB::raw('updated_at')]);

        Schema::create('bs_closings', function (Blueprint $table) {
            $table->id();
            $table->string('date', 10)->unique();
            $table->unsignedBigInteger('opening_cash')->default(0);
            $table->unsignedBigInteger('expense')->default(0);
            $table->unsignedBigInteger('counted_cash')->default(0);
            $table->unsignedBigInteger('total_sales')->default(0);
            $table->bigInteger('difference')->default(0);
            $table->string('note', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bs_closings');
        Schema::dropIfExists('bs_options');
        Schema::table('bs_orders', fn (Blueprint $table) => $table->dropColumn('paid_at'));
    }
};
