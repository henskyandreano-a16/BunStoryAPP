<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'bs_messages';

    protected $fillable = ['order_id', 'sender', 'body', 'read_at'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
