@extends('layouts.app')
@section('title', 'Kelola Pengguna')
@section('content')
<h4 class="fw-bold mb-3"><i class="bi bi-people-fill text-danger"></i> Kelola Pengguna (Super Admin)</h4>

<div class="card card-modern p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Username</th>
                    <th>Nama</th>
                    <th>Role</th>
                    <th>Unit</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($users as $u)
                <tr>
                    <td class="ps-3 fw-bold">{{ $u->username }}</td>
                    <td>{{ $u->name }}</td>
                    <td><span class="badge bg-primary">{{ $u->role }}</span></td>
                    <td>{{ $u->unit ?? '-' }}</td>
                    <td>
                        <span class="badge {{ $u->is_active ? 'bg-success' : 'bg-danger' }}">
                            {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="text-end pe-3">
                        @if($u->role !== 'super_admin')
                            <form method="POST" action="{{ route('superadmin.users.toggle', $u->id) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-warning" onclick="return confirm('Ubah status akun ini?')">Toggle</button>
                            </form>
                        @else
                            <span class="text-muted small">Protected</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection