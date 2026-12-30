@extends('layouts.app')
@section('title', 'Curriculum Vitae')

@section('content')
@include('partials.header', ['icon' => 'bi-file-earmark-person', 'judul' => 'Curriculum Vitae', 'sub' => 'Riwayat, keahlian, dan proyek'])
@php($k = config('profil.kontak'))
<div class="container cv">
    <div class="text-end mb-3 d-print-none">
        <button type="button" class="btn btn-accent" onclick="window.print()"><i class="bi bi-printer me-2"></i>Cetak / Simpan PDF</button>
    </div>
    <div class="card p-4 p-md-5">
        <h2 class="fw-bold mb-1">{{ config('profil.nama') }}</h2>
        <p class="fs-5 text-secondary mb-2">{{ config('profil.jabatan') }}</p>
        <div class="d-flex flex-wrap gap-3 small">
            @if ($k['email'])<span><i class="bi bi-envelope me-1"></i>{{ $k['email'] }}</span>@endif
            @if ($k['whatsapp'])<span><i class="bi bi-whatsapp me-1"></i>+{{ $k['whatsapp'] }}</span>@endif
            @if ($k['lokasi'])<span><i class="bi bi-geo-alt me-1"></i>{{ $k['lokasi'] }}</span>@endif
            @if ($k['github'])<a href="{{ $k['github'] }}" target="_blank" rel="noopener"><i class="bi bi-github me-1"></i>github.com/{{ basename($k['github']) }}</a>@endif
            @if ($k['linkedin'])<a href="{{ $k['linkedin'] }}" target="_blank" rel="noopener"><i class="bi bi-linkedin me-1"></i>LinkedIn {{ config('profil.nama') }}</a>@endif
        </div>

        <h3 class="cv-title">Profil</h3>
        <p class="mb-0">{{ config('profil.tentang')[0] ?? '' }}</p>

        @if (config('profil.pengalaman'))
            <h3 class="cv-title">Pengalaman Kerja</h3>
            @foreach (config('profil.pengalaman') as $e)
                <div class="cv-item">
                    <h4 class="h6 fw-bold mb-1">{{ $e['posisi'] }}</h4>
                    <div class="small text-secondary">{{ implode(' · ', array_filter([$e['tempat'], $e['periode']])) }}</div>
                    <ul class="mb-0 mt-1">
                        @foreach ((array) $e['uraian'] as $tugas)
                            <li>{{ $tugas }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endif

        @if (config('profil.pendidikan'))
            <h3 class="cv-title">Pendidikan</h3>
            @foreach (config('profil.pendidikan') as $e)
                <div class="cv-item">
                    <h4 class="h6 fw-bold mb-1">{{ $e['gelar'] }}</h4>
                    <div class="small text-secondary">{{ implode(' · ', array_filter([$e['kampus'], $e['periode']])) }}</div>
                </div>
            @endforeach
        @endif

        <h3 class="cv-title">Keahlian</h3>
        @foreach (config('profil.keahlian') as $grup => $daftar)
            <p class="mb-1"><strong>{{ $grup }}:</strong> {{ implode(' · ', $daftar) }}</p>
        @endforeach

        <h3 class="cv-title">Proyek</h3>
        <ul class="mb-0">
            @foreach (config('profil.portofolio') as $p)
                <li><strong>{{ $p['judul'] }}</strong>: {{ $p['isi'] }}</li>
            @endforeach
        </ul>
    </div>
</div>
@if (request()->boolean('cetak'))
<script>window.addEventListener('load', () => window.print());</script>
@endif
@endsection
