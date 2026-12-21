@extends('layouts.app')
@section('title', 'Kelola Mata Kuliah')
@section('content')
<h4 class="fw-bold mb-3"><i class="bi bi-book-fill text-primary"></i> Kelola Mata Kuliah</h4>

@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
@if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

<div class="card card-modern p-4 mb-4">
    <h5 class="fw-bold mb-3">Tambah Mata Kuliah</h5>
    <form method="POST" action="{{ route('akademik.mata_kuliah.store') }}" class="row g-2">
        @csrf
        <div class="col-md-2"><input type="text" name="kode_mk" class="form-control" placeholder="Kode MK" required></div>
        <div class="col-md-4"><input type="text" name="nama_mk" class="form-control" placeholder="Nama Mata Kuliah" required></div>
        <div class="col-md-1"><input type="number" name="sks" class="form-control" placeholder="SKS" min="1" max="6" required></div>
        <div class="col-md-1"><input type="number" name="semester" class="form-control" placeholder="Sem" min="1" max="8" required></div>
        <div class="col-md-2"><input type="text" name="prodi" class="form-control" value="Sistem Informasi Kota Cerdas" required></div>
        <div class="col-md-2">
            <select name="dosen_id" class="form-select">
                <option value="">-- Dosen --</option>
                @foreach($dosen as $d)
                    <option value="{{ $d->id }}">{{ $d->user->name ?? '-' }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><input type="text" name="jenis_kelas" class="form-control" placeholder="Jenis Kelas (opsional)"></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Tambah</button></div>
    </form>
</div>

<div class="card card-modern p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th class="ps-3">Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Sem</th><th>Prodi</th><th>Jenis</th><th>Dosen</th><th class="text-end pe-3">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($mk as $m)
                <tr>
                    <td class="ps-3">{{ $m->kode_mk }}</td>
                    <td class="fw-bold">{{ $m->nama_mk }}</td>
                    <td>{{ $m->sks }}</td>
                    <td>{{ $m->semester }}</td>
                    <td>{{ $m->prodi }}</td>
                    <td>{{ $m->jenis_kelas ?? '-' }}</td>
                    <td>{{ $m->dosen->user->name ?? '-' }}</td>
                    <td class="text-end pe-3">
                        <form method="POST" action="{{ route('akademik.mata_kuliah.destroy', $m->id) }}" class="d-inline" onsubmit="return confirm('Hapus MK ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-3">Belum ada mata kuliah.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection