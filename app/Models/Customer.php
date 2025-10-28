<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'nama_customer',
        'jenis_kelamin',
        'nomer_tlp',
        'alamat'
    ];

    public function orders() {
        return $this->hasMany(Order::class,'id_customer');
    }
}
