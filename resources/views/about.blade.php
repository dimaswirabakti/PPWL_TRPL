@extends('layouts.lab')

@section('title', 'About')

@section('content')

{{-- ================= JUDUL ================= --}}
<header class="max-w-2xl">
    <p class="text-sm text-lab-muted">Halaman publik</p>
    <h1 class="mt-3 text-5xl font-semibold leading-[1.05] tracking-[-0.03em] text-balance">
        Tentang Saya
    </h1>
    <p class="mt-6 text-base leading-relaxed text-lab-muted">
        Mahasiswa Teknologi Rekayasa Perangkat Lunak, Universitas Gadjah Mada.
    </p>
</header>

{{-- ================= PENGALAMAN ================= --}}
{{-- Pertemuan 13: data dari cache portfolio.experiences. --}}
<section class="mt-16" aria-labelledby="pengalaman">
    <div class="flex items-baseline justify-between gap-4">
        <h2 id="pengalaman" class="text-sm font-medium">Pengalaman</h2>
        @auth
        <a href="{{ route('experiences.index') }}" class="shrink-0 text-sm text-lab-muted transition hover:text-lab-ink">
            Kelola pengalaman &rarr;
        </a>
        @endauth
    </div>

    <ol class="mt-6 border-t-[3px] border-double border-lab-ink">
        @forelse ($experiences as $experience)
        <li class="grid grid-cols-1 gap-y-1 border-b border-lab-line py-5 sm:grid-cols-[9rem_minmax(0,1fr)] sm:gap-x-6">
            <p class="text-sm tabular-nums text-lab-muted">
                {{ $experience->start_date->format('M Y') }} &ndash; {{ $experience->end_date?->format('M Y') ?? 'Sekarang' }}
            </p>
            <div class="min-w-0">
                <h3 class="text-base font-medium leading-6">{{ $experience->position }}</h3>
                <p class="text-sm text-lab-muted">{{ $experience->company }}</p>
                @if ($experience->description)
                <p class="mt-2 text-sm leading-relaxed text-lab-muted">{{ $experience->description }}</p>
                @endif
            </div>
        </li>
        @empty
        <li class="border-b border-lab-line py-6 text-sm text-lab-muted">Belum ada pengalaman.</li>
        @endforelse
    </ol>
</section>

@endsection
