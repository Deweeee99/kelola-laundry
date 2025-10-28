@extends('layouts.app')
@section('title','Edit Meja')
@section('content')
<a href="{{ route('tables.index') }}" class="btn btn-danger mt3 mb-3">Kembali</a>
@if ($errors)
@foreach ($errors->all() as $i)
<div class="alert alert-danger mb-3 mt-3">
    {{ $i }}
</div>

@endforeach

@endif
<div class="card mb-5 mt-5">
    <div class="card-header">Edit meja</div>
    <div class="card-body">
        <form action="{{ route('tables.update',$table->id) }}" method="post">
            @csrf
            @method('PUT')

           <div class="mt-3">
                <label for="no_meja" class="form-label">Nomer meja</label>
                <input type="text" class="form-control" name="no_meja" placeholder="Masukkan nomer meja" value="{{ old('no_meja') ?? $table->no_meja }}">

            </div>
            <div class="mt-3">
                <label for="kapasitas" class="form-label">Kapasitas</label>
               <input type="text" class="form-control" name="kapasitas" placeholder="Masukkan jumlah kapasitas" value="{{ old('kapasitas') ?? $table->kapasitas  }}">
            </div>
            <div class="mt-3">
                <label for="status" class="form-label">status</label>
                <select name="status" id="" class="form-select">
                    <option value="">Pilih status</option>
                    <option value="kosong" {{ old('status') ?? $table->status == 'kosong' ? 'selected': '' }}>Kosong</option>
                    <option value="terisi" {{ old('status') ?? $table->status == 'terisi' ? 'selected': '' }}>Terisi</option>
                    <option value="menunggu" {{ old('status') ?? $table->status == 'menunggu' ? 'selected': '' }}>Menunggu</option>
                </select>
            </div>
            <button class="btn btn-success mb-3 mt-3">Kirim</button>
        </form>
    </div>
</div>
@endsection