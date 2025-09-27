@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">Update Departemen</div>
        <div class="card-body">
            <form action="{{ route('departement.update', $department->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="mb-3">
                    <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ $department->name }}" required>
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
