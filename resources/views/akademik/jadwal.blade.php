@extends('layouts.app')
@section('title', 'Kelola Jadwal')
@section('content')
<h4 class="fw-bold mb-3"><i class="bi bi-calendar-week-fill text-primary"></i> Kelola Jadwal Kuliah</h4>

@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
@if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

<div class="card card-modern p-4 mb-4">
    <h5 class="fw-bold mb-3">Tambah Jadwal</h5>
    <form method="POST" action="{{ route('akademik.jadwal.store') }}" class="row g-2">
        @csrf
        <div class="col-md-3">
            <select name="mata_kuliah_id" class="form-select" required>
                <option value="">-- Pilih MK --</option>
                @foreach($mk as $m)
                    <option value="{{ $m->id }}">{{ $m->kode_mk }} - {{ $m->nama_mk }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="hari" class="form-select" required>
                <option value="">-- Hari --</option>
                <option>Senin</option><option>Selasa</option><option>Rabu</option>
                <option>Kamis</option><option>Jumat</option><option>Sabtu</option>
            </select>
        </div>
        <div class="col-md-2"><input type="time" name="jam_mulai" class="form-control" required></div>
        <div class="col-md-2"><input type="time" name="jam_selesai" class="form-control" required></div>
        <div class="col-md-2"><input type="text" name="ruang" class="form-control" placeholder="Ruang" required></div>
        <div class="col-md-3"><input type="text" name="tahun_akademik" class="form-control" value="2026/2027 Ganjil" required></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Tambah</button></div>
    </form>
</div>

<div class="card card-modern p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th class="ps-3">Hari</th><th>Jam</th><th>MK</th><th>Ruang</th><th>Tahun Akademik</th><th class="text-end pe-3">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($jadwal as $j)
                <tr>
                    <td class="ps-3">{{ $j->hari }}</td>
                    <td>{{ substr($j->jam_mulai,0,5) }} - {{ substr($j->jam_selesai,0,5) }}</td>
                    <td class="fw-bold">{{ $j->mataKuliah->nama_mk ?? '-' }}</td>
                    <td>{{ $j->ruang }}</td>
                    <td>{{ $j->tahun_akademik }}</td>
                    <td class="text-end pe-3">
                        <form method="POST" action="{{ route('akademik.jadwal.destroy', $j->id) }}" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Belum ada jadwal.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection