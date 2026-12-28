<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    public const QUESTIONS = [
        'makanan' => 'Apa makanan favorit masa kecil Anda?',
        'sekolah' => 'Apa nama sekolah dasar Anda?',
        'sahabat' => 'Siapa nama sahabat masa kecil Anda?',
    ];

    protected $table = 'bs_customers';
    protected $fillable = ['name', 'password', 'security_question', 'security_answer'];
    protected $hidden = ['password', 'security_answer'];
    protected $casts = ['password' => 'hashed'];

    // Jawaban disamakan dulu supaya huruf besar/spasi tidak berpengaruh
    public static function normalize(string $answer): string
    {
        return mb_strtolower(trim($answer));
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
