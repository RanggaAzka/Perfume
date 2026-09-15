@extends('layouts.admin')

@section('title', 'Fragrance Notes')

@section('content')
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama fragrance note..."
                   class="border border-[#111111]/20 bg-white px-3.5 py-2.5 text-xs text-[#111111] focus:border-[#111111] focus:outline-none transition min-w-[220px]">
            <select name="usage" onchange="this.form.submit()" class="border border-[#111111]/20 bg-white px-3.5 py-2.5 text-xs text-[#111111] focus:border-[#111111] focus:outline-none transition cursor-pointer">
                <option value="">Semua Penggunaan</option>
                <option value="products" @selected(request('usage') === 'products')>Digunakan pada Produk</option>
                <option value="refills" @selected(request('usage') === 'refills')>Digunakan pada Refill</option>
                <option value="both" @selected(request('usage') === 'both')>Produk &amp; Refill</option>
                <option value="unused" @selected(request('usage') === 'unused')>Belum Digunakan</option>
            </select>
            <button type="submit" class="bg-[#111111] text-white hover:bg-[#b79a5a] px-4 py-2.5 text-xs uppercase tracking-widest transition">
                Cari
            </button>
            @if (request('search') || request('usage'))
                <a href="{{ route('admin.fragrance-notes.index') }}" class="text-xs text-[#111111]/50 hover:text-[#111111] underline">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.fragrance-notes.create') }}"
           class="inline-flex items-center gap-2 bg-[#111111] text-white hover:bg-[#b79a5a] px-5 py-2.5 text-xs uppercase tracking-widest transition shadow-sm">
            <span>+ Tambah Note Baru</span>
        </a>
    </div>

    <div class="mt-6 overflow-x-auto border border-[#111111]/10 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-[#111111]/10 text-sm">
            <thead>
                <tr class="bg-[#f7f7f5] text-left text-[11px] uppercase tracking-widest text-[#111111]/50 font-medium">
                    <th class="px-6 py-4">Nama Fragrance Note</th>
                    <th class="px-6 py-4">Digunakan Pada</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#111111]/10 font-sans">
                @forelse ($notes as $note)
                    <tr class="hover:bg-[#f7f7f5]/60 transition">
                        <td class="px-6 py-4 font-serif text-lg text-[#111111] font-normal">{{ $note->name }}</td>
                        <td class="px-6 py-4 text-xs text-[#111111]/70 font-medium">
                            <span class="inline-flex items-center gap-1.5 rounded bg-[#f7f7f5] border border-[#111111]/10 px-2.5 py-1 text-xs text-[#111111]">
                                <span>{{ $note->products_count }} produk</span>
                                <span class="text-[#111111]/30">·</span>
                                <span class="text-[#b79a5a] font-semibold">{{ $note->refills_count }} refill</span>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-3 text-xs uppercase tracking-wider">
                                <a href="{{ route('admin.fragrance-notes.edit', $note) }}" class="text-[#b79a5a] hover:text-[#111111] font-medium transition">Edit</a>
                                <span class="text-[#111111]/20">·</span>
                                <form method="POST" action="{{ route('admin.fragrance-notes.destroy', $note) }}"
                                      onsubmit="return confirm('Hapus note {{ $note->name }}?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 transition">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-12 text-center text-xs text-[#111111]/50 font-light">Belum ada fragrance note yang ditambahkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $notes->links() }}</div>
@endsection
