@extends('layouts.app')
@section('title', 'Verifikasi UKT')
@section('content')
<h4 class="fw-bold mb-3"><i class="bi bi-cash-coin text-primary"></i> Verifikasi UKT Mahasiswa</h4>
<div class="card card-modern p-0">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr><th>Mahasiswa</th><th>Semester</th><th>Nominal</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($ukts as $u)
            <tr>
                <td class="fw-bold">{{ $u->mahasiswa->user->name ?? '-' }} <small class="text-muted">({{ $u->mahasiswa->nim ?? '-' }})</small></td>
                <td>{{ $u->semester }}</td>
                <td>Rp {{ number_format($u->nominal) }}</td>
                <td><span class="badge rounded-pill {{ $u->status === 'lunas' ? 'bg-success' : 'bg-danger' }}">{{ $u->status }}</span></td>
                <td>
                    @if($u->status !== 'lunas')
                        <form method="POST" action="{{ route('admin.ukt.verifikasi', $u->id) }}">
                            @csrf
                            <button class="btn btn-sm btn-success"><i class="bi bi-check2"></i> Verifikasi Lunas</button>
                        </form>
                    @else
                        <span class="text-muted small">Terverifikasi</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data UKT.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection