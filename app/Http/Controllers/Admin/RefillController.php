<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRefillRequest;
use App\Http\Requests\UpdateRefillRequest;
use App\Models\FragranceNote;
use App\Models\Refill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RefillController extends Controller
{
    public function index(Request $request): View
    {
        $refills = Refill::query()
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%' . $request->string('search') . '%'))
            ->when($request->filled('note'), fn ($q) => $q->whereHas('fragranceNotes', fn ($nq) => $nq->where('fragrance_notes.id', $request->input('note'))))
            ->ordered()
            ->withCount('orders')
            ->with('fragranceNotes')
            ->paginate(15)
            ->withQueryString();

        $allNotes = FragranceNote::orderBy('name')->get();

        return view('admin.refills.index', compact('refills', 'allNotes'));
    }

    public function create(): View
    {
        $fragranceNotes = FragranceNote::orderBy('name')->get();

        return view('admin.refills.create', compact('fragranceNotes'));
    }

    public function store(StoreRefillRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['fragrance_notes'], $data['fragrance_note_positions']);

        $refill = Refill::create($data);
        $refill->fragranceNotes()->sync($this->noteSyncData($request));

        return redirect()->route('admin.refills.index')->with('status', 'Refill fragrance added.');
    }

    public function edit(Refill $refill): View
    {
        $fragranceNotes = FragranceNote::orderBy('name')->get();
        $refill->load('fragranceNotes');

        return view('admin.refills.edit', compact('refill', 'fragranceNotes'));
    }

    public function update(UpdateRefillRequest $request, Refill $refill): RedirectResponse
    {
        $data = $request->validated();
        unset($data['fragrance_notes'], $data['fragrance_note_positions']);

        $refill->update($data);
        $refill->fragranceNotes()->sync($this->noteSyncData($request));

        return redirect()->route('admin.refills.index')->with('status', 'Refill fragrance updated.');
    }

    public function destroy(Refill $refill): RedirectResponse
    {
        $refill->delete();

        return redirect()->route('admin.refills.index')->with('status', 'Refill fragrance deleted.');
    }

    /**
     * Build the sync() payload pairing each selected fragrance note with its
     * chosen olfactive position (top/heart/base), defaulting to 'heart'.
     */
    private function noteSyncData(Request $request): array
    {
        $noteIds = $request->input('fragrance_notes', []);
        $positions = $request->input('fragrance_note_positions', []);

        return collect($noteIds)->mapWithKeys(fn ($id) => [
            $id => ['position' => $positions[$id] ?? 'heart'],
        ])->all();
    }
}
