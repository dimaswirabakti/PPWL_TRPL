@extends('layouts.lab')

@section('title', 'Pertemuan 12 — REST API dan Rate Limiting')

@section('content')

{{-- ================= JUDUL ================= --}}
<header class="max-w-2xl">
    <p class="text-sm text-lab-muted">Pertemuan 12</p>
    <h1 class="mt-3 text-5xl font-semibold leading-[1.05] tracking-[-0.03em] text-balance">
        REST API dan Rate Limiting
    </h1>
    <p class="mt-6 text-base leading-relaxed text-lab-muted">
        Data portfolio yang sama kini juga tersedia sebagai JSON di
        <code class="font-lab-mono text-sm text-lab-ink">/api</code>.
        Setiap route API dan form contact dibatasi jumlah request per menit lewat middleware
        <code class="font-lab-mono text-sm text-lab-ink">throttle</code>.
    </p>
</header>

{{-- ================= RINGKASAN FITUR ================= --}}
<section class="mt-16" aria-labelledby="fitur">
    <h2 id="fitur" class="text-sm font-medium">Fitur</h2>

    <ol class="mt-6 border-t-[3px] border-double border-lab-ink">
        @php
        $features = [
        ['REST API hanya-baca', 'Route GET di routes/api.php untuk daftar project, detail lewat slug, kategori, dan technology. Hanya project published yang dikirim; draft, project di Trash, dan ID angka menghasilkan 404 JSON.'],
        ['API Resource', 'ProjectResource mengirim tepat 6 key: title, slug, summary, thumbnail, category, dan technologies. Kolom lain seperti id, status, dan description tidak ikut. Relasi dimuat dengan with() agar tidak terjadi N+1.'],
        ['Search, filter, dan pagination', '?search= dicocokkan ke title, short_description, dan description; ?category= memakai slug. Hasil kosong tetap 200 dengan data []. 9 project per halaman, link halaman berikutnya membawa query string.'],
        ['Rate limiting', 'Limiter bernama didefinisikan di AppServiceProvider dengan RateLimiter::for() dan dihitung per IP. Counter API dan counter contact terpisah, jadi API yang penuh tidak menghalangi form contact.'],
        ['Form contact', 'Pesan divalidasi dengan pesan bahasa Indonesia lalu disimpan hanya dari hasil validated(), sehingga is_read tidak bisa diisi dari request. Kiriman ke-4 dalam satu menit mendapat 429.'],
        ['Admin pesan', 'Daftar pesan di /contacts (harus login), 10 per halaman dengan penanda Belum dibaca atau Sudah dibaca. Membuka pesan menandainya sudah dibaca, dan dashboard menampilkan jumlah pesan.'],
        ];
        @endphp

        @foreach ($features as [$title, $text])
        <li class="grid grid-cols-[2rem_1fr] gap-x-4 border-b border-lab-line py-5 sm:grid-cols-[2.5rem_1fr] sm:gap-x-6">
            <span class="text-right text-sm leading-6 tabular-nums text-lab-muted">{{ $loop->iteration }}</span>
            <div>
                <h3 class="text-base font-medium leading-6">{{ $title }}</h3>
                <p class="mt-1 text-sm text-lab-muted">{{ $text }}</p>
            </div>
        </li>
        @endforeach
    </ol>
</section>

{{-- ================= COBA LANGSUNG ================= --}}
<section class="mt-16" aria-labelledby="coba">
    <h2 id="coba" class="text-sm font-medium">Coba langsung</h2>
    <p class="mt-1 text-sm text-lab-muted">
        Slug kategori dan project diambil dari data yang ada sekarang.
        Setiap tautan /api yang dibuka memakai jatah 60 request per menit dari IP Anda.
    </p>

    <ul class="mt-6 border-t border-lab-rule">
        @foreach ($examples as $example)
        <li class="border-b border-lab-line py-4">
            <p class="text-sm">{{ $example['label'] }}</p>
            <a href="{{ $example['url'] }}"
                class="mt-1 block break-all font-lab-mono text-xs text-lab-muted underline-offset-4 hover:text-lab-ink hover:underline hover:decoration-lab-accent hover:decoration-2">
                {{ Str::after($example['url'], url('/')) }}
            </a>
        </li>
        @endforeach
    </ul>
</section>

{{-- ================= ROUTE PERTEMUAN 12 ================= --}}
<section class="mt-16" aria-labelledby="peta-route">
    <h2 id="peta-route" class="text-sm font-medium">Route Pertemuan 12</h2>
    <p class="mt-1 text-sm text-lab-muted">
        Dibaca langsung dari route yang terdaftar. Path GET tanpa parameter bisa diklik.
    </p>

    <div class="mt-6 border-t border-lab-rule">
        <div class="hidden grid-cols-[4.5rem_minmax(0,1fr)_10rem_6.5rem_6.5rem] gap-x-4 border-b border-lab-line py-3 text-xs text-lab-muted md:grid"
            aria-hidden="true">
            <span>Method</span>
            <span>Path</span>
            <span>Nama</span>
            <span>Akses</span>
            <span>Throttle</span>
        </div>

        <ul>
            @foreach ($routes as $route)
            <li
                class="grid grid-cols-[minmax(0,1fr)_auto] items-baseline gap-x-6 gap-y-1 border-b border-lab-line py-4 md:grid-cols-[4.5rem_minmax(0,1fr)_10rem_6.5rem_6.5rem] md:gap-x-4">
                <span class="order-1 font-lab-mono text-xs text-lab-muted">{{ $route['methods'] }}</span>

                {{-- Titik terisi = perlu login. Titik kosong = publik. Selalu disertai teks. --}}
                <span class="order-2 inline-flex items-center gap-1.5 text-xs md:order-4">
                    <span aria-hidden="true"
                        class="size-2 rounded-full {{ $route['locked'] ? 'bg-lab-ink' : 'border border-lab-muted' }}"></span>
                    {{ $route['access'] }}
                </span>

                @if ($route['linkable'])
                <a href="{{ $route['uri'] }}"
                    class="order-3 col-span-2 truncate font-lab-mono text-sm underline-offset-4 hover:underline hover:decoration-lab-accent hover:decoration-2 md:order-2 md:col-span-1">
                    {{ $route['uri'] }}
                </a>
                @else
                <span class="order-3 col-span-2 truncate font-lab-mono text-sm md:order-2 md:col-span-1">{{ $route['uri'] }}</span>
                @endif

                <span class="order-4 col-span-2 truncate font-lab-mono text-xs text-lab-muted md:order-3 md:col-span-1">
                    {{ $route['name'] }}
                </span>

                <span class="order-5 col-span-2 font-lab-mono text-xs md:col-span-1 {{ $route['throttle'] ? 'text-lab-ink' : 'text-lab-muted' }}">
                    <span class="md:hidden text-lab-muted">throttle: </span>{{ $route['throttle'] ?? '-' }}
                </span>
            </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- ================= LIMITER ================= --}}
<section class="mt-16" aria-labelledby="limiter">
    <h2 id="limiter" class="text-sm font-medium">Limiter bernama</h2>
    <p class="mt-1 text-sm text-lab-muted">
        Angka dibaca dari
        <code class="font-lab-mono text-xs text-lab-ink">RateLimiter::limiter()</code>,
        bukan ditulis ulang di halaman ini. Kunci counter adalah IP pengirim.
    </p>

    <div class="mt-6 border-t border-lab-rule">
        <div class="grid grid-cols-[minmax(0,1fr)_4.5rem_5rem] gap-x-4 border-b border-lab-line py-3 text-xs text-lab-muted sm:grid-cols-[9rem_minmax(0,1fr)_6rem_6rem]">
            <span>Nama</span>
            <span class="hidden sm:block">Dipakai di</span>
            <span class="text-right">Maksimal</span>
            <span class="text-right">Jendela</span>
        </div>

        <ul>
            @foreach ($limiters as $limiter)
            <li class="grid grid-cols-[minmax(0,1fr)_4.5rem_5rem] items-baseline gap-x-4 gap-y-1 border-b border-lab-line py-4 sm:grid-cols-[9rem_minmax(0,1fr)_6rem_6rem]">
                <span class="font-lab-mono text-sm">{{ $limiter['name'] }}</span>
                <span class="order-last col-span-3 text-xs text-lab-muted sm:order-none sm:col-span-1 sm:text-sm">{{ $limiter['scope'] }}</span>
                <span class="text-right text-sm tabular-nums">{{ $limiter['max_attempts'] }} request</span>
                <span class="text-right text-sm tabular-nums text-lab-muted">{{ $limiter['decay_seconds'] }} detik</span>
            </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- ================= STATUS CODE ================= --}}
<section class="mt-16" aria-labelledby="status-code">
    <h2 id="status-code" class="text-sm font-medium">Status code</h2>

    @php
    $statusCodes = [
    ['200', 'OK', 'Data berhasil diambil. Pencarian tanpa hasil juga 200 dengan data [].'],
    ['404', 'Not Found', 'Route tidak ada, slug tidak ditemukan, project masih draft, ada di Trash, atau diakses dengan ID angka.'],
    ['422', 'Unprocessable Content', 'Validasi gagal. Lewat browser, form contact kembali dengan pesan error; permintaan JSON mendapat daftar errors.'],
    ['429', 'Too Many Requests', 'Jatah request habis. Header Retry-After berisi jumlah detik sampai boleh mencoba lagi.'],
    ];
    @endphp

    <ul class="mt-6 border-t border-lab-rule">
        @foreach ($statusCodes as [$code, $label, $text])
        <li class="grid grid-cols-[3rem_1fr] gap-x-4 border-b border-lab-line py-4 sm:grid-cols-[3rem_12rem_1fr] sm:gap-x-6">
            <span class="font-lab-mono text-sm {{ $code === '429' ? 'text-lab-accent' : '' }}">{{ $code }}</span>
            <span class="text-sm font-medium">{{ $label }}</span>
            <span class="col-start-2 text-sm text-lab-muted sm:col-start-auto">{{ $text }}</span>
        </li>
        @endforeach
    </ul>
</section>

{{-- ================= CURL ================= --}}
<section class="mt-16" aria-labelledby="curl">
    <h2 id="curl" class="text-sm font-medium">Uji lewat terminal</h2>
    <p class="mt-1 text-sm text-lab-muted">
        Loop 61 request: hasil yang benar adalah 60 kali 200 lalu 1 kali 429.
        Jalankan <code class="font-lab-mono text-xs text-lab-ink">php artisan cache:clear</code> lebih dulu untuk mengosongkan counter.
    </p>

    <pre class="mt-6 overflow-x-auto border-y border-lab-rule bg-lab-surface px-4 py-4 font-lab-mono text-xs leading-relaxed"><code># 61 request berturut-turut, lalu hitung status code
for i in $(seq 1 61); do
  curl -s -o /dev/null -w "%{http_code}\n" -H 'Accept: application/json' {{ route('api.projects.index') }}
done | sort | uniq -c

# Lihat header limit (X-RateLimit-Limit, X-RateLimit-Remaining, Retry-After)
curl -i -H 'Accept: application/json' {{ route('api.projects.index') }}</code></pre>
</section>

@endsection
