@extends('layouts.app')
@section('title', 'Input Nilai')
@section('content')
<h4 class="fw-bold mb-3"><i class="bi bi-pencil-square text-warning"></i> Input Nilai Mahasiswa</h4>

@if(!$bukaNilai)
    <div class="alert alert-warning card-modern"><i class="bi bi-lock-fill"></i> Jadwal input nilai sedang DITUTUP oleh Admin Akademik.</div>
@endif

<div class="card card-modern p-0">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr><th>Mahasiswa</th><th>Mata Kuliah</th><th>Nilai</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($krs as $k)
            <tr>
                <td>{{ $k->mahasiswa->user->name ?? '-' }}</td>
                <td>{{ $k->mataKuliah->nama_mk }}</td>
                <td><span class="badge bg-info text-dark">{{ $k->nilai->grade ?? '-' }}</span></td>
                <td>
                    @if($bukaNilai)
                        <form method="POST" action="{{ route('dosen.nilai.update', $k->id) }}" class="d-flex gap-1">
                            @csrf
                            <input type="number" name="nilai_tugas" value="{{ $k->nilai->nilai_tugas ?? 0 }}" class="form-control form-control-sm" style="width:75px" placeholder="Tugas">
                            <input type="number" name="nilai_uts" value="{{ $k->nilai->nilai_uts ?? 0 }}" class="form-control form-control-sm" style="width:75px" placeholder="UTS">
                            <input type="number" name="nilai_uas" value="{{ $k->nilai->nilai_uas ?? 0 }}" class="form-control form-control-sm" style="width:75px" placeholder="UAS">
                            <button class="btn btn-sm btn-primary">Simpan</button>
                        </form>
                    @else
                        <span class="text-muted small">Dikunci</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection