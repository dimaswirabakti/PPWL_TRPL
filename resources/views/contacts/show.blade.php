@extends('layouts.lab')

@section('title', 'Pesan dari ' . $contact->name)

@section('content')

<a href="{{ route('contacts.index') }}" class="text-sm text-lab-muted transition hover:text-lab-ink">&larr; Semua pesan</a>

<header class="mt-8 max-w-2xl">
    <p class="inline-flex items-center gap-1.5 text-sm text-lab-muted">
        <span aria-hidden="true" class="size-2 rounded-full border border-lab-muted"></span>
        Sudah dibaca
    </p>
    <h1 class="mt-3 text-4xl font-semibold leading-[1.1] tracking-[-0.03em] text-balance break-words">
        {{ $contact->subject ?: '(tanpa subjek)' }}
    </h1>
</header>

<dl class="mt-12 grid max-w-2xl grid-cols-[5rem_minmax(0,1fr)] gap-x-6 gap-y-3 border-t-[3px] border-double border-lab-ink pt-6 text-sm">
    <dt class="text-lab-muted">Dari</dt>
    <dd class="break-words">{{ $contact->name }}</dd>

    <dt class="text-lab-muted">Email</dt>
    <dd class="break-all">
        <a href="mailto:{{ $contact->email }}" class="underline decoration-lab-accent decoration-2 underline-offset-4">{{ $contact->email }}</a>
    </dd>

    <dt class="text-lab-muted">Dikirim</dt>
    <dd>
        <time datetime="{{ $contact->created_at->toIso8601String() }}">{{ $contact->created_at->format('d M Y, H:i') }}</time>
    </dd>
</dl>

{{-- Isi pesan di-escape dengan e() lebih dulu, baru baris baru diubah menjadi <br>. --}}
<div class="mt-8 max-w-2xl border-t border-lab-line pt-6 text-base leading-relaxed break-words">
    {!! nl2br(e($contact->message)) !!}
</div>

@endsection
