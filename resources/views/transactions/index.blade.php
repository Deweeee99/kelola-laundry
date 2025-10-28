@extends('layouts.app')
@section('title', 'Daftar Transaksi')
@section('content')
<a href="{{ route('transactions.create') }}" class="btn btn-success mt-5">Create</a>
<div class="card mt-4">
    <div class="card-header">Daftar Transaksi</div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Order ID</th>
                    <th scope="col">Nomor Meja</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transactions as $i)
                <tr>
                    <td scope="row">{{ $loop->iteration }}</td>
                    <td>{{ $i->id_order }}</td>
                    <td>{{ $i->table->no_meja }}</td>
                    <td class="flex flex-wrap" style="gap: 0.5rem;">
                        <a href="{{ route('transactions.show', $i->id) }}" class="btn btn-primary">Show</a>
                        <a href="{{ route('transactions.edit', $i->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('transactions.destroy', $i->id) }}" onsubmit="return confirm('Are you sure')" method="POST">
                            @csrf
                            @method('DESTROY')
                            <button class="btn btn danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection