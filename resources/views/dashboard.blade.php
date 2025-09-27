@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Dashboard</h2>
        <p>Selamat datang, {{ \Auth::user()->name }} ({{ \Auth::user()->getRoleNames()->implode(', ') }})</p>

        <div class="row">
            @can('view delivery order')
                <div class="col-md-4 mb-3">
                    <a href="{{ route('delivery-order.index') }}" class="btn btn-info w-100">Lihat Surat Jalan</a>
                </div>
            @endcan

            @can('scan delivery order')
                <div class="col-md-4 mb-3">
                    <a href="{{ route('delivery-order.scan') }}" class="btn btn-success w-100">Scan & Update Lokasi</a>
                </div>
            @endcan

            @can('manage users')
                <div class="col-md-4 mb-3">
                    <a href="{{ route('user.index') }}" class="btn btn-warning w-100">Kelola User & Group</a>
                </div>
            @endcan
        </div>
    </div>
@endsection
