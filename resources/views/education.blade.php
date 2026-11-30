@extends('layouts.lab')

@section('title', 'Education')

@section('content')

{{-- ================= JUDUL ================= --}}
<header class="max-w-2xl">
    <p class="text-sm text-lab-muted">Halaman publik</p>
    <h1 class="mt-3 text-5xl font-semibold leading-[1.05] tracking-[-0.03em] text-balance">
        Riwayat Pendidikan
    </h1>
    <p class="mt-6 text-base leading-relaxed text-lab-muted">
        D4 Teknik Rekayasa Perangkat Lunak, Universitas Gadjah Mada.
    </p>
</header>

{{-- ================= PENDIDIKAN ================= --}}
{{-- Pertemuan 13: data dari cache portfolio.educations. --}}
<section class="mt-16" aria-labelledby="pendidikan">
    <div class="flex items-baseline justify-between gap-4">
        <h2 id="pendidikan" class="text-sm font-medium">Pendidikan</h2>
        @auth
        <a href="{{ route('educations.index') }}" class="shrink-0 text-sm text-lab-muted transition hover:text-lab-ink">
            Kelola pendidikan &rarr;
        </a>
        @endauth
    </div>

    <ol class="mt-6 border-t-[3px] border-double border-lab-ink">
        @forelse ($educations as $education)
        <li class="grid grid-cols-1 gap-y-1 border-b border-lab-line py-5 sm:grid-cols-[9rem_minmax(0,1fr)] sm:gap-x-6">
            <p class="text-sm tabular-nums text-lab-muted">
                {{ $education->start_year }} &ndash; {{ $education->end_year ?? 'Sekarang' }}
            </p>
            <div class="min-w-0">
                <h3 class="text-base font-medium leading-6">{{ $education->institution }}</h3>
                <p class="text-sm text-lab-muted">{{ trim($education->degree.' '.$education->major) }}</p>
            </div>
        </li>
        @empty
        <li class="border-b border-lab-line py-6 text-sm text-lab-muted">Belum ada riwayat pendidikan.</li>
        @endforelse
    </ol>
</section>

@endsection
