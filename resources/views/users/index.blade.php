@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
<div class="container-fluid px-4">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">
                    <i class="bi bi-people-fill"></i>
                    Kelola User
                </h1>
                <p class="page-subtitle">Manajemen Pengguna Sistem</p>
            </div>
            <a href="{{ route('users.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah User
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="15%">Username</th>
                            <th width="20%">Nama Lengkap</th>
                            <th width="20%">Email</th>
                            <th width="12%" class="text-center">Role</th>
                            <th width="15%">Terdaftar</th>
                            <th width="13%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td class="text-center">{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                            <td><strong>{{ $user->username }}</strong></td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email ?? '-' }}</td>
                            <td class="text-center">
                                @if($user->role === 'admin')
                                    <span class="badge-role admin">Administrator</span>
                                @else
                                    <span class="badge-role user">User</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-center">
                                <div class="btn-group-action">
                                    <a href="{{ route('users.edit', $user) }}" 
                                       class="btn-action btn-edit" 
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    
                                    @if($user->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $user) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn-action btn-delete" 
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    @else
                                    <button class="btn-action btn-disabled" 
                                            disabled 
                                            title="Tidak dapat menghapus akun sendiri">
                                        <i class="bi bi-lock"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                    <p class="mt-2">Tidak ada data user</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
            <div class="mt-3 d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    Menampilkan {{ $users->firstItem() }} - {{ $users->lastItem() }} dari {{ $users->total() }} user
                </div>
                <div>
                    {{ $users->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Card */
    .card {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .card-body {
        padding: 1.5rem;
    }

    /* Table */
    .table {
        margin-bottom: 0;
        font-size: 0.95rem;
    }

    .table thead th {
        background-color: #f8f9fa;
        color: #495057;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        padding: 0.875rem;
        border-color: #dee2e6;
        vertical-align: middle;
    }

    .table tbody td {
        padding: 0.875rem;
        vertical-align: middle;
        color: #212529;
        border-color: #dee2e6;
    }

    .table tbody tr:hover {
        background-color: #f8f9fa;
    }

    /* Badge Role - Minimalis */
    .badge-role {
        display: inline-block;
        padding: 0.375rem 0.75rem;
        border-radius: 4px;
        font-weight: 500;
        font-size: 0.813rem;
        border: 1px solid;
    }

    .badge-role.admin {
        background-color: #fff5f5;
        color: #dc3545;
        border-color: #dc3545;
    }

    .badge-role.user {
        background-color: #f0f4ff;
        color: #0d6efd;
        border-color: #0d6efd;
    }

    /* Action Buttons */
    .btn-group-action {
        display: inline-flex;
        gap: 0.5rem;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border: 1px solid;
        border-radius: 5px;
        background: white;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 0.95rem;
    }

    .btn-edit {
        color: #856404;
        border-color: #ffc107;
    }

    .btn-edit:hover {
        background-color: #ffc107;
        color: #000;
    }

    .btn-delete {
        color: #721c24;
        border-color: #dc3545;
    }

    .btn-delete:hover {
        background-color: #dc3545;
        color: white;
    }

    .btn-disabled {
        color: #6c757d;
        border-color: #dee2e6;
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Primary Button */
    .btn-primary {
        background-color: #8B1538;
        border-color: #8B1538;
        padding: 0.5rem 1.25rem;
        font-weight: 500;
    }

    .btn-primary:hover {
        background-color: #6d0f2a;
        border-color: #6d0f2a;
    }

    /* Alert */
    .alert {
        border-radius: 6px;
        border-left-width: 4px;
        margin-bottom: 1.5rem;
    }

    .alert i {
        margin-right: 0.5rem;
    }

    /* Pagination */
    .pagination {
        margin: 0;
    }

    .page-link {
        color: #495057;
        border-color: #dee2e6;
    }

    .page-link:hover {
        background-color: #e9ecef;
        border-color: #dee2e6;
        color: #495057;
    }

    .page-item.active .page-link {
        background-color: #8B1538;
        border-color: #8B1538;
        color: white;
    }
</style>
@endpush