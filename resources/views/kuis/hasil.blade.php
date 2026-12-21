@extends('layouts.app')
@section('title', 'Hasil Kuis')
@section('content')
<h4 class="fw-bold mb-3">Hasil Kuis: {{ $kuis->judul }}</h4>
<div class="alert alert-success">Skor Anda: <b>{{ $hasil->skor }}</b></div>
@foreach($kuis->soal as $idx => $s)
    @php $pilihan = $jawaban[$s->id] ?? '-'; @endphp
    <div class="card card-modern p-3 mb-2">
        <strong>{{ $idx + 1 }}. {{ $s->pertanyaan }}</strong><br>
        Jawaban Anda: <b>{{ $pilihan }}</b> | Jawaban Benar: <b class="text-success">{{ $s->jawaban_benar }}</b>
    </div>
@endforeach
<a href="{{ route('elearning.index') }}" class="btn btn-secondary mt-3">Kembali ke E-Learning</a>
@endsection