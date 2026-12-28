<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Option extends Model
{
    protected $table = 'bs_options';
    public $timestamps = false;
    protected $fillable = ['name', 'price', 'is_available'];
    protected $casts = ['is_available' => 'boolean'];
}
