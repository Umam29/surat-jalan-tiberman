@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">Buat Departemen</div>
        <div class="card-body">
            <form action="{{ route('departement.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
