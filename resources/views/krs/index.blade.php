@extends('layouts.app')
@section('title', 'KRS')
@section('content')
<h4 class="fw-bold mb-3"><i class="bi bi-journal-check text-primary"></i> Kartu Rencana Studi (KRS)</h4>

@if(!$ukt || $ukt->status !== 'lunas')
    <div class="alert alert-danger card-modern"><i class="bi bi-exclamation-triangle-fill"></i> UKT Anda belum lunas. Hubungi Admin Keuangan untuk verifikasi.</div>
@else
    <div class="alert alert-success card-modern"><i class="bi bi-check-circle-fill"></i> UKT Lunas — Anda dapat mengisi KRS.</div>
@endif

<div class="card card-modern p-3 mb-4">
    <form method="POST" action="{{ route('krs.store') }}" class="row g-2 align-items-center">
        @csrf
        <div class="col-md-8">
            <select name="mata_kuliah_id" class="form-select" required>
                <option value="">-- Pilih Mata Kuliah --</option>
                @foreach($mk as $m)
                    <option value="{{ $m->id }}">{{ $m->kode_mk }} - {{ $m->nama_mk }} ({{ $m->sks }} SKS)</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100"><i class="bi bi-plus-lg"></i> Tambah</button>
        </div>
    </form>
</div>

<div class="card card-modern p-0">
    <table class="table table-hover mb-0 align-middle">
        <thead class="table-light">
            <tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Status</th></tr>
        </thead>
        <tbody>
        @forelse($krs as $k)
            <tr>
                <td>{{ $k->mataKuliah->kode_mk }}</td>
                <td class="fw-bold">{{ $k->mataKuliah->nama_mk }}</td>
                <td>{{ $k->mataKuliah->sks }}</td>
                <td><span class="badge bg-secondary rounded-pill">{{ $k->status }}</span></td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada KRS.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection