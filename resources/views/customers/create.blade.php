@extends('layouts.app')
@section('title','Tambah Menu')
@section('content')
<a href="{{ route('customers.index') }}" class="btn btn-danger mt-3 mb-3">Kembali</a>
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
        <form action="{{ route('customers.store') }}" method="post">
            @method('POST')
            @csrf

            <div class="mt-3">
                <label for="nama_customer" class="form-label">Nama pelanggan</label>
                <input type="text" class="form-control" name="nama_customer" placeholder="Masukkan nama pelanggan" value="{{ old('nama_customer') }}">

            </div>
            <div class="mt-3">
                <label for="jenis_kelamin" class="form-label">Jenis kelamin</label>
                <select name="jenis_kelamin" id="" class="form-select">
                    <option value="">Pilih jenis kelamin</option>
                    <option value="L"{{ old('jenis_kelamin') == 'L' ? 'selected' : ''}}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin') == 'p' ? 'selected' : ''}}>Perempuan</option>
                </select>
            </div>
            <div class="mt-3">
                <label for="nomer_tlp" class="form-label">Nomer telepon</label>
                <input type="text" class="form-control" name="nomer_tlp" placeholder="Masukkan nomer telepon" value="{{ old('nomer_tlp') }}">

            </div>
            <div class="mt-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input type="text" class="form-control" name="alamat" placeholder="Masukkan alamat" value="{{ old('alamat') }}">

            </div>

            <button class="btn btn-success mb-3">Kirim</button>

        </form>
    </div>
</div>

@endsection