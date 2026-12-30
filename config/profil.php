<?php

/*
|--------------------------------------------------------------------------
| Data pribadi website
|--------------------------------------------------------------------------
| Semua isi website diubah dari file ini.
| Bagian yang dikosongkan ('' atau []) otomatis tidak ditampilkan.
*/

return [
    'nama' => 'Andriyansyah, S.Kom',
    'inisial' => 'A',
    'jabatan' => 'Technical Support IT Infrastructure & Web Developer',
    'tagline' => 'Saya membangun aplikasi web yang membuat pekerjaan sehari-hari lebih rapi, mulai dari pelacakan proyek hingga dokumen digital.',

    // Simpan foto di public/images/, lalu tulis: 'images/foto.jpg'
    'foto' => 'images/foto.jpg',

    'kontak' => [
        'email' => 'sahandriyan818@gmail.com', // contoh: 'nama@domain.com'
        'whatsapp' => '6281310459359', // format internasional tanpa +, contoh: '62812xxxxxxx'
        'lokasi' => 'Tangerang Selatan, Banten',
        'github' => 'https://github.com/andreunpam818', // URL lengkap
        'linkedin' => 'https://www.linkedin.com/in/andriyansah-s-kom-b5b023258/', // URL lengkap
    ],

    'tentang' => [
        'Saya bekerja sebagai Technical Support IT Infrastructure di Telkomsel BSD sejak 2016, sekaligus mengembangkan aplikasi web dengan PHP dan Laravel. Saya terbiasa mengerjakan aplikasi dari perancangan database, pembuatan fitur, hingga deploy ke shared hosting cPanel.',
        'Aplikasi yang saya kerjakan banyak berkaitan dengan kebutuhan operasional: pelacakan progres proyek, inventaris, checklist, berita acara, dan tanda tangan digital.',
    ],

    'layanan' => [
        ['icon' => 'bi-hdd-network', 'judul' => 'Infrastruktur IT', 'isi' => 'Dukungan teknis power, jaringan, cooling, dan operasional fasilitas.'],
        ['icon' => 'bi-code-slash', 'judul' => 'Aplikasi Web', 'isi' => 'Aplikasi internal dan dashboard sesuai alur kerja Anda.'],
        ['icon' => 'bi-database', 'judul' => 'Database & Laporan', 'isi' => 'Perancangan MySQL dan pengelolaan data beserta laporannya.'],
        ['icon' => 'bi-cloud-arrow-up', 'judul' => 'Deploy & Pemeliharaan', 'isi' => 'Pemasangan di hosting cPanel serta perbaikan dan pengembangan lanjutan.'],
    ],

    'keahlian' => [
        'Infrastruktur' => ['Power System', 'Jaringan', 'Cooling System', 'Facility Operational Service'],
        'Web Development' => ['PHP', 'Laravel', 'MySQL', 'Bootstrap', 'HTML & CSS', 'JavaScript', 'Git & GitHub', 'cPanel Hosting'],
    ],

    // Contoh: ['posisi' => 'Web Developer', 'tempat' => 'Nama Perusahaan', 'periode' => '2023 - Sekarang', 'uraian' => '...']
    'pengalaman' => [
        ['posisi' => 'Technical Support IT Infrastructure', 'tempat' => 'Telkomsel BSD', 'periode' => '2016 - Sekarang', 'uraian' => [
            'Memberikan dukungan teknis untuk infrastruktur IT agar layanan operasional tetap berjalan.',
            'Menangani gangguan sistem power, jaringan, dan cooling, mulai dari identifikasi masalah hingga perbaikan atau eskalasi.',
            'Menjalankan facility operational service, termasuk pemeriksaan dan pemeliharaan rutin.',
            'Mengelola data inventaris perangkat dan fasilitas beserta dokumentasinya.',
            'Mengembangkan aplikasi web internal (PHP, Laravel, MySQL) untuk checklist, inventaris, dan pelaporan.',
        ]],
    ],

    // Contoh: ['gelar' => 'S.Kom', 'kampus' => 'Nama Universitas', 'periode' => '2015 - 2019']
    'pendidikan' => [
        ['gelar' => 'Sarjana Komputer (S.Kom)', 'kampus' => 'Universitas Pamulang', 'periode' => 'Lulus 2017'],
    ],

    'portofolio' => [
        ['judul' => 'Tracker Progres Proyek', 'icon' => 'bi-kanban', 'isi' => 'Pemantauan tahapan proyek vendor dengan dashboard, laporan Excel, tautan review, dan paraf digital.', 'teknologi' => ['Laravel', 'MySQL'], 'url' => 'https://tpro.site'],
        ['judul' => 'Berita Acara & E-Sign', 'icon' => 'bi-pen', 'isi' => 'Pembuatan berita acara dan penandatanganan elektronik untuk beberapa lokasi kerja.', 'teknologi' => ['PHP', 'MySQL'], 'url' => 'https://sibaku.online'],
        ['judul' => 'Checklist Fasilitas', 'icon' => 'bi-clipboard-check', 'isi' => 'Checklist digital untuk pemeriksaan rutin fasilitas.', 'teknologi' => ['PHP', 'MySQL'], 'url' => ''],
        ['judul' => 'Inventaris Barang', 'icon' => 'bi-box-seam', 'isi' => 'Pencatatan dan pengelolaan data inventaris.', 'teknologi' => ['PHP', 'MySQL'], 'url' => ''],
        ['judul' => 'SawerPlay', 'icon' => 'bi-controller', 'isi' => 'Platform sewa game interaktif untuk streamer TikTok dan YouTube LIVE.', 'teknologi' => ['Laravel'], 'url' => 'https://sawerplay.id'],
        ['judul' => 'Amplop Rasa', 'icon' => 'bi-envelope-heart', 'isi' => 'Layanan surat cinta digital dengan animasi pembuka dan pilihan desain.', 'teknologi' => ['PHP'], 'url' => 'https://amploprasa.com'],
    ],
];
