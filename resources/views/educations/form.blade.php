{{-- Pertemuan 13: dipakai bersama oleh create dan edit. $education null saat create. --}}
@php
$education = $education ?? null;
$fieldClass = fn (string $field): string => 'mt-2 block h-11 w-full min-w-0 border bg-lab-surface px-3 text-base outline-none focus:border-lab-ink '
    .($errors->has($field) ? 'border-lab-accent' : 'border-lab-rule');
@endphp

<div class="space-y-6">
    <div>
        <label for="institution" class="block text-sm font-medium">Institusi</label>
        <input type="text" id="institution" name="institution" maxlength="150" required
            value="{{ old('institution', $education?->institution) }}" class="{{ $fieldClass('institution') }}">
        @error('institution')
        <p class="mt-2 text-sm text-lab-accent">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-[8rem_minmax(0,1fr)]">
        <div class="min-w-0">
            <label for="degree" class="block text-sm font-medium">Jenjang</label>
            <input type="text" id="degree" name="degree" maxlength="50" required placeholder="D4"
                value="{{ old('degree', $education?->degree) }}" class="{{ $fieldClass('degree') }}">
            @error('degree')
            <p class="mt-2 text-sm text-lab-accent">{{ $message }}</p>
            @enderror
        </div>

        <div class="min-w-0">
            <label for="major" class="block text-sm font-medium">Jurusan <span class="font-normal text-lab-muted">(opsional)</span></label>
            <input type="text" id="major" name="major" maxlength="150"
                value="{{ old('major', $education?->major) }}" class="{{ $fieldClass('major') }}">
            @error('major')
            <p class="mt-2 text-sm text-lab-accent">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <div class="min-w-0">
            <label for="start_year" class="block text-sm font-medium">Tahun mulai</label>
            <input type="number" id="start_year" name="start_year" required inputmode="numeric"
                value="{{ old('start_year', $education?->start_year) }}" class="{{ $fieldClass('start_year') }}">
            @error('start_year')
            <p class="mt-2 text-sm text-lab-accent">{{ $message }}</p>
            @enderror
        </div>

        <div class="min-w-0">
            <label for="end_year" class="block text-sm font-medium">Tahun selesai <span class="font-normal text-lab-muted">(opsional)</span></label>
            <input type="number" id="end_year" name="end_year" inputmode="numeric"
                value="{{ old('end_year', $education?->end_year) }}" class="{{ $fieldClass('end_year') }}">
            <p class="mt-2 text-xs text-lab-muted">Kosongkan jika masih berjalan.</p>
            @error('end_year')
            <p class="mt-2 text-sm text-lab-accent">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>
