@extends('layouts.lab')

@section('title', 'Pesan Masuk')

@section('content')

{{-- ================= JUDUL ================= --}}
<header class="max-w-2xl">
    <p class="text-sm text-lab-muted">Khusus user yang login</p>
    <h1 class="mt-3 text-5xl font-semibold leading-[1.05] tracking-[-0.03em] text-balance">
        Pesan masuk
    </h1>
    <p class="mt-6 text-base leading-relaxed text-lab-muted">
        Pesan dari form
        <a href="{{ route('contact') }}" class="text-lab-ink underline decoration-lab-accent decoration-2 underline-offset-4">Kontak</a>,
        terbaru di atas. Membuka pesan otomatis menandainya sudah dibaca.
    </p>
</header>

{{-- ================= DAFTAR PESAN ================= --}}
<section class="mt-16" aria-label="Daftar pesan">
    <p class="text-xs text-lab-muted">{{ $contacts->total() }} pesan</p>

    <ul class="mt-3 border-t-[3px] border-double border-lab-ink">
        @forelse ($contacts as $contact)
        <li class="border-b border-lab-line py-4">
            <div class="flex items-baseline justify-between gap-4">
                <a href="{{ route('contacts.show', $contact) }}"
                    class="min-w-0 truncate text-base underline-offset-4 hover:underline hover:decoration-lab-accent hover:decoration-2 {{ $contact->is_read ? '' : 'font-semibold' }}">
                    {{ $contact->subject ?: '(tanpa subjek)' }}
                </a>

                {{-- Titik terisi = belum dibaca, titik kosong = sudah dibaca. Selalu disertai teks. --}}
                <span class="inline-flex shrink-0 items-center gap-1.5 text-xs {{ $contact->is_read ? 'text-lab-muted' : 'text-lab-ink' }}">
                    <span aria-hidden="true"
                        class="size-2 rounded-full {{ $contact->is_read ? 'border border-lab-muted' : 'bg-lab-accent' }}"></span>
                    {{ $contact->is_read ? 'Sudah dibaca' : 'Belum dibaca' }}
                </span>
            </div>

            <p class="mt-1 flex flex-wrap gap-x-2 text-xs text-lab-muted">
                <span class="text-lab-ink">{{ $contact->name }}</span>
                <span class="break-all">{{ $contact->email }}</span>
                <span aria-hidden="true">&middot;</span>
                <time datetime="{{ $contact->created_at->toIso8601String() }}">{{ $contact->created_at->format('d M Y, H:i') }}</time>
            </p>
        </li>
        @empty
        <li class="border-b border-lab-line py-6 text-sm text-lab-muted">Belum ada pesan.</li>
        @endforelse
    </ul>

    <div class="mt-12">
        {{ $contacts->links('vendor.pagination.lab') }}
    </div>
</section>

@endsection
