@extends('layouts.lab')

@section('title', 'Kontak')

@section('content')

{{-- ================= JUDUL ================= --}}
<header class="max-w-2xl">
    <p class="text-sm text-lab-muted">Kontak</p>
    <h1 class="mt-3 text-5xl font-semibold leading-[1.05] tracking-[-0.03em] text-balance">
        Kirim pesan
    </h1>
    <p class="mt-6 text-base leading-relaxed text-lab-muted">
        Pesan disimpan ke database dan dibaca lewat halaman admin.
        Form ini dibatasi 3 kiriman per menit agar tidak dipakai untuk spam.
    </p>
</header>

<div class="mt-10 max-w-xl">
    @include('partials.flash')
</div>

{{-- ================= FORM ================= --}}
@php
$fieldClass = 'mt-2 block w-full border bg-lab-surface px-3 text-base outline-none focus:border-lab-ink';
@endphp

<form action="{{ route('contact.store') }}" method="POST" novalidate
    class="mt-6 max-w-xl space-y-6 border-t-[3px] border-double border-lab-ink pt-6">
    @csrf

    <div>
        <label for="name" class="block text-sm font-medium">Nama</label>
        <input type="text" id="name" name="name" maxlength="100" required autocomplete="name"
            value="{{ old('name') }}"
            class="{{ $fieldClass }} h-11 {{ $errors->has('name') ? 'border-lab-accent' : 'border-lab-rule' }}">
        @error('name')
        <p class="mt-2 text-sm text-lab-accent">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-medium">Email</label>
        <input type="email" id="email" name="email" maxlength="100" required autocomplete="email"
            value="{{ old('email') }}"
            class="{{ $fieldClass }} h-11 {{ $errors->has('email') ? 'border-lab-accent' : 'border-lab-rule' }}">
        @error('email')
        <p class="mt-2 text-sm text-lab-accent">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="subject" class="block text-sm font-medium">
            Subjek <span class="font-normal text-lab-muted">(opsional)</span>
        </label>
        <input type="text" id="subject" name="subject" maxlength="200"
            value="{{ old('subject') }}"
            class="{{ $fieldClass }} h-11 {{ $errors->has('subject') ? 'border-lab-accent' : 'border-lab-rule' }}">
        @error('subject')
        <p class="mt-2 text-sm text-lab-accent">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="message" class="block text-sm font-medium">Pesan</label>
        <textarea id="message" name="message" rows="6" minlength="10" maxlength="2000" required
            aria-describedby="message-hint"
            class="{{ $fieldClass }} py-2 {{ $errors->has('message') ? 'border-lab-accent' : 'border-lab-rule' }}">{{ old('message') }}</textarea>
        <p id="message-hint" class="mt-2 text-xs text-lab-muted">10 sampai 2000 karakter.</p>
        @error('message')
        <p class="mt-2 text-sm text-lab-accent">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="h-11 bg-lab-ink px-5 text-sm font-medium text-lab-surface hover:bg-lab-accent">
        Kirim pesan
    </button>
</form>

@endsection
