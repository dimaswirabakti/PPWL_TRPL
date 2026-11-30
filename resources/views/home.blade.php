@extends('layouts.lab')

@section('title', 'Home')

@section('content')

{{-- ================= JUDUL ================= --}}
<header class="max-w-2xl">
    <p class="text-sm text-lab-muted">Halaman publik</p>
    <h1 class="mt-3 text-5xl font-semibold leading-[1.05] tracking-[-0.03em] text-balance">
        Selamat Datang
    </h1>
    <p class="mt-6 text-base leading-relaxed text-lab-muted">
        Mahasiswa Teknologi Rekayasa Perangkat Lunak, Universitas Gadjah Mada.
    </p>
</header>

{{-- ================= PROJECT UNGGULAN ================= --}}
{{-- Pertemuan 13: data dari cache portfolio.featured, tanpa gambar galeri. --}}
<section class="mt-16" aria-labelledby="unggulan">
    <div class="flex items-baseline justify-between gap-4">
        <h2 id="unggulan" class="text-sm font-medium">Project unggulan</h2>
        <a href="{{ route('portfolio.index') }}" class="shrink-0 text-sm text-lab-muted transition hover:text-lab-ink">
            Semua project &rarr;
        </a>
    </div>

    <ul class="mt-6 grid grid-cols-1 gap-x-8 border-t-[3px] border-double border-lab-ink sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($featuredProjects as $project)
        <li class="min-w-0 border-b border-lab-line py-5">
            <a href="{{ route('portfolio.show', $project) }}"
                class="text-base font-medium leading-snug underline-offset-4 hover:underline hover:decoration-lab-accent hover:decoration-2">
                {{ $project->title }}
            </a>
            <p class="mt-1 text-xs text-lab-muted">{{ $project->category?->name ?? 'Tanpa kategori' }}</p>
            @if ($project->short_description)
            <p class="mt-2 text-sm leading-relaxed text-lab-muted">{{ $project->short_description }}</p>
            @endif
        </li>
        @empty
        <li class="col-span-full border-b border-lab-line py-6 text-sm text-lab-muted">Belum ada project unggulan.</li>
        @endforelse
    </ul>
</section>

{{-- ================= SKILL ================= --}}
{{-- Pertemuan 13: data dari cache portfolio.skills. --}}
<section class="mt-16" aria-labelledby="skill">
    <h2 id="skill" class="text-sm font-medium">Skill</h2>

    <ul class="mt-6 flex flex-wrap gap-x-6 gap-y-2 border-t border-lab-rule pt-4">
        @forelse ($skills as $skill)
        <li class="text-sm">{{ $skill->name }}</li>
        @empty
        <li class="text-sm text-lab-muted">Belum ada skill.</li>
        @endforelse
    </ul>
</section>

@endsection
