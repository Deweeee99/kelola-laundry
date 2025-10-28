<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailOrder extends Model
{
    protected $table = 'detail_orders';
    protected $fillable = ['id_order', 'id_menu', 'jumlah_pesanan'];

    public function order() {
        return $this->belongsTo(Order::class, 'id_order');
    }
    public function menu() {
        return $this->belongsTo(Menu::class, 'id_menu');
    }
}
