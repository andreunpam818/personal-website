@if (config('profil.foto'))
    <img src="{{ asset(config('profil.foto')) }}" alt="Foto {{ config('profil.nama') }}" class="avatar">
@else
    <div class="avatar avatar-initial" aria-hidden="true">{{ config('profil.inisial') }}</div>
@endif
