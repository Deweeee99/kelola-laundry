@extends('layouts.app')
@section('title', 'Buat Transaksi')
@section('content')
<a href="{{ route('transactions.index') }}" class="btn btn-danger mt-5">Back</a>
<div class="card mt-4">
    <div class="card-header">Buat Transaksi</div>
    <div class="card-body">
        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf
            @method('POST')
            <div>
                <label for="id_order" class="form-label">Pilih Order</label>
                <select name="id_order" id="id_order" class="form-select" required>
                    <option value="">--- Pilih Order ---</option>
                    @foreach ($orders as $order)
                        <option value="{{ $order->id }}"
                            data-total="{{ $order->detailOrders->sum(function($d){ return $d->jumlah_pesanan * $d->menu->harga; }) }}">
                            Order ID {{ $order->id }} - {{ $order->customer->nama_customer }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mt-3">
                <label for="total" class="form-label">Total Harga</label>
                <div class="input-group">
                    <span class="input-group-text" id="">Rp</span>
                    <input type="number" name="total" id="total" class="form-control" readonly placeholder="Total akan muncul otomatis">
                </div>
            </div>
            <div class="mt-3">
                <label for="bayar">Bayar</label>
                <div class="input-group">
                    <span class="input-group-text" id="">Rp</span>
                    <input type="number" name="bayar" id="bayar" class="form-control" placeholder="Total bayar">
                </div>
            </div>
            <div class="mt-3">
                <label class="form-label">Kembalian</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="text" id="kembalian" class="form-control" readonly value="0">
                </div>
            </div>
            <button class="btn btn-success">Submit</button>
        </form>
    </div>
</div>
<script>
    const selectOrder = document.getElementById('id_order');
    const totalInput = document.getElementById('total');
    const bayarInput = document.getElementById('bayar');
    const kembalianInput = document.getElementById('kembalian');

    selectOrder.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const total = selectedOption.getAttribute('data-total');
        totalInput.value = total ? total : '';
        hitungKembalian();
    });

    bayarInput.addEventListener('input', hitungKembalian);

    function hitungKembalian() {
        const total = parseInt(totalInput.value) || 0;
        const bayar = parseInt(bayarInput.value) || 0;
        const kembalian = bayar - total;
        kembalianInput.value = kembalian > 0 ? kembalian : 0;
    }
</script> 
@endsection