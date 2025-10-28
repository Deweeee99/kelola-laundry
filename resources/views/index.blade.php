@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="card mt-5 mb-5">
    <div class="card-header">Dashboard</div>
    <div class="card-body">Hello, {{ucfirst(Auth::user()->username)}}</div>
</div>
<div class="card mb-5">
    <div class="card-header">Data Restoran</div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-header">Menu</div>
                    <div class="card-body">
                        <p class="card-text fs-2">{{$menus}}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-header">Pesanan</div>
                    <div class="card-body">
                        <p class="card-text fs-2">{{$orders}}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-header">Table</div>
                    <div class="card-body">
                        <p class="card-text fs-2">{{$tables}}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-header">Transaksi</div>
                    <div class="card-body">
                        <p class="card-text fs-2">{{$transactions}}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-header">User</div>
                    <div class="card-body">
                        <p class="card-text fs-2">{{$users}}</p>
                    </div>
                </div>
            </div>
</div>
@endsection