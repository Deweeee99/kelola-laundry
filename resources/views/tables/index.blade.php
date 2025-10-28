@extends('layouts.app')
@section('tittle','Manajemen Meja')
@section('content')

<a href="{{ route('tables.create') }}" class="btn btn-success mt-5">Tambah</a>
@if ($errors)
@foreach ($errors->all() as $i )
<div class="alert alert-danger mt-3 mb-3">
    {{ $i }}
</div>

@endforeach

@endif

<div class="card mt-5 mb-5">
    <div class="card-header">Manajemen Meja</div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nomer meja</th>
                    <th scope="col">Kapasitas</th>
                    <th scope="col">status</th>
                    <th scope="col">Aksi</th>
                </tr>

            </thead>
            @php
                $no = 1;
            @endphp
            <tbody> 
                @foreach ($tables as $i )
                <tr>
                    <th scope="row">{{ $no++ }}</th>
                    <td>{{ $i->no_meja}}</td>
                    <td>{{ $i->kapasitas}}</td>
                    <td>{{ $i->status }}</td>

                    <td class="d-flex" style="gap:0.5rem;">
                        <a href="{{ route('tables.edit',$i->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('tables.destroy',$i->id) }}" method="post" onsubmit="return confirm('Yakin mau hapus??')">
                            @csrf
                            @method('DELETE')   
                            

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