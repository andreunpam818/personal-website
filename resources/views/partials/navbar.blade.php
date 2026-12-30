@php
    $menu = [
        'home' => ['Home', 'bi-house'],
        'about' => ['About', 'bi-person'],
        'cv' => ['Curriculum Vitae', 'bi-file-earmark-person'],
        'portfolio' => ['Portofolio', 'bi-briefcase'],
        'contact' => ['Contact', 'bi-envelope'],
    ];
@endphp
<nav class="navbar navbar-expand-lg navbar-light site-nav sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <i class="bi bi-code-square me-2"></i>{{ config('profil.nama') }}
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                @foreach ($menu as $route => [$label, $icon])
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs($route)])
                           @if (request()->routeIs($route)) aria-current="page" @endif
                           href="{{ route($route) }}">
                            <i class="bi {{ $icon }} me-1"></i>{{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</nav>
