@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">Edit Surat Jalan #{{ $deliveryOrder->number }}</div>
        <div class="card-body">
            <form action="{{ route('delivery-order.update', $deliveryOrder->id) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label for="receiver" class="form-label">Penerima <span class="text-danger">*</span></label>
                    <input type="text" name="receiver" class="form-control" value="{{ $deliveryOrder->receiver }}"
                        required>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Alamat <span class="text-danger">*</span></label>
                    <textarea name="address" class="form-control" required>{{ $deliveryOrder->address }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control">{{ $deliveryOrder->description }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('delivery-order.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
