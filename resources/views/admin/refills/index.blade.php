@extends('layouts.admin')

@section('title', 'Refill Collection')

@section('content')
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama refill aroma..."
                   class="border border-[#111111]/20 bg-white px-3.5 py-2.5 text-xs text-[#111111] focus:border-[#111111] focus:outline-none transition min-w-[220px]">
            <select name="note" onchange="this.form.submit()" class="border border-[#111111]/20 bg-white px-3.5 py-2.5 text-xs text-[#111111] focus:border-[#111111] focus:outline-none transition cursor-pointer">
                <option value="">Semua Fragrance Notes</option>
                @foreach ($allNotes as $note)
                    <option value="{{ $note->id }}" @selected(request('note') == $note->id)>Note: {{ $note->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-[#111111] text-white hover:bg-[#b79a5a] px-4 py-2.5 text-xs uppercase tracking-widest transition">
                Cari
            </button>
            @if (request('search') || request('note'))
                <a href="{{ route('admin.refills.index') }}" class="text-xs text-[#111111]/50 hover:text-[#111111] underline">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.refills.create') }}"
           class="inline-flex items-center gap-2 bg-[#111111] text-white hover:bg-[#b79a5a] px-5 py-2.5 text-xs uppercase tracking-widest transition shadow-sm">
            <span>+ Tambah Refill</span>
        </a>
    </div>

    <div class="mt-8 overflow-x-auto border border-[#111111]/10 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-[#111111]/10 text-sm">
            <thead>
                <tr class="bg-[#f7f7f5] text-left text-[11px] uppercase tracking-widest text-[#111111]/50 font-medium">
                    <th class="px-6 py-4">Nama Aroma Refill</th>
                    <th class="px-6 py-4">Fragrance Notes</th>
                    <th class="px-6 py-4">Total Permintaan / Order</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#111111]/10 font-sans">
                @forelse ($refills as $refill)
                    <tr class="hover:bg-[#f7f7f5]/60 transition">
                        <td class="px-6 py-4 font-serif text-lg text-[#111111] font-normal">{{ $refill->name }}</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1.5 max-w-sm">
                                @forelse ($refill->fragranceNotes as $note)
                                    <span class="inline-flex items-center px-2 py-0.5 text-[10px] uppercase tracking-wider font-sans bg-[#f7f7f5] border border-[#111111]/15 text-[#111111] rounded">
                                        {{ $note->name }}
                                        <span class="ml-1 text-[9px] text-[#b79a5a] font-semibold">({{ ucfirst($note->pivot->position) }})</span>
                                    </span>
                                @empty
                                    <span class="text-xs text-[#111111]/40 font-light italic">Belum ada notes</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-6 py-4 text-xs text-[#111111]/70 font-medium">
                            {{ $refill->orders_count }} pesanan
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-3 text-xs uppercase tracking-wider">
                                <a href="{{ route('admin.refills.edit', $refill) }}" class="text-[#b79a5a] hover:text-[#111111] font-medium transition">Edit</a>
                                <span class="text-[#111111]/20">·</span>
                                <form method="POST" action="{{ route('admin.refills.destroy', $refill) }}"
                                      onsubmit="return confirm('Hapus refill {{ $refill->name }}?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 transition">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-xs text-[#111111]/50 font-light">Tidak ada aroma refill yang terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $refills->links() }}</div>
@endsection
