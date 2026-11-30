@extends('layouts.lab')

@section('title', 'Pendidikan')

@section('content')

{{-- ================= JUDUL ================= --}}
<header class="max-w-2xl">
    <p class="text-sm text-lab-muted">Khusus user yang login</p>
    <h1 class="mt-3 text-5xl font-semibold leading-[1.05] tracking-[-0.03em] text-balance">
        Pendidikan
    </h1>
    <p class="mt-6 text-base leading-relaxed text-lab-muted">
        Data untuk halaman
        <a href="{{ route('education') }}" class="text-lab-ink underline decoration-lab-accent decoration-2 underline-offset-4">Education</a>.
        Setiap simpan, ubah, dan hapus menjalankan
        <code class="font-lab-mono text-sm text-lab-ink">Cache::forget('portfolio.educations')</code>.
    </p>
</header>

<div class="mt-10">
    @include('partials.flash')
</div>

{{-- ================= DAFTAR PENDIDIKAN ================= --}}
<section class="mt-6" aria-label="Daftar pendidikan">
    <div class="flex items-baseline justify-between gap-4">
        <p class="text-xs text-lab-muted">{{ $educations->count() }} pendidikan</p>
        <a href="{{ route('educations.create') }}" class="text-sm underline decoration-lab-accent decoration-2 underline-offset-4">
            Tambah pendidikan
        </a>
    </div>

    <ul class="mt-3 border-t-[3px] border-double border-lab-ink">
        @forelse ($educations as $education)
        <li class="grid grid-cols-[minmax(0,1fr)_auto] items-baseline gap-x-6 border-b border-lab-line py-4">
            <div class="min-w-0">
                <p class="truncate text-base font-medium">{{ $education->institution }}</p>
                <p class="mt-1 text-xs text-lab-muted">
                    {{ trim($education->degree.' '.$education->major) }}
                    &middot; {{ $education->start_year }} &ndash; {{ $education->end_year ?? 'Sekarang' }}
                </p>
            </div>

            <div class="flex shrink-0 items-baseline gap-4 text-sm">
                <a href="{{ route('educations.edit', $education) }}"
                    class="underline decoration-lab-accent decoration-2 underline-offset-4">
                    Ubah<span class="sr-only"> {{ $education->institution }}</span>
                </a>
                <form action="{{ route('educations.destroy', $education) }}" method="POST"
                    data-confirm-delete="Hapus pendidikan &quot;{{ $education->institution }}&quot;? Tidak bisa dipulihkan lagi.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-lab-muted transition hover:text-lab-accent">
                        Hapus<span class="sr-only"> {{ $education->institution }}</span>
                    </button>
                </form>
            </div>
        </li>
        @empty
        <li class="border-b border-lab-line py-6 text-sm text-lab-muted">Belum ada riwayat pendidikan.</li>
        @endforelse
    </ul>
</section>

@endsection
