<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bs_reviews', function (Blueprint $table) {
            $table->string('photo')->nullable();
        });

        Schema::create('bs_photo_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->string('layout', 10); // satu | strip | kotak
            $table->string('bg_color', 7);
            $table->string('text_color', 7);
            $table->string('caption', 40)->nullable();
            $table->string('frame')->nullable(); // bingkai PNG transparan (opsional)
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Template awal, bisa diubah atau dihapus dari admin
        foreach ([
            ['Strip Pink', 'strip', '#f9a8d4', '#831843', 'Sweet moment with BunStory'],
            ['Polaroid Krem', 'satu', '#fff7ed', '#9a3412', 'Sando date!'],
            ['Kotak Ceria', 'kotak', '#ec4899', '#ffffff', 'Bestie BunStory'],
        ] as [$name, $layout, $bg, $text, $caption]) {
            DB::table('bs_photo_templates')->insert([
                'name' => $name, 'layout' => $layout, 'bg_color' => $bg, 'text_color' => $text,
                'caption' => $caption, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bs_photo_templates');
        Schema::table('bs_reviews', fn (Blueprint $table) => $table->dropColumn('photo'));
    }
};
