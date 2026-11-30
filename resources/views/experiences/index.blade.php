@extends('layouts.lab')

@section('title', 'Pengalaman')

@section('content')

{{-- ================= JUDUL ================= --}}
<header class="max-w-2xl">
    <p class="text-sm text-lab-muted">Khusus user yang login</p>
    <h1 class="mt-3 text-5xl font-semibold leading-[1.05] tracking-[-0.03em] text-balance">
        Pengalaman
    </h1>
    <p class="mt-6 text-base leading-relaxed text-lab-muted">
        Data untuk halaman
        <a href="{{ route('about') }}" class="text-lab-ink underline decoration-lab-accent decoration-2 underline-offset-4">About</a>.
        Setiap simpan, ubah, dan hapus menjalankan
        <code class="font-lab-mono text-sm text-lab-ink">Cache::forget('portfolio.experiences')</code>.
    </p>
</header>

<div class="mt-10">
    @include('partials.flash')
</div>

{{-- ================= DAFTAR PENGALAMAN ================= --}}
<section class="mt-6" aria-label="Daftar pengalaman">
    <div class="flex items-baseline justify-between gap-4">
        <p class="text-xs text-lab-muted">{{ $experiences->count() }} pengalaman</p>
        <a href="{{ route('experiences.create') }}" class="text-sm underline decoration-lab-accent decoration-2 underline-offset-4">
            Tambah pengalaman
        </a>
    </div>

    <ul class="mt-3 border-t-[3px] border-double border-lab-ink">
        @forelse ($experiences as $experience)
        <li class="grid grid-cols-[minmax(0,1fr)_auto] items-baseline gap-x-6 border-b border-lab-line py-4">
            <div class="min-w-0">
                <p class="truncate text-base font-medium">{{ $experience->position }}</p>
                <p class="mt-1 text-xs text-lab-muted">
                    {{ $experience->company }}
                    &middot; {{ $experience->start_date->format('M Y') }} &ndash; {{ $experience->end_date?->format('M Y') ?? 'Sekarang' }}
                </p>
            </div>

            <div class="flex shrink-0 items-baseline gap-4 text-sm">
                <a href="{{ route('experiences.edit', $experience) }}"
                    class="underline decoration-lab-accent decoration-2 underline-offset-4">
                    Ubah<span class="sr-only"> {{ $experience->position }}</span>
                </a>
                <form action="{{ route('experiences.destroy', $experience) }}" method="POST"
                    data-confirm-delete="Hapus pengalaman &quot;{{ $experience->position }}&quot;? Tidak bisa dipulihkan lagi.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-lab-muted transition hover:text-lab-accent">
                        Hapus<span class="sr-only"> {{ $experience->position }}</span>
                    </button>
                </form>
            </div>
        </li>
        @empty
        <li class="border-b border-lab-line py-6 text-sm text-lab-muted">Belum ada pengalaman.</li>
        @endforelse
    </ul>
</section>

@endsection
