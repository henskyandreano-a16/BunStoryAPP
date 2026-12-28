<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'bs_settings';
    protected $primaryKey = 'key';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['key', 'value'];

    // Nilai dari database, kalau kosong pakai bawaan config/toko.php
    public static function toko(): array
    {
        $saved = array_filter(static::pluck('value', 'key')->all(), fn ($v) => $v !== null && $v !== '');

        return $saved + [
            'bank' => config('toko.bank'),
            'rekening' => config('toko.rekening'),
            'atas_nama' => config('toko.atas_nama'),
            'is_open' => '1',
            'info' => '',
            'wa' => '082269228545',
        ];
    }

    public static function waUrl(string $text): string
    {
        $number = preg_replace('/^0/', '62', preg_replace('/\D/', '', static::toko()['wa']));

        return "https://wa.me/{$number}?text=" . rawurlencode($text);
    }
}
