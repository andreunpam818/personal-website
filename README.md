# Personal Website

Laravel 13 + Bootstrap 5 + Bootstrap Icons. Butuh **PHP 8.3 atau lebih baru**.
Tidak perlu `npm` maupun MySQL (pesan kontak disimpan di SQLite).

## Menjalankan

    cd C:\xampp\htdocs\personal-website
    php artisan serve

Buka http://localhost:8000

Jika folder `vendor` atau `.env` belum ada (misalnya setelah clone):

    composer install
    copy .env.example .env
    php artisan key:generate
    php artisan migrate

## Mengubah isi

- Teks, kontak, CV, portofolio: `config/profil.php`
- Foto: simpan di `public/images/`, lalu isi `foto` di `config/profil.php`
- Warna: `public/css/site.css`

## Membaca pesan dari form kontak

    php artisan pesan:list

## Sebelum online

Set `APP_ENV=production`, `APP_DEBUG=false`, dan arahkan document root ke folder `public`.
