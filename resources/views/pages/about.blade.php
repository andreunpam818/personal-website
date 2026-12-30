@extends('layouts.app')
@section('title', 'About')

@section('content')
@include('partials.header', ['icon' => 'bi-person', 'judul' => 'About', 'sub' => 'Mengenal saya lebih dekat'])
<div class="container">
    <div class="row gy-4 gx-lg-5">
        <div class="col-lg-4 text-center">
            @include('partials.avatar')
            <h2 class="h4 fw-bold mt-3 mb-1">{{ config('profil.nama') }}</h2>
            <p class="text-secondary">{{ config('profil.jabatan') }}</p>
        </div>
        <div class="col-lg-8">
            @foreach (config('profil.tentang') as $paragraf)
                <p class="fs-5">{{ $paragraf }}</p>
            @endforeach
            <h2 class="h4 fw-bold mt-4 mb-3">Keahlian</h2>
            @foreach (config('profil.keahlian') as $grup => $daftar)
                <h3 class="h6 fw-semibold text-secondary mb-2">{{ $grup }}</h3>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach ($daftar as $k)
                        <span @class(['skill', 'skill-infra' => $loop->parent->first, 'skill-web' => ! $loop->parent->first])><i class="bi bi-check2-circle me-1"></i>{{ $k }}</span>
                    @endforeach
                </div>
            @endforeach
            <a href="{{ route('cv') }}" class="btn btn-accent"><i class="bi bi-file-earmark-person me-2"></i>Lihat Curriculum Vitae</a>
        </div>
    </div>
</div>
@endsection
