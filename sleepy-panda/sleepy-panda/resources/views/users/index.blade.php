@extends('layouts.admin')

@section('title', 'User Data')

@section('content')
<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-lg-6">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon blue">
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <div class="stat-value">{{ number_format($totalUsers) }}</div>
            <div class="stat-label">Total Users</div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon purple">
                    <i class="bi bi-person-check"></i>
                </div>
            </div>
            <div class="stat-value">{{ number_format($activeUsers) }}</div>
            <div class="stat-label">Active Users</div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon green">
                    <i class="bi bi-person-plus"></i>
                </div>
            </div>
            <div class="stat-value">{{ number_format($newUsers) }}</div>
            <div class="stat-label">New Users (7 days)</div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon orange">
                    <i class="bi bi-star"></i>
                </div>
            </div>
            <div class="stat-value">{{ number_format($premiumUsers) }}</div>
            <div class="stat-label">Premium Users</div>
        </div>
    </div>
</div>

<!-- User Table -->
<div class="table-card">
    <div class="card-header">
        <h5 class="card-title mb-0">User Data</h5>
        <a href="{{ route('users.create') }}" class="btn btn-add">
            <i class="bi bi-plus-lg"></i> Add User
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Join Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $user)
                <tr>
                    <td>{{ $users->firstItem() + $index }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="user-avatar me-3" style="width: 40px; height: 40px; font-size: 14px;">
                                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $user->name ?? 'No Name' }}</div>
                                <small class="text-secondary">ID: {{ $user->id }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div><i class="bi bi-envelope me-2"></i>{{ $user->email }}</div>
                    </td>
                    <td>
                        <span class="badge-status badge-active">Active</span>
                    </td>
                    <td>
                        {{ $user->created_at ? $user->created_at->format('Y-m-d') : '-' }}
                    </td>
                    <td>
                        <a href="{{ route('users.show', $user) }}" class="btn-action btn-view" title="View">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('users.edit', $user) }}" class="btn-action btn-edit" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <div class="text-secondary">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Belum ada data user
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
