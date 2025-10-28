@extends('layouts.app')
@section('tittle','Manajemen Menu')
@section('content')

<a href="{{ route('menus.create') }}" class="btn btn-success mt-5">Tambah</a>
@if ($errors)
@foreach ($errors->all() as $i )
<div class="alert alert-danger mt-3 mb-3">
    {{ $i }}
</div>

@endforeach

@endif

<div class="card mt-5 mb-5">
    <div class="card-header">Manajemen menu</div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nama menu</th>
                    <th scope="col">Harga</th>
                    <th  scope="col">Aksi</th>
                </tr>

            </thead>
            @php
                $no = 1;
            @endphp
            <tbody> 
                @foreach ($menus as $i )
                <tr>
                    <th scope="row">{{ $no++ }}</th>
                    <td>{{ $i->nama_menu }}</td>
                    <td>{{ $i->harga }}</td>
                    <td class="d-flex" style="gap:0.5rem;">
                        <a href="{{ route('menus.edit',$i->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('menus.destroy',$i->id) }}" method="post" onsubmit="return confirm('Yakin mau hapus??')">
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