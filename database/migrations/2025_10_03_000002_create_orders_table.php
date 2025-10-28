<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_table')->constrained('tables', 'id');
            $table->unsignedBigInteger('id_customer')->constrained('customers', 'id');
            $table->unsignedBigInteger('id_user')->constrained('users', 'id');
            $table->timestamps();
        });
        Schema::create('detail_orders', function (Blueprint $table) {
           $table->id('id');
            $table->foreignId('id_order')->constrained('orders', 'id')->cascadeOnDelete();
            $table->foreignId('id_menu')->constrained('menus', 'id');
            $table->integer('jumlah_pesanan');
            $table->timestamps();
        });
        Schema::create('transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('id');
            $table->unsignedBigInteger('id_order')->constrained('orders', 'id');
            $table->unsignedBigInteger('id_table')->constrained('tables', 'id');
            $table->integer('total');
            $table->integer('bayar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('detail_orders');
        Schema::dropIfExists('orders');
    }
};
