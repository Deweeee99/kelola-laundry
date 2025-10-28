<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'id_order',
        'id_table',
        'total',
        'bayar'
    ];

    public function order() {
        return $this->belongsTo(Order::class,'id_order');
    }

    public function table() {
        return $this->belongsTo(Table::class,'id_table');
    }
}
