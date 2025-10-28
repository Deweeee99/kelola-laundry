@extends('layouts.app')
@section('title','Edit Menu')
@section('content')
<a href="{{ route('customers.index') }}" class="btn btn-danger mt-3 mb-3">Kembali</a>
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
        <form action="{{ route('customers.update',$customer->id) }}" method="post">
            @csrf
            @method('PUT')

            <div class="mt-3">
                <label for="nama_customer" class="form-label">Nama pelanggan</label>
                <input type="text" name="nama_customer" class="form-control" placeholder="Masukkan nama" value="{{old('nama_customers') ?? $customer->nama_customer }}">
            </div>
            <div class="mt-3">
                <label for="jenis_kelamin" class="form-label">Jenis kelamin</label>
                <select name="jenis_kelamin" id="" class="form-select">
                    <option value="">Pilih jenis kelamin</option>
                    <option value="L"{{ old('jenis_kelamin') ?? $customer->jenis_kelamin ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P"{{ old('jenis_kelamin') ?? $customer->jenis_kelamin  ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="mt-3">
                <label for="nomer_tlp" class="form-label">Nomer telepon</label>
                <input type="text" name="nomer_tlp" class="form-control" placeholder="Masukkan nomer" value="{{ $customer->nomer_tlp }}">
            </div>
            <div class="mt-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-control" placeholder="Masukkan alamat" value="{{ $customer->alamat }}">
            </div>
            <button class="btn btn-success mb-3 mt-3">Kirim</button>
        </form>
    </div>
</div>
@endsection