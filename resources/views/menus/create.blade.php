@extends('layouts.app')
@section('title','Tambah Menu')
@section('content')
<a href="{{ route('menus.index') }}" class="btn btn-danger mt-3 mb-3">Kembali</a>
@if ($errors)
@foreach ($errors->all() as $i)

<div class="alert alert-danger mt-3 mb-3">
    {{ $i }}
</div>

@endforeach

@endif
<div class="card mt-5 mb-5">
    <div class="card-header">Tambah menu</div>
    <div class="card-body">
        <form action="{{ route('menus.store') }}" method="post">
            @method('POST')
            @csrf

            <div class="mt-3">
                <label for="nama_menu" class="form-label">Nama menu</label>
                <input type="text" class="form-control" name="nama_menu" placeholder="Masukkan menu" value="{{ old('nama_menu') }}">

            </div>
            <div class="mt-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="text" class="form-control" name="harga" placeholder="Masukkan harga" value="{{ old('harga') }}">

            </div>

            <button class="btn btn-success mb-3">Kirim</button>

        </form>
    </div>
</div>

@endsection