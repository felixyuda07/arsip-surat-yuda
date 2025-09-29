<?php

namespace App\Http\Controllers;

use App\Models\KategoriSurat;
use Illuminate\Http\Request;

class KategoriSuratController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $query = KategoriSurat::query()->orderBy('id');
        if ($q) $query->where('nama', 'like', "%{$q}%");
        $kategoris = $query->paginate(10)->withQueryString();
        return view('kategori.index', compact('kategoris', 'q'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        KategoriSurat::create($request->only(['nama', 'keterangan']));
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil disimpan');
    }

    public function edit(KategoriSurat $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriSurat $kategori)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $kategori->update($request->only(['nama', 'keterangan']));
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy($id)
    {
        $kategori = KategoriSurat::findOrFail($id);
        $kategori->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dihapus'
        ]);
    }
}
