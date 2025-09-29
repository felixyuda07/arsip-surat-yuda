@extends('layouts.app')

@section('content')
    <h2>Arsip Surat &gt;&gt; Unggah</h2>
    <p>Unggah surat yang telah terbit pada form ini untuk diarsipkan. <strong>Gunakan file berformat PDF</strong>.</p>

    <form action="{{ route('surat.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Nomor Surat</label>
            <input type="text" name="nomor_surat" class="form-control" value="{{ old('nomor_surat') }}">
            @error('nomor_surat')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori_id" class="form-select">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama }}
                    </option>
                @endforeach
            </select>
            @error('kategori_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
            @error('judul')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label>File Surat (PDF)</label>
            <input type="file" name="file_surat" accept="application/pdf" class="form-control" required>
            @error('file_surat')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <a href="{{ route('surat.index') }}" class="btn btn-secondary">&laquo; Kembali</a>
        <button class="btn btn-primary">Simpan</button>
    </form>
@endsection
