{{-- Pertemuan 13: dipakai bersama oleh create dan edit. $experience null saat create. --}}
@php
$experience = $experience ?? null;
$fieldClass = fn (string $field): string => 'mt-2 block h-11 w-full min-w-0 border bg-lab-surface px-3 text-base outline-none focus:border-lab-ink '
    .($errors->has($field) ? 'border-lab-accent' : 'border-lab-rule');
@endphp

<div class="space-y-6">
    <div>
        <label for="position" class="block text-sm font-medium">Posisi</label>
        <input type="text" id="position" name="position" maxlength="150" required
            value="{{ old('position', $experience?->position) }}" class="{{ $fieldClass('position') }}">
        @error('position')
        <p class="mt-2 text-sm text-lab-accent">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="company" class="block text-sm font-medium">Perusahaan atau organisasi</label>
        <input type="text" id="company" name="company" maxlength="150" required
            value="{{ old('company', $experience?->company) }}" class="{{ $fieldClass('company') }}">
        @error('company')
        <p class="mt-2 text-sm text-lab-accent">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <div class="min-w-0">
            <label for="start_date" class="block text-sm font-medium">Tanggal mulai</label>
            <input type="date" id="start_date" name="start_date" required
                value="{{ old('start_date', $experience?->start_date?->format('Y-m-d')) }}" class="{{ $fieldClass('start_date') }}">
            @error('start_date')
            <p class="mt-2 text-sm text-lab-accent">{{ $message }}</p>
            @enderror
        </div>

        <div class="min-w-0">
            <label for="end_date" class="block text-sm font-medium">Tanggal selesai <span class="font-normal text-lab-muted">(opsional)</span></label>
            <input type="date" id="end_date" name="end_date"
                value="{{ old('end_date', $experience?->end_date?->format('Y-m-d')) }}" class="{{ $fieldClass('end_date') }}">
            <p class="mt-2 text-xs text-lab-muted">Kosongkan jika masih berjalan.</p>
            @error('end_date')
            <p class="mt-2 text-sm text-lab-accent">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium">Deskripsi <span class="font-normal text-lab-muted">(opsional)</span></label>
        <textarea id="description" name="description" rows="5" maxlength="1000"
            class="mt-2 block w-full min-w-0 border bg-lab-surface px-3 py-2 text-base leading-relaxed outline-none focus:border-lab-ink {{ $errors->has('description') ? 'border-lab-accent' : 'border-lab-rule' }}">{{ old('description', $experience?->description) }}</textarea>
        @error('description')
        <p class="mt-2 text-sm text-lab-accent">{{ $message }}</p>
        @enderror
    </div>
</div>
