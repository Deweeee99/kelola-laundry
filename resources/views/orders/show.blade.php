@extends('layouts.app')
@section('title','Detail Pesanan')
@section('content')
<a href="{{ route('orders.index') }}" class="btn btn-danger mt-5">Back</a>
<div class="card mt-4">
    <div class="card-header">Detail Pesanan - {{ $order->id }}</div>
    <div class="card-body">
        <div class="list-group list-group-flush">
            <div class="list-group-item">Nomor Meja: {{ $order->table->no_meja }}</div>
            <div class="list-group-item">Nama Customer: {{ $order->customer->nama_customer }}</div>
            <div class="list-group-item">Pramusaji: {{ $order->user->name }}</div>
        </div>
    </div>
</div>
<div class="card mt-4">
    <div class="card-header">Daftar Pesanan</div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nama Menu</th>
                    <th scope="col">Jumlah Pesanan</th>
                    <th scope="col">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->detailOrders as $i)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $i->menu->nama_menu }}</td>
                    <td>{{ $i->jumlah_pesanan }}</td>
                    <td>Rp{{ number_format($i->jumlah_pesanan * $i->menu->harga, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr>
                    <th colspan="3" class="text-end">Total</th>
                    <th>Rp{{ number_format($order->detailOrders->sum(function($i) { return $i->jumlah_pesanan * $i->menu->harga; }), 0, ',', '.') }}</th>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection