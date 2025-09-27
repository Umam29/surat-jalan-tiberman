@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">Buat Surat Jalan Baru</div>
        <div class="card-body">
            <form action="{{ route('delivery-order.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="receiver" class="form-label">Penerima <span class="text-danger">*</span></label>
                    <input type="text" name="receiver" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Alamat <span class="text-danger">*</span></label>
                    <textarea name="address" class="form-control" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('delivery-order.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
