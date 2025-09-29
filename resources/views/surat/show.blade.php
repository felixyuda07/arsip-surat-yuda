@extends('layouts.app')
@section('content')
    <h2>Arsip Surat &gt;&gt; Lihat</h2>

    <p>
        Nomor: {{ $surat->nomor_surat ?? '-' }} <br>
        Kategori: {{ $surat->kategori->nama ?? '-' }} <br>
        Judul: {{ $surat->judul }} <br>
        Waktu Unggah: {{ $surat->waktu_unggah }}
    </p>

    <div style="height:600px; background:#fff; border:1px solid #ddd;">
        @if (Storage::disk('public')->exists($surat->file_path))
            <iframe src="{{ asset('storage/' . $surat->file_path) }}" style="width:100%; height:100%" frameborder="0"></iframe>
        @else
            <div class="p-4">File tidak ditemukan.</div>
        @endif

    </div>

    <div class="mt-3">
        <a href="{{ route('surat.index') }}" class="btn btn-secondary">&laquo; Kembali</a>
        <a href="{{ route('surat.download', $surat) }}" class="btn btn-warning">Unduh</a>
        <a href="{{ route('surat.edit', $surat) }}" class="btn btn-info">Edit/Ganti File</a>
    </div>
@endsection
