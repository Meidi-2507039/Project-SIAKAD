@extends('layouts.app')
@section('title', 'Data PMB')
@section('content')
<h4 class="fw-bold mb-3"><i class="bi bi-person-plus-fill text-primary"></i> Data Pendaftar PMB</h4>

<div class="card card-modern p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">No Pendaftaran</th>
                    <th>Nama Lengkap</th>
                    <th>NIK</th>
                    <th>Email</th>
                    <th>Prodi Pilihan</th>
                    <th>Status Seleksi</th>
                    <th>NIM</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($pendaftar as $p)
                <tr>
                    <td class="ps-3 fw-bold">{{ $p->no_pendaftaran }}</td>
                    <td>{{ $p->nama_lengkap }}</td>
                    <td>{{ $p->nik }}</td>
                    <td>{{ $p->email }}</td>
                    <td>{{ $p->prodi_pilihan }}</td>
                    <td>
                        <span class="badge {{ $p->status_seleksi === 'lulus' ? 'bg-success' : ($p->status_seleksi === 'tidak_lulus' ? 'bg-danger' : 'bg-secondary') }}">
                            {{ $p->status_seleksi }}
                        </span>
                    </td>
                    <td>{{ $p->nim_generated ?? '-' }}</td>
                    <td class="text-end pe-3">
                        @if($p->status_seleksi === 'pending')
                            <form method="POST" action="{{ route('admin.pmb.terima', $p->id) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success">Terima</button>
                            </form>
                            <form method="POST" action="{{ route('admin.pmb.tolak', $p->id) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-danger">Tolak</button>
                            </form>
                        @else
                            <span class="text-muted small">Selesai</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada pendaftar PMB.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $pendaftar->links() }}</div>
@endsection