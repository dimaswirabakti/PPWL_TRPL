@extends('layouts.lab')

@section('title', 'Ubah Pengalaman')

@section('content')

<a href="{{ route('experiences.index') }}" class="text-sm text-lab-muted transition hover:text-lab-ink">&larr; Semua pengalaman</a>

<header class="mt-8 max-w-2xl">
    <p class="text-sm text-lab-muted">Ubah pengalaman</p>
    <h1 class="mt-3 text-4xl font-semibold leading-[1.1] tracking-[-0.03em] text-balance">
        {{ $experience->position }}
    </h1>
</header>

<form action="{{ route('experiences.update', $experience) }}" method="POST"
    class="mt-12 max-w-md border-t-[3px] border-double border-lab-ink pt-6">
    @csrf
    @method('PUT')

    @include('experiences.form')

    <div class="mt-8 flex items-center gap-6">
        <button type="submit" class="h-11 bg-lab-ink px-5 text-sm font-medium text-lab-surface hover:bg-lab-accent">
            Simpan
        </button>
        <a href="{{ route('experiences.index') }}" class="text-sm text-lab-muted hover:text-lab-ink">Batal</a>
    </div>
</form>

@endsection
