<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Closing extends Model
{
    protected $table = 'bs_closings';

    protected $fillable = ['date', 'opening_cash', 'expense', 'counted_cash', 'total_sales', 'difference', 'note'];
}
