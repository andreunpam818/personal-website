@extends('layouts.app')
@section('title', 'Home')

@php
    $kerja = config('profil.pengalaman')[0] ?? null;
    $sejak = $kerja ? trim(explode('-', $kerja['periode'])[0]) : '';
    $warna = ['tile-biru', 'tile-kuning', 'tile-ungu', 'tile-merah'];
@endphp

@section('content')
<div class="container py-3">
    <div class="row g-3">
        <div class="col-lg-8">
            <section class="tile h-100 d-flex flex-column justify-content-center">
                <p class="text-uppercase fw-bold small kicker mb-2">{{ config('profil.jabatan') }}</p>
                <h1 class="display-5 fw-bold mb-3">Halo, saya {{ config('profil.nama') }}</h1>
                <p class="fs-5 mb-4">{{ config('profil.tagline') }}</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('portfolio') }}" class="btn btn-accent"><i class="bi bi-briefcase me-2"></i>Lihat Portofolio</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-dark"><i class="bi bi-envelope me-2"></i>Hubungi Saya</a>
                    <a href="{{ route('cv', ['cetak' => 1]) }}" class="btn btn-outline-dark"><i class="bi bi-download me-2"></i>Unduh CV</a>
                </div>
            </section>
        </div>
        <div class="col-lg-4">
            <div class="tile-foto h-100">
                @if (config('profil.foto'))
                    <img src="{{ asset(config('profil.foto')) }}" alt="Foto {{ config('profil.nama') }}">
                @else
                    <span class="display-1 fw-bold">{{ config('profil.inisial') }}</span>
                @endif
            </div>
        </div>

        @foreach (config('profil.layanan') as $i => $l)
            <div class="col-md-6 col-lg-4">
                <section class="tile h-100 {{ $warna[$i % count($warna)] }}">
                    <i class="bi {{ $l['icon'] }} fs-2"></i>
                    <h2 class="h4 fw-bold mt-3">{{ $l['judul'] }}</h2>
                    <p class="mb-0">{{ $l['isi'] }}</p>
                </section>
            </div>
            @if ($i === 1 && $sejak)
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('cv') }}" class="tile tile-hijau h-100 d-block text-reset text-decoration-none">
                        <i class="bi bi-calendar-check fs-2"></i>
                        <div class="display-5 fw-bold mt-2">{{ $sejak }}</div>
                        <p class="mb-0">Di {{ $kerja['tempat'] }} sampai sekarang</p>
                    </a>
                </div>
            @endif
        @endforeach
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('contact') }}" class="tile tile-gelap h-100 d-block text-decoration-none">
                <i class="bi bi-chat-dots fs-2"></i>
                <div class="h4 fw-bold mt-3">Mari terhubung <i class="bi bi-arrow-right"></i></div>
                <p class="mb-0">Kirim pesan untuk proyek atau pertanyaan.</p>
            </a>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mt-5 mb-3">
        <h2 class="fw-bold mb-0">Proyek Pilihan</h2>
        <a href="{{ route('portfolio') }}" class="fw-semibold">Semua proyek <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-3">
        @foreach (array_slice(config('profil.portofolio'), 0, 3) as $p)
            @include('partials.project-card')
        @endforeach
    </div>
</div>
@endsection
