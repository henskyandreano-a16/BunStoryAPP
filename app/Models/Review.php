<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    public const TYPES = ['ulasan' => 'Ulasan / Komentar', 'saran' => 'Kritik & Saran', 'komplain' => 'Komplain'];

    protected $table = 'bs_reviews';
    protected $fillable = ['customer_id', 'type', 'rating', 'body', 'reply', 'is_hidden', 'photo'];
    protected $casts = ['is_hidden' => 'boolean'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Yang boleh tampil untuk umum
    public function scopeVisible($query)
    {
        return $query->where('type', 'ulasan')->where('is_hidden', false);
    }
}
