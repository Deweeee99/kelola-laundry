@extends('layouts.app')
@section('title','Edit Menu')
@section('content')
<a href="{{ route('menus.index') }}" class="btn btn-danger mt-3 mb-3">Kembali</a>
@if ($errors)
@foreach ($errors->all() as $i)
<div class="alert alert-danger mb-3 mt-3">
    {{ $i }}
</div>

@endforeach

@endif
<div class="card mb-5 mt-5">
    <div class="card-header">Edit menu</div>
    <div class="card-body">
        <form action="{{ route('menus.update',$menu->id) }}" method="post">
            @csrf
            @method('PUT')

            <div class="mt-3">
                <label for="nama_menu" class="form-label">Nama menu</label>
                <input type="text" name="nama_menu" class="form-control" placeholder="Masukkan menu" value="{{ old('nama_menu') ?? $menu->nama_menu }}">
            </div>
            <div class="mt-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="text" name="harga" class="form-control" placeholder="Masukkan harga" value="{{ old('harga') ?? $menu->harga }}">
            </div>
            <button class="btn btn-success mb-3 mt-3">Kirim</button>
        </form>
    </div>
</div>
@endsection