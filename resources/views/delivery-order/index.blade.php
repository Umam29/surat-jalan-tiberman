@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Surat Jalan</h2>
        @can('create delivery order')
            <a href="{{ route('delivery-order.create') }}" class="btn btn-primary">+ Buat Baru</a>
        @endcan
    </div>

    @if (session('success'))
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="alert alert-success col-md-12">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="alert alert-danger col-md-12">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>No. Surat Jalan</th>
                <th>Pengirim</th>
                <th>Penerima</th>
                <th>Alamat</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($delivery_orders as $do)
                <tr>
                    <td>{{ $do->number }}</td>
                    <td>{{ $do->creator->name ?? '' }}</td>
                    <td>{{ $do->receiver }}</td>
                    <td>{{ $do->address }}</td>
                    <td><span class="badge bg-info">{{ $do->status }}</span></td>
                    <td>
                        <a href="{{ route('delivery-order.show', $do->id) }}" class="btn btn-sm btn-secondary">Detail</a>
                        @can('edit delivery order')
                            <a href="{{ route('delivery-order.edit', $do->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        @endcan
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
