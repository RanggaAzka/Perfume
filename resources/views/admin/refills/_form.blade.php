@csrf
@if (isset($refill))
    @method('PUT')
@endif

<div class="max-w-xl border border-[#111111]/10 bg-white p-6 sm:p-8 shadow-sm space-y-6">
    <div>
        <label for="name" class="block text-xs uppercase tracking-widest text-[#111111]/50 font-medium">Nama Aroma Refill *</label>
        <input type="text" name="name" id="name" value="{{ old('name', $refill->name ?? '') }}" required
               placeholder="e.g. Santal Voyage"
               class="mt-1.5 w-full border border-[#111111]/20 bg-[#f7f7f5] px-4 py-3 text-xs text-[#111111] focus:border-[#111111] focus:bg-white focus:outline-none transition">
        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- Fragrance Notes Architecture --}}
    <div class="border-t border-[#111111]/10 pt-6">
        <span class="block text-xs uppercase tracking-widest text-[#111111]/50 font-medium">Fragrance Notes Architecture</span>
        <p class="mt-1 text-xs text-[#111111]/50 font-sans font-light">Centang note yang terkandung dalam aroma refill ini dan tentukan fase pergerakannya.</p>
        @php
            $selectedNotes = old('fragrance_notes', isset($refill) ? $refill->fragranceNotes->pluck('id')->all() : []);
            $notePositions = old('fragrance_note_positions', isset($refill)
                ? $refill->fragranceNotes->mapWithKeys(fn ($note) => [$note->id => $note->pivot->position])->all()
                : []);
        @endphp
        <div class="mt-4 grid gap-2.5 sm:grid-cols-2">
            @foreach ($fragranceNotes as $note)
                <div class="flex items-center justify-between border border-[#111111]/15 bg-[#f7f7f5] p-3 text-xs">
                    <label class="flex items-center gap-2.5 cursor-pointer select-none">
                        <input type="checkbox" name="fragrance_notes[]" value="{{ $note->id }}"
                               @checked(in_array($note->id, $selectedNotes)) class="rounded border-[#111111]/30 text-[#111111] focus:ring-[#111111]">
                        <span class="font-medium text-[#111111]">{{ $note->name }}</span>
                    </label>
                    <select name="fragrance_note_positions[{{ $note->id }}]" class="border border-[#111111]/20 bg-white px-2 py-1 text-[11px] text-[#111111] focus:border-[#111111] focus:outline-none">
                        @foreach (['top' => 'Top Note', 'heart' => 'Heart Note', 'base' => 'Base Note'] as $value => $label)
                            <option value="{{ $value }}" @selected(($notePositions[$note->id] ?? 'heart') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach
        </div>
    </div>

    <div class="pt-2 flex items-center gap-3">
        <button type="submit" class="flex-1 bg-[#111111] text-white py-3 text-xs font-medium uppercase tracking-widest transition hover:bg-[#b79a5a] shadow-sm">
            {{ isset($refill) ? 'Simpan Perubahan &rarr;' : 'Tambah Refill &rarr;' }}
        </button>
        <a href="{{ route('admin.refills.index') }}"
           class="border border-[#111111]/20 bg-white px-5 py-3 text-xs font-medium uppercase tracking-widest text-[#111111] transition hover:border-[#111111] hover:bg-[#f7f7f5]">
            Batal
        </a>
    </div>
</div>
