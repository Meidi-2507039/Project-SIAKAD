@extends('layouts.app')
@section('title', 'KHS & Nilai')
@section('content')
<h4 class="fw-bold mb-3"><i class="bi bi-award text-success"></i> Kartu Hasil Studi (KHS)</h4>

@php
    $totalBobot = 0; $totalSKS = 0;
    $bobot = ['A' => 4, 'B+' => 3.5, 'B' => 3, 'C' => 2, 'D' => 1];
    foreach($nilais as $n) {
        $sks = $n->krs->mataKuliah->sks ?? 0;
        $g = $bobot[$n->grade] ?? 0;
        $totalBobot += ($sks * $g);
        $totalSKS += $sks;
    }
    $ipk = $totalSKS > 0 ? round($totalBobot / $totalSKS, 2) : 0;
@endphp

<div class="row mb-3">
    <div class="col-md-4">
        <div class="card card-modern p-3 bg-primary text-white">
            <h6>IPK (Indeks Prestasi Kumulatif)</h6>
            <h3 class="fw-bold mb-0">{{ $ipk }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-modern p-3">
            <h6>Total SKS</h6>
            <h3 class="fw-bold mb-0">{{ $totalSKS }}</h3>
        </div>
    </div>
</div>

<div class="card card-modern p-0">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr><th>Mata Kuliah</th><th>SKS</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Akhir</th><th>Grade</th></tr>
        </thead>
        <tbody>
        @forelse($nilais as $n)
            <tr>
                <td class="fw-bold">{{ $n->krs->mataKuliah->nama_mk ?? '-' }}</td>
                <td>{{ $n->krs->mataKuliah->sks ?? '-' }}</td>
                <td>{{ $n->nilai_tugas }}</td>
                <td>{{ $n->nilai_uts }}</td>
                <td>{{ $n->nilai_uas }}</td>
                <td>{{ $n->nilai_akhir }}</td>
                <td><span class="badge bg-success rounded-pill">{{ $n->grade }}</span></td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada nilai dipublikasikan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection