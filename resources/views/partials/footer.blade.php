@php($k = config('profil.kontak'))
<footer class="site-footer py-4 mt-5">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
        <span>&copy; {{ date('Y') }} {{ config('profil.nama') }}</span>
        <div class="d-flex gap-3 fs-5">
            @if ($k['github'])<a href="{{ $k['github'] }}" target="_blank" rel="noopener" aria-label="GitHub"><i class="bi bi-github"></i></a>@endif
            @if ($k['linkedin'])<a href="{{ $k['linkedin'] }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>@endif
            @if ($k['whatsapp'])<a href="https://wa.me/{{ $k['whatsapp'] }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>@endif
            @if ($k['email'])<a href="mailto:{{ $k['email'] }}" aria-label="Email"><i class="bi bi-envelope"></i></a>@endif
        </div>
    </div>
</footer>
