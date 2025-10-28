@extends('layouts.app')
@section('tittle','Manajemen Menu')
@section('content')

<a href="{{ route('customers.create') }}" class="btn btn-success mt-5">Tambah</a>
@if ($errors)
@foreach ($errors->all() as $i )
<div class="alert alert-danger mt-3 mb-3">
    {{ $i }}
</div>

@endforeach

@endif

<div class="card mt-5 mb-5">
    <div class="card-header">Manajemen pelanggan</div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nama pelanggan</th>
                    <th scope="col">Jenis kelamin</th>
                    <th scope="col">nomer telepon</th>
                    <th scope="col">alamat</th>
                    <th scope="col">Aksi</th>
                </tr>

            </thead>
            @php
                $no = 1;
            @endphp
            <tbody> 
                @foreach ($customers as $i )
                <tr>
                    <th scope="row">{{ $no++ }}</th>
                    <td>{{ $i->nama_customer}}</td>
                    <td>{{ $i->jenis_kelamin  === "L" ? 'Laki-laki' : 'Perempuan'  }}</td>
                    <td>{{ $i->nomer_tlp }}</td>
                    <td>{{ $i->alamat }}</td>
                    <td class="d-flex" style="gap:0.5rem;">
                        <a href="{{ route('customers.edit',$i->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('customers.destroy',$i->id) }}" method="post" onsubmit="return confirm('Yakin mau hapus??')">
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