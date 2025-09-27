@extends('layouts.app')

@section('content')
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

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Department</h2>
        <a href="{{ route('departement.create') }}" class="btn btn-primary">+ Buat Baru</a>
    </div>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($departments as $department)
                <tr>
                    <td>{{ $department->name }}</td>
                    <td>
                        <a href="{{ route('departement.edit', $department->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar User</h2>
        <a href="{{ route('user.create') }}" class="btn btn-primary">+ Buat Baru</a>
    </div>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Departemen</th>
                <th>Roles</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->departement->name }}</td>
                    <td>{{ $user->getRoleNames()->implode(', ') }}</td>
                    <td>
                        <a href="{{ route('user.edit', $user->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
