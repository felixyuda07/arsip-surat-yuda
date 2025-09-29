@extends('layouts.app')
@section('content')
    <h2>Kategori Surat &gt;&gt; Tambah</h2>

    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Kategori</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
            @error('nama')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="5">{{ old('keterangan') }}</textarea>
        </div>

        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">&laquo; Kembali</a>
        <button class="btn btn-primary">Simpan</button>
    </form>
@endsection
