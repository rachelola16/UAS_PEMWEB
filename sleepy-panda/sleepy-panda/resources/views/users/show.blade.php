@extends('layouts.admin')

@section('title', 'Detail User')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="chart-card">
            <div class="card-header">
                <h5 class="card-title mb-0">Detail User</h5>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    <div class="user-avatar mx-auto mb-3" style="width: 120px; height: 120px; font-size: 48px;">
                        {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                    </div>
                    <h4>{{ $user->name ?? 'No Name' }}</h4>
                    <span class="badge-status badge-active">Active</span>
                </div>
                <div class="col-md-8">
                    <table class="table">
                        <tr>
                            <th width="30%">ID</th>
                            <td>{{ $user->id }}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>{{ $user->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Daftar</th>
                            <td>{{ $user->created_at ? $user->created_at->format('d F Y H:i') : '-' }}</td>
                        </tr>
                    </table>

                    <div class="d-flex gap-3 mt-4">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-add">
                            <i class="bi bi-pencil"></i> Edit User
                        </a>
                        <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Hapus User
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
