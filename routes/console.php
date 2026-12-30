<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('pesan:list', function () {
    $rows = \App\Models\ContactMessage::latest()->limit(50)->get()
        ->map(fn ($p) => [$p->created_at->format('d-m-Y H:i'), $p->nama, $p->email, $p->subjek, $p->pesan]);

    $this->table(['Waktu (UTC)', 'Nama', 'Email', 'Subjek', 'Pesan'], $rows);
})->purpose('Tampilkan 50 pesan terbaru dari form kontak');
