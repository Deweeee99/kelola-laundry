@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Buat Pesanan Baru</h2>

    {{-- Menampilkan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form untuk membuat pesanan --}}
    <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        {{-- Nomor Meja --}}
        <div class="mb-3">
            <label for="no_meja" class="form-label">Nomor Meja</label>
            <select name="no_meja" id="no_meja" class="form-select" required>
                <option value="">-- Pilih Meja --</option>
                @foreach ($tables as $table)
                    <option value="{{ $table->no_meja }}" {{ old('no_meja') == $table->no_meja ? 'selected' : '' }}>
                        Meja {{ $table->no_meja }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Nomor Telepon Customer --}}
        <div class="mb-3">
            <label for="nomer_tlp" class="form-label">Nomor Telepon Pelanggan</label>
            <input type="text" name="nomer_tlp" id="nomer_tlp" class="form-control" value="{{ old('nomer_tlp') }}" required>
        </div>

        {{-- Menu dan jumlah pesanan --}}
        <div id="menu-list">
            <div class="menu-item mb-3">
                <label class="form-label">Pilih Menu</label>
                <select name="nama_menu[]" class="form-select" required>
                    <option value="">-- Pilih Menu --</option>
                    @foreach ($menus as $menu)
                        <option value="{{ $menu->id }}">{{ $menu->nama_menu }} - Rp{{ number_format($menu->harga, 0, ',', '.') }}</option>
                    @endforeach
                </select>

                <label class="form-label mt-2">Jumlah</label>
                <input type="number" name="jumlah_pesanan[]" class="form-control" min="1" value="1" required>

                <button type="button" class="btn btn-danger btn-sm mt-2 remove-menu">Hapus</button>
            </div>
        </div>

        {{-- Tombol tambah menu baru --}}
        <button type="button" class="btn btn-secondary mb-3" id="add-menu">+ Tambah Menu</button>

        {{-- Tombol submit --}}
        <div class="text-end">
            <button type="submit" class="btn btn-primary">Buat Pesanan</button>
        </div>
    </form>
</div>

{{-- Script untuk menambah menu dinamis --}}
<script>
    document.getElementById('add-menu').addEventListener('click', function () {
        const menuList = document.getElementById('menu-list');
        const newMenu = document.querySelector('.menu-item').cloneNode(true);

        // Kosongkan input dan select di menu baru
        newMenu.querySelector('select').value = '';
        newMenu.querySelector('input').value = 1;
        menuList.appendChild(newMenu);
    });

    // Event untuk menghapus menu
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-menu')) {
            const items = document.querySelectorAll('.menu-item');
            if (items.length > 1) e.target.closest('.menu-item').remove();
        }
    });
</script>
@endsection
