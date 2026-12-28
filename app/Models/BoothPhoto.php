<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BoothPhoto extends Model
{
    protected $table = 'bs_booth_photos';
    protected $fillable = ['name', 'photo'];
}
