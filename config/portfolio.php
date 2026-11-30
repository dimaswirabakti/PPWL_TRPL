<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Pertemuan 13: key cache portfolio
    |--------------------------------------------------------------------------
    |
    | Hanya dipakai untuk tampilan status (dashboard, halaman Pertemuan 13) dan
    | tombol "Bersihkan cache portfolio". Cache::remember di controller tetap
    | menulis key dan TTL sebagai literal, jadi angka di sini harus sama.
    |
    */

    'cache_keys' => [
        'portfolio.featured' => ['label' => 'Project unggulan di Home', 'ttl' => 1800],
        'portfolio.skills' => ['label' => 'Daftar skill di Home', 'ttl' => 3600],
        'portfolio.categories' => ['label' => 'Dropdown kategori di /portfolio', 'ttl' => 3600],
        'portfolio.technologies' => ['label' => 'Dropdown technology di /portfolio', 'ttl' => 3600],
        'portfolio.experiences' => ['label' => 'Daftar pengalaman di /about', 'ttl' => 3600],
        'portfolio.educations' => ['label' => 'Riwayat pendidikan di /education', 'ttl' => 3600],
    ],

];
