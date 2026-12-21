@extends('layouts.app')

@section('title', 'Kerjakan Kuis — ' . $kuis->judul)

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-0">{{ $kuis->judul }}</h4>
            <p class="text-muted mb-0">
                {{ $kuis->deskripsi ?? 'Kerjakan kuis berikut dengan teliti.' }}
                | Durasi: <b>{{ $kuis->durasi_menit }} menit</b>
            </p>
        </div>
        <a href="{{ route('elearning.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    @if($kuis->soal->isEmpty())
        <div class="alert alert-warning card-modern">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            Kuis ini belum memiliki soal. Silakan hubungi dosen pengampu.
        </div>
    @else
        <form method="POST" action="{{ route('kuis.submit', $kuis->id) }}">
            @csrf
            @foreach($kuis->soal as $index => $soal)
                <div class="card card-modern p-4 mb-3">
                    <h6 class="fw-bold mb-3">{{ $index + 1 }}. {{ $soal->pertanyaan }}</h6>

                    @foreach(['A' => $soal->pilihan_a, 'B' => $soal->pilihan_b, 'C' => $soal->pilihan_c, 'D' => $soal->pilihan_d] as $key => $pilihan)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio"
                                   name="jawaban[{{ $soal->id }}]" value="{{ $key }}"
                                   id="soal{{ $soal->id }}_{{ $key }}" required>
                            <label class="form-check-label" for="soal{{ $soal->id }}_{{ $key }}">
                                <b>{{ $key }}.</b> {{ $pilihan }}
                            </label>
                        </div>
                    @endforeach
                </div>
            @endforeach

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4 fw-bold">
                    <i class="bi bi-check2-circle"></i> Kumpulkan Jawaban
                </button>
                <a href="{{ route('elearning.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    @endif
</div>
@endsection