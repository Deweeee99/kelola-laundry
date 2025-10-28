@extends('layouts.app')
@section('title','Tambah Meja')
@section('content')
<a href="{{ route('tables.index') }}" class="btn btn-danger mt-3 mb-3">Kembali</a>
@if ($errors)
@foreach ($errors->all() as $i)

<div class="alert alert-danger mt-3 mb-3">
    {{ $i }}
</div>

@endforeach

@endif
<div class="card mt-5 mb-5">
    <div class="card-header">Tambah meja</div>
    <div class="card-body">
        <form action="{{ route('tables.store') }}" method="post">
            @method('POST')
            @csrf

            <div class="mt-3">
                <label for="no_meja" class="form-label">Nomer meja</label>
                <input type="text" class="form-control" name="no_meja" placeholder="Masukkan nomer meja" value="{{ old('no_meja') }}">

            </div>
            <div class="mt-3">
                <label for="kapasitas" class="form-label">Kapasitas</label>
               <input type="text" class="form-control" name="kapasitas" placeholder="Masukkan jumalh kapasitas" value="{{ old('kapasitas') }}">
            </div>
            <div class="mt-3">
                <label for="status" class="form-label">status</label>
                <select name="status" id="" class="form-select">
                    <option value="">Pilih status</option>
                    <option value="kosong" {{ old('status') == 'kosong' ? 'selected': '' }}>Kosong</option>
                    <option value="terisi" {{ old('status') == 'terisi' ? 'selected': '' }}>Terisi</option>
                    <option value="menunggu" {{ old('status') == 'menunggu' ? 'selected': '' }}>Menunggu</option>
                </select>
            </div>


            <button class="btn btn-success mb-3">Kirim</button>

        </form>
    </div>
</div>

@endsection