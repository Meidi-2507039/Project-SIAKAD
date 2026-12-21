@extends('layouts.app')
@section('title', 'Audit Trail')
@section('content')
<h4 class="fw-bold mb-3"><i class="bi bi-shield-check text-dark"></i> Audit Trail (Log Aktivitas)</h4>

@if(auth()->user()->role === 'super_admin')
    <div class="card card-modern p-0">
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Waktu</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Aksi</th>
                        <th>Modul</th>
                        <th>Deskripsi</th>
                        <th class="pe-3">IP</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($logs as $l)
                    <tr>
                        <td class="ps-3 small text-muted">{{ $l->created_at }}</td>
                        <td>{{ $l->user->name ?? '-' }}</td>
                        <td><span class="badge bg-secondary">{{ $l->role }}</span></td>
                        <td><span class="badge bg-info text-dark">{{ $l->action }}</span></td>
                        <td>{{ $l->module }}</td>
                        <td class="small">{{ $l->description }}</td>
                        <td class="small pe-3">{{ $l->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada log.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $logs->links() }}</div>
@else
    <div class="alert alert-danger">Akses ditolak: Audit Trail hanya untuk Super Admin (UPA TIK).</div>
@endif
@endsection