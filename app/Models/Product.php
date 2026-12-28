<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'bs_products';

    protected $fillable = ['category', 'name', 'price', 'image', 'description', 'is_available'];

    protected $casts = ['is_available' => 'boolean'];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
