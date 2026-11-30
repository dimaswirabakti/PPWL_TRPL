@extends('layouts.lab')

@section('title', 'Pertemuan 13: Cache dan Queue')

@section('content')

{{-- ================= JUDUL ================= --}}
<header class="max-w-2xl">
    <p class="text-sm text-lab-muted">Pertemuan 13</p>
    <h1 class="mt-3 text-5xl font-semibold leading-[1.05] tracking-[-0.03em] text-balance">
        Cache dan Queue
    </h1>
    <p class="mt-6 text-base leading-relaxed text-lab-muted">
        Data publik yang jarang berubah disimpan sementara dengan
        <code class="font-lab-mono text-sm text-lab-ink">Cache::remember</code>
        dan dihapus dengan <code class="font-lab-mono text-sm text-lab-ink">Cache::forget</code> setiap kali admin mengubahnya.
        Notifikasi form contact dijalankan di belakang layar oleh worker queue.
    </p>
</header>

{{-- ================= RINGKASAN FITUR ================= --}}
<section class="mt-16" aria-labelledby="fitur">
    <h2 id="fitur" class="text-sm font-medium">Fitur</h2>

    <ol class="mt-6 border-t-[3px] border-double border-lab-ink">
        @php
        $features = [
        ['Cache di Home', "Project unggulan (published dan featured, paling banyak 6, terbaru dulu) disimpan di portfolio.featured selama {$ttl['portfolio.featured']} detik, daftar skill di portfolio.skills selama {$ttl['portfolio.skills']} detik. Muatan kedua tidak lagi menjalankan query ke tabel projects dan skills."],
        ['Cache dropdown portfolio', "Pilihan kategori dan technology di /portfolio disimpan di portfolio.categories dan portfolio.technologies selama {$ttl['portfolio.categories']} detik. Hasil search, filter, sort, dan pagination tidak di-cache. Karena belum ada CRUD kategori dan technology, kedua key ini berakhir lewat TTL atau tombol bersihkan di dashboard."],
        ['Experience dan Education', 'Tabel experiences dan educations dengan CRUD admin di /experiences dan /educations (harus login). Halaman /about dan /education membaca datanya lewat cache portfolio.experiences dan portfolio.educations.'],
        ['Invalidation', 'Cache::forget dipanggil setelah data tersimpan: ProjectController (store, update, destroy, restore, forceDelete) untuk portfolio.featured, SkillController@update untuk portfolio.skills, ExperienceController dan EducationController (store, update, destroy). Tombol di dashboard hanya menghapus key portfolio, bukan Cache::flush, sehingga counter throttle tetap aman.'],
        ['Debugbar', 'barryvdh/laravel-debugbar dipasang sebagai dependensi dev dan aktif mengikuti APP_DEBUG. Tab Queries menunjukkan query ke tabel data hilang pada muatan kedua; query ke tabel cache dan sessions tetap ada karena keduanya memakai database.'],
        ['Queue', "Form contact menyimpan pesan lalu menjalankan SendContactNotification::dispatch(). Dengan QUEUE_CONNECTION=database job masuk ke tabel jobs dan respons tidak menunggu job selesai. Job dicoba paling banyak {$jobTries} kali; setelah itu pindah ke failed_jobs dan method failed() menulis log error."],
        ];
        @endphp

        @foreach ($features as [$title, $text])
        <li class="grid grid-cols-[2rem_1fr] gap-x-4 border-b border-lab-line py-5 sm:grid-cols-[2.5rem_1fr] sm:gap-x-6">
            <span class="text-right text-sm leading-6 tabular-nums text-lab-muted">{{ $loop->iteration }}</span>
            <div class="min-w-0">
                <h3 class="text-base font-medium leading-6">{{ $title }}</h3>
                <p class="mt-1 text-sm text-lab-muted">{{ $text }}</p>
            </div>
        </li>
        @endforeach
    </ol>
</section>

{{-- ================= STATUS CACHE ================= --}}
<section class="mt-16" aria-labelledby="status-cache">
    <h2 id="status-cache" class="text-sm font-medium">Status cache</h2>
    <p class="mt-1 text-sm text-lab-muted">
        Dibaca langsung dengan
        <code class="font-lab-mono text-xs text-lab-ink">Cache::has()</code>
        saat halaman ini dibuka. Daftar key dan TTL diambil dari
        <code class="font-lab-mono text-xs text-lab-ink">config/portfolio.php</code>.
    </p>

    <div class="mt-6 border-t border-lab-rule">
        <div class="hidden grid-cols-[11rem_minmax(0,1fr)_5rem_6rem] gap-x-4 border-b border-lab-line py-3 text-xs text-lab-muted sm:grid"
            aria-hidden="true">
            <span>Key</span>
            <span>Isi</span>
            <span class="text-right">TTL</span>
            <span class="text-right">Status</span>
        </div>

        <ul>
            @foreach ($cacheStatus as $item)
            <li class="grid grid-cols-[minmax(0,1fr)_auto] items-baseline gap-x-4 gap-y-1 border-b border-lab-line py-4 sm:grid-cols-[11rem_minmax(0,1fr)_5rem_6rem]">
                <span class="truncate font-lab-mono text-sm">{{ $item['key'] }}</span>
                <span class="order-last col-span-2 text-xs text-lab-muted sm:order-none sm:col-span-1 sm:text-sm">
                    {{ $item['label'] }}<span class="sm:hidden"> &middot; {{ $item['ttl'] }} detik</span>
                </span>
                <span class="hidden text-right text-sm tabular-nums text-lab-muted sm:block">{{ $item['ttl'] }} detik</span>

                {{-- Titik terisi = tersimpan, titik kosong = kosong. Selalu disertai teks. --}}
                <span class="inline-flex items-center justify-end gap-1.5 text-xs">
                    <span aria-hidden="true"
                        class="size-2 rounded-full {{ $item['cached'] ? 'bg-lab-ink' : 'border border-lab-muted' }}"></span>
                    {{ $item['cached'] ? 'Tersimpan' : 'Kosong' }}
                </span>
            </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- ================= WORKER ================= --}}
<section class="mt-16" aria-labelledby="worker">
    <h2 id="worker" class="text-sm font-medium">Menjalankan worker</h2>
    <p class="mt-1 text-sm text-lab-muted">
        Job hanya diproses selama worker berjalan di terminal terpisah.
        Setelah kode job diubah, worker harus di-restart agar memuat kode baru.
    </p>

    @php
    $commands = [
    ['php artisan queue:work', 'Menjalankan worker, memproses job di tabel jobs satu per satu.'],
    ['php artisan queue:restart', 'Meminta worker berhenti setelah job yang sedang berjalan selesai.'],
    ['php artisan queue:failed', 'Menampilkan job yang gagal (isi tabel failed_jobs).'],
    ['php artisan queue:retry all', 'Mengembalikan semua job gagal ke antrean untuk dicoba lagi.'],
    ];
    @endphp

    <ul class="mt-6 border-t border-lab-rule">
        @foreach ($commands as [$command, $text])
        <li class="border-b border-lab-line py-4">
            <code class="block break-all font-lab-mono text-xs text-lab-ink">{{ $command }}</code>
            <p class="mt-1 text-sm text-lab-muted">{{ $text }}</p>
        </li>
        @endforeach
    </ul>
</section>

{{-- ================= COBA LANGSUNG ================= --}}
<section class="mt-16" aria-labelledby="coba">
    <h2 id="coba" class="text-sm font-medium">Coba langsung</h2>
    <p class="mt-1 text-sm text-lab-muted">
        Buka halaman dua kali dengan Debugbar aktif, lalu bandingkan jumlah query di tab Queries.
    </p>

    @php
    $examples = [
    ['Home: project unggulan dan skill', route('home')],
    ['About: daftar pengalaman', route('about')],
    ['Education: riwayat pendidikan', route('education')],
    ['Portfolio: dropdown kategori dan technology', route('portfolio.index')],
    ['Form contact: mengantrekan job notifikasi', route('contact')],
    ];
    @endphp

    <ul class="mt-6 border-t border-lab-rule">
        @foreach ($examples as [$label, $url])
        <li class="border-b border-lab-line py-4">
            <p class="text-sm">{{ $label }}</p>
            <a href="{{ $url }}"
                class="mt-1 block break-all font-lab-mono text-xs text-lab-muted underline-offset-4 hover:text-lab-ink hover:underline hover:decoration-lab-accent hover:decoration-2">
                {{ Str::after($url, url('/')) ?: '/' }}
            </a>
        </li>
        @endforeach
    </ul>
</section>

@endsection
