<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlaceController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->places()->latest();
        if ($request->filled('q')) $query->where('nama', 'ilike', '%'.$request->q.'%');
        if ($request->filled('kategori')) $query->where('kategori', $request->kategori);
        if ($request->filled('kota')) $query->where('kota', 'ilike', '%'.$request->kota.'%');
        $places = $query->paginate(9)->withQueryString();
        $stats = [
            'total' => $request->user()->places()->count(),
            'wisata' => $request->user()->places()->where('kategori', 'wisata')->count(),
            'kuliner' => $request->user()->places()->where('kategori', 'kuliner')->count(),
            'rating' => number_format((float) ($request->user()->places()->avg('rating') ?? 0), 1),
        ];
        return view('places.index', compact('places', 'stats'));
    }

    public function create() { return view('places.create'); }

    public function store(Request $request)
    {
        $request->user()->places()->create($this->validated($request));
        return redirect()->route('places.index')->with('success', 'Tempat berhasil ditambahkan.');
    }

    public function show(Request $request, Place $place)
    {
        $this->authorizeOwner($request, $place);
        return view('places.show', compact('place'));
    }

    public function edit(Request $request, Place $place)
    {
        $this->authorizeOwner($request, $place);
        return view('places.edit', compact('place'));
    }

    public function update(Request $request, Place $place)
    {
        $this->authorizeOwner($request, $place);
        $place->update($this->validated($request));
        return redirect()->route('places.index')->with('success', 'Data tempat berhasil diperbarui.');
    }

    public function destroy(Request $request, Place $place)
    {
        $this->authorizeOwner($request, $place);
        $place->delete();
        return redirect()->route('places.index')->with('success', 'Tempat berhasil dihapus.');
    }

    private function authorizeOwner(Request $request, Place $place): void
    {
        abort_unless($place->user_id === $request->user()->id, 403, 'Anda tidak memiliki akses ke data ini.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(['wisata', 'kuliner'])],
            'kota' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'foto_url' => ['nullable', 'url', 'max:2048'],
        ]);
    }
}
