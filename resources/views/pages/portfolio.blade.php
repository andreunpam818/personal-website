@extends('layouts.app')
@section('title', 'Portofolio')

@section('content')
@include('partials.header', ['icon' => 'bi-briefcase', 'judul' => 'Portofolio', 'sub' => 'Aplikasi yang pernah saya kerjakan'])
<div class="container">
    <div class="row g-4">
        @foreach (config('profil.portofolio') as $p)
            @include('partials.project-card')
        @endforeach
    </div>
</div>
@endsection
