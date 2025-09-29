<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\KategoriSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SuratController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $query = Surat::with('kategori')->orderByDesc('created_at');

        if ($q) {
            $query->where('judul', 'like', "%{$q}%");
        }

        $surats = $query->paginate(10)->withQueryString();
        return view('surat.index', compact('surats', 'q'));
    }

    public function create()
    {
        $kategoris = KategoriSurat::orderBy('nama')->get();
        return view('surat.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_surat' => 'nullable|string|max:150',
            'kategori_id' => 'required|exists:kategori_surat,id',
            'judul' => 'required|string|max:255',
            'file_surat' => 'required|file|mimes:pdf|max:20480', // max 20MB
        ], [
            'file_surat.mimes' => 'File harus berformat PDF.',
        ]);

        $file = $request->file('file_surat');
        $filename = date('YmdHis') . '_' . Str::slug($request->judul) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('surats', $filename, 'public');

        $surat = Surat::create([
            'nomor_surat' => $request->nomor_surat,
            'kategori_id' => $request->kategori_id,
            'judul' => $request->judul,
            'file_path' => 'surats/' . $filename,
            'waktu_unggah' => now(),
        ]);

        return redirect()->route('surat.index')->with('success', 'Data berhasil disimpan');
    }

    public function show(Surat $surat)
    {
        $surat->load('kategori');
        return view('surat.show', compact('surat'));
    }

    public function edit(Surat $surat)
    {
        $kategoris = KategoriSurat::orderBy('nama')->get();
        return view('surat.edit', compact('surat', 'kategoris'));
    }

    public function update(Request $request, Surat $surat)
    {
        $request->validate([
            'nomor_surat' => 'nullable|string|max:150',
            'kategori_id' => 'required|exists:kategori_surat,id',
            'judul' => 'required|string|max:255',
            'file_surat' => 'nullable|file|mimes:pdf|max:20480',
        ]);

        if ($request->hasFile('file_surat')) {
            // hapus file lama
            if ($surat->file_path && Storage::disk('public')->exists($surat->file_path)) {
                Storage::disk('public')->delete($surat->file_path);
            }

            $file = $request->file('file_surat');
            $filename = date('YmdHis') . '_' . Str::slug($request->judul) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/surats', $filename);
            $surat->file_path = 'surats/' . $filename;
        }

        $surat->nomor_surat = $request->nomor_surat;
        $surat->kategori_id = $request->kategori_id;
        $surat->judul = $request->judul;
        $surat->save();

        return redirect()->route('surat.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Surat $surat)
    {
        // hapus file fisik
        if ($surat->file_path && Storage::disk('public')->exists($surat->file_path)) {
            Storage::disk('public')->delete($surat->file_path);
        }
        $surat->delete();
        return response()->json([
            'success' => true,
            'message' => 'Surat berhasil dihapus'
        ]);
    }

    public function download(Surat $surat)
    {
        $filepath = storage_path('app/public/' . $surat->file_path);
        if (!file_exists($filepath)) {
            return back()->with('error', 'File tidak ditemukan');
        }
        return response()->download($filepath, basename($surat->file_path));
    }
}
