@extends('layouts.app')
@section('title', 'Contact')

@section('content')
@include('partials.header', ['icon' => 'bi-envelope', 'judul' => 'Contact', 'sub' => 'Punya proyek atau pertanyaan? Kirim pesan.'])
@php
    $k = config('profil.kontak');
    $info = array_filter([
        $k['email'] ? ['bi-envelope', 'Email', $k['email'], 'mailto:'.$k['email']] : null,
        $k['whatsapp'] ? ['bi-whatsapp', 'WhatsApp', '+'.$k['whatsapp'], 'https://wa.me/'.$k['whatsapp']] : null,
        $k['lokasi'] ? ['bi-geo-alt', 'Lokasi', $k['lokasi'], null] : null,
    ]);
@endphp
<div class="container">
    <div class="row g-4 justify-content-center">
        @if ($info)
            <div class="col-lg-4">
                @foreach ($info as [$icon, $label, $nilai, $url])
                    <div class="card p-3 mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box"><i class="bi {{ $icon }}"></i></div>
                            <div class="text-break">
                                <div class="small text-secondary">{{ $label }}</div>
                                @if ($url)<a href="{{ $url }}">{{ $nilai }}</a>@else{{ $nilai }}@endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        <div class="col-lg-8">
            @if ($k['whatsapp'])
                <a href="https://wa.me/{{ $k['whatsapp'] }}?text={{ rawurlencode('Halo, saya melihat website Anda dan ingin bertanya.') }}"
                   target="_blank" rel="noopener" class="btn btn-wa btn-lg w-100 mb-3">
                    <i class="bi bi-whatsapp me-2"></i>Chat via WhatsApp
                </a>
                <p class="text-center text-secondary small">atau kirim pesan lewat form di bawah</p>
            @endif
            @if (session('sukses'))
                <div class="alert alert-success" role="alert"><i class="bi bi-check-circle me-2"></i>{{ session('sukses') }}</div>
            @endif
            <form method="POST" action="{{ route('contact.store') }}" class="card p-4" novalidate>
                @csrf
                <div class="d-none" aria-hidden="true">
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>
                @error('website')<div class="alert alert-danger">{{ $message }}</div>@enderror
                <div class="row g-3">
                    @foreach (['nama' => ['Nama', 'text', 'col-md-6'], 'email' => ['Email', 'email', 'col-md-6'], 'subjek' => ['Subjek', 'text', 'col-12']] as $field => [$label, $type, $col])
                        <div class="{{ $col }}">
                            <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                            <input type="{{ $type }}" id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}"
                                   @class(['form-control', 'is-invalid' => $errors->has($field)])>
                            @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                    <div class="col-12">
                        <label for="pesan" class="form-label">Pesan</label>
                        <textarea id="pesan" name="pesan" rows="5" @class(['form-control', 'is-invalid' => $errors->has('pesan')])>{{ old('pesan') }}</textarea>
                        @error('pesan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-accent"><i class="bi bi-send me-2"></i>Kirim Pesan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
