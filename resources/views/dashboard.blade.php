@extends('layouts.lab')

@section('title', 'Dashboard')

@section('content')

    {{-- ================= JUDUL ================= --}}
    <header class="max-w-2xl">
        <p class="text-sm text-lab-muted">Khusus user yang login</p>
        <h1 class="mt-3 text-5xl font-semibold leading-[1.05] tracking-[-0.03em] text-balance">
            Dashboard
        </h1>
        <p class="mt-6 text-base leading-relaxed text-lab-muted">
            Ringkasan isi portfolio. Setiap angka dihitung oleh database dengan
            <code class="font-lab-mono text-sm text-lab-ink">count()</code>,
            bukan dengan memuat semua baris ke PHP lebih dulu.
        </p>
    </header>

    {{-- Pertemuan 13: pesan sukses tombol "Bersihkan cache portfolio" --}}
    @if (session('success'))
        <div class="mt-10">
            @include('partials.flash')
        </div>
    @endif

    {{-- ================= ANGKA RINGKASAN ================= --}}
    {{-- Titik dua pada :value artinya isinya variabel PHP, bukan teks biasa. --}}
    <section class="mt-16" aria-label="Ringkasan data">
        <dl class="grid grid-cols-2 gap-x-8 gap-y-8 border-t-[3px] border-double border-lab-ink pt-6 md:grid-cols-4">
            <x-stat-card label="Projects" :value="$totalProjects" color="text-lab-accent" />
            <x-stat-card label="Published" :value="$publishedProjects" />
            <x-stat-card label="Draft" :value="$draftProjects" />
            <x-stat-card label="Categories" :value="$totalCategories" />
            <x-stat-card label="Technologies" :value="$totalTechnologies" />
            <x-stat-card label="Skills" :value="$totalSkills" />
            {{-- Pertemuan 12: pesan dari form contact --}}
            <x-stat-card label="Messages" :value="$totalMessages" />
            <x-stat-card label="Belum dibaca" :value="$unreadMessages" color="text-lab-accent" />
        </dl>
    </section>

    {{-- ================= PROJECT TERBARU ================= --}}
    <section class="mt-16" aria-labelledby="terbaru">
        <div class="flex items-baseline justify-between gap-4">
            <h2 id="terbaru" class="text-sm font-medium">Project terbaru</h2>
            <a href="{{ route('projects.index') }}" class="text-sm text-lab-muted transition hover:text-lab-ink">
                Kelola project &rarr;
            </a>
        </div>

        <ul class="mt-6 border-t border-lab-rule">
            @forelse ($latestProjects as $project)
                <li class="flex items-baseline justify-between gap-6 border-b border-lab-line py-4">
                    <div class="min-w-0">
                        <a href="{{ route('projects.show', $project->id) }}"
                            class="block truncate text-base font-medium underline-offset-4 hover:underline hover:decoration-lab-accent hover:decoration-2">
                            {{ $project->title }}
                        </a>
                        <p class="mt-1 text-xs text-lab-muted">
                            {{ $project->category?->name ?? 'Tanpa kategori' }}
                            &middot; {{ $project->created_at->format('d M Y') }}
                        </p>
                    </div>

                    {{-- Titik terisi = published, titik kosong = draft. Selalu disertai teks. --}}
                    <span class="inline-flex shrink-0 items-center gap-1.5 text-xs">
                        <span aria-hidden="true"
                            class="size-2 rounded-full {{ $project->status === 'published' ? 'bg-lab-ink' : 'border border-lab-muted' }}"></span>
                        {{ ucfirst($project->status) }}
                    </span>
                </li>
            @empty
                <li class="border-b border-lab-line py-6 text-sm text-lab-muted">Belum ada project.</li>
            @endforelse
        </ul>
    </section>

    {{-- ================= LATIHAN: SKILL TERATAS & PER KATEGORI ================= --}}
    <div class="mt-16 grid grid-cols-1 gap-x-12 gap-y-16 md:grid-cols-2">
        <section aria-labelledby="skill-teratas">
            <div class="flex items-baseline justify-between gap-4">
                <h2 id="skill-teratas" class="text-sm font-medium">Skill teratas</h2>
                <a href="{{ route('skills.index') }}" class="text-sm text-lab-muted transition hover:text-lab-ink">
                    Semua skill &rarr;
                </a>
            </div>

            <ol class="mt-6 border-t border-lab-rule">
                @forelse ($topSkills as $skill)
                    <li class="grid grid-cols-[1.5rem_minmax(0,1fr)_auto] items-baseline gap-x-4 border-b border-lab-line py-3">
                        <span class="text-right text-sm tabular-nums text-lab-muted">{{ $loop->iteration }}</span>
                        <span class="truncate text-sm font-medium">{{ $skill->name }}</span>
                        <span class="text-sm tabular-nums text-lab-muted">{{ $skill->projects_count }} project</span>
                    </li>
                @empty
                    <li class="border-b border-lab-line py-6 text-sm text-lab-muted">Belum ada skill.</li>
                @endforelse
            </ol>
        </section>

        <section aria-labelledby="per-kategori">
            <h2 id="per-kategori" class="text-sm font-medium">Project per kategori</h2>

            <ul class="mt-6 border-t border-lab-rule">
                @forelse ($categories as $category)
                    <li class="grid grid-cols-[minmax(0,1fr)_auto] items-baseline gap-x-4 border-b border-lab-line py-3">
                        <span class="truncate text-sm font-medium">{{ $category->name }}</span>
                        <span class="text-sm tabular-nums text-lab-muted">{{ $category->projects_count }} project</span>
                    </li>
                @empty
                    <li class="border-b border-lab-line py-6 text-sm text-lab-muted">Belum ada kategori.</li>
                @endforelse
            </ul>
        </section>
    </div>

    {{-- ================= PERTEMUAN 13: CACHE PORTFOLIO ================= --}}
    <section class="mt-16" aria-labelledby="cache-portfolio">
        <h2 id="cache-portfolio" class="text-sm font-medium">Cache portfolio</h2>
        <p class="mt-1 text-sm text-lab-muted">
            Status dibaca dengan <code class="font-lab-mono text-xs text-lab-ink">Cache::has()</code> setiap kali halaman ini dibuka.
        </p>

        <ul class="mt-6 border-t border-lab-rule">
            @foreach ($cacheStatus as $item)
                <li class="grid grid-cols-[minmax(0,1fr)_auto] items-baseline gap-x-4 border-b border-lab-line py-3">
                    <div class="min-w-0">
                        <p class="truncate font-lab-mono text-sm">{{ $item['key'] }}</p>
                        <p class="mt-1 text-xs text-lab-muted">{{ $item['label'] }}</p>
                    </div>

                    {{-- Titik terisi = tersimpan, titik kosong = kosong. Selalu disertai teks. --}}
                    <span class="inline-flex shrink-0 items-center gap-1.5 text-xs">
                        <span aria-hidden="true"
                            class="size-2 rounded-full {{ $item['cached'] ? 'bg-lab-ink' : 'border border-lab-muted' }}"></span>
                        {{ $item['cached'] ? 'Tersimpan' : 'Kosong' }}
                    </span>
                </li>
            @endforeach
        </ul>

        {{-- Hanya menghapus key di atas, bukan Cache::flush(), agar counter throttle tetap ada. --}}
        <form method="POST" action="{{ route('dashboard.cache.clear') }}" class="mt-6">
            @csrf
            <button type="submit" class="h-11 bg-lab-ink px-5 text-sm font-medium text-lab-surface hover:bg-lab-accent">
                Bersihkan cache portfolio
            </button>
        </form>
    </section>

    {{-- ================= PERTEMUAN 13: ANTRIAN & KELOLA KONTEN ================= --}}
    <div class="mt-16 grid grid-cols-1 gap-x-12 gap-y-16 md:grid-cols-2">
        <section aria-labelledby="antrian">
            <h2 id="antrian" class="text-sm font-medium">Antrian</h2>

            <dl class="mt-6 grid grid-cols-2 gap-x-8 border-t border-lab-rule pt-4">
                <x-stat-card label="Job pending" :value="$pendingJobs" />
                <x-stat-card label="Job gagal" :value="$failedJobs" :color="$failedJobs > 0 ? 'text-lab-accent' : 'text-lab-ink'" />
            </dl>

            <p class="mt-4 text-sm text-lab-muted">
                Job pending diproses setelah worker dijalankan dengan
                <code class="font-lab-mono text-xs text-lab-ink">php artisan queue:work</code>.
            </p>
        </section>

        <section aria-labelledby="kelola-konten">
            <h2 id="kelola-konten" class="text-sm font-medium">Kelola konten</h2>

            <ul class="mt-6 border-t border-lab-rule">
                <li class="border-b border-lab-line py-3">
                    <a href="{{ route('experiences.index') }}"
                        class="text-sm font-medium underline-offset-4 hover:underline hover:decoration-lab-accent hover:decoration-2">
                        Pengalaman &rarr;
                    </a>
                </li>
                <li class="border-b border-lab-line py-3">
                    <a href="{{ route('educations.index') }}"
                        class="text-sm font-medium underline-offset-4 hover:underline hover:decoration-lab-accent hover:decoration-2">
                        Pendidikan &rarr;
                    </a>
                </li>
            </ul>
        </section>
    </div>

@endsection
