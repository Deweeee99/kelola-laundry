<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [

        'id_menu',
        'id_table',
        'id_customer', 
        'tlp_custoemr',
        'jumlah_pesanan', 
        'id_user'
    ];

    public function menu() {
        return $this->belongsTo(Menu::class,'id_menu');
    }

    public function customer() {
        return $this->belongsTo(Customer::class,'id_customer');
    }

    public function user() {
        return $this->belongsTo(User::class,'id_user');
    }
    public function table() {
        return $this->belongsTo(Table::class,'id_table');
    }
    public function detailOrders() {
        return $this->hasMany(DetailOrder::class, 'id_order');
    }
}
