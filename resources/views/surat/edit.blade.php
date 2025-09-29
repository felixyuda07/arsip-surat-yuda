@extends('layouts.app')
@section('content')
    <h2>Edit Arsip Surat</h2>

    <form action="{{ route('surat.update', $surat) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nomor Surat</label>
            <input type="text" name="nomor_surat" class="form-control" value="{{ old('nomor_surat', $surat->nomor_surat) }}">
        </div>
        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori_id" class="form-select" required>
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}"
                        {{ old('kategori_id', $surat->kategori_id) == $k->id ? 'selected' : '' }}>
                        {{ $k->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $surat->judul) }}" required>
        </div>
        <div class="mb-3">
            <label>Ganti File Surat (PDF) - optional</label>
            <input type="file" name="file_surat" accept="application/pdf" class="form-control">
            <small>File saat ini: {{ $surat->file_path }}</small>
        </div>

        <a href="{{ route('surat.index') }}" class="btn btn-secondary">&laquo; Kembali</a>
        <button class="btn btn-primary">Simpan</button>
    </form>
@endsection
