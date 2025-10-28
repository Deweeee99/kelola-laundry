@extends('layouts.app')
@section('title','Manajemen Pesanan')
@section('content')
<a href="{{ route('orders.create') }}" class="btn btn-success mt-3 mb-3">Buat</a>
@if ('errors')
@foreach ($errors->all() as $i )
<div class="alert alert-danger mt-3 mb-3">
    {{ $i }}
</div>

@endforeach

@endif

<div class="card mt-5 md-5">
    <div class="card-header">Manajemen pesanan</div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Meja</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Pramusaji</th>
                    <th scope="col">Aksi</th>
                    
                </tr>
            </thead>
            <tbody>
                @php
                    $no = 1;
                @endphp
                @foreach ($orders as $i )
                <tr>
                    <th scope="row">{{ $no++ }}</th>
                    <td>{{ $i->table->no_meja }}</td>
                    <td>{{ $i->customer->nama_customer }}</td>
                    <td>{{ $i->user->name }}</td>
                    <td class="d-flex" style="gap:0.5rem;">
                        <a href="{{ route('orders.show', $i->id) }}" class="btn btn-primary">Show</a>
                        <form action="{{ route('orders.destroy',$i->id) }}" method="post" onsubmit="return confirm('Yakinmau hapus?')">
                            @method('DELETE')
                            @csrf

                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
                
                @endforeach
            </tbody>
        </table>
        
    </div>
</div>

@endsection