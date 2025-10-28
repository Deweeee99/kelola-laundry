<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    protected $fillable = [
         'no_meja',
         'kapasitas',
         'status'
    ];

    public function order() {
        return $this->hasMany(Order::class,'id_table');
    }

    public function transaction() {
        return $this->hasMany(Transaction::class,'id_table');
    }
}
