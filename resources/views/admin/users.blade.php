@extends('layouts.app')
@section('title', 'Kelola User')
@section('content')
<h4 class="fw-bold mb-3"><i class="bi bi-people text-danger"></i> Kelola User (Super Admin)</h4>
<div class="card card-modern p-0">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr><th>Username</th><th>Nama</th><th>Role</th><th>Unit</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        @foreach($users as $u)
            <tr>
                <td class="fw-bold">{{ $u->username }}</td>
                <td>{{ $u->name }}</td>
                <td><span class="badge bg-primary">{{ $u->role }}</span></td>
                <td>{{ $u->unit ?? '-' }}</td>
                <td><span class="badge {{ $u->is_active ? 'bg-success' : 'bg-danger' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td>
                    @if($u->role !== 'super_admin')
                        <form method="POST" action="{{ route('superadmin.users.toggle', $u->id) }}">
                            @csrf
                            <button class="btn btn-sm btn-warning">Toggle</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection