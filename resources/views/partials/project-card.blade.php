<div class="col-md-6 col-lg-4">
    <article class="card h-100 card-hover">
        <div class="card-body d-flex flex-column p-4">
            <div class="icon-box mb-3"><i class="bi {{ $p['icon'] }}"></i></div>
            <h3 class="h5 fw-bold">{{ $p['judul'] }}</h3>
            <p class="text-secondary flex-grow-1">{{ $p['isi'] }}</p>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($p['teknologi'] as $t)
                    <span class="badge rounded-pill badge-soft">{{ $t }}</span>
                @endforeach
            </div>
            @if ($p['url'])
                <a class="mt-3 fw-semibold" href="{{ $p['url'] }}" target="_blank" rel="noopener">Lihat proyek <i class="bi bi-arrow-up-right"></i></a>
            @endif
        </div>
    </article>
</div>
