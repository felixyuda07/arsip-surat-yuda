@extends('layouts.app')

@section('content')
    <h2>Arsip Surat</h2>
    <p>Berikut ini adalah surat-surat yang telah terbit dan diarsipkan. Klik "Lihat" pada kolom aksi untuk menampilkan
        surat.</p>

    <form method="GET" action="{{ route('surat.index') }}" class="row g-2 align-items-center mb-3">
        <div class="col-auto">
            <label for="search" class="col-form-label">Cari surat:</label>
        </div>
        <div class="col">
            <input type="text" name="q" id="search" class="form-control" placeholder="search"
                value="{{ $q ?? '' }}">
        </div>
        <div class="col-auto">
            <button class="btn btn-primary">Cari!</button>
        </div>
    </form>

    <a href="{{ route('surat.create') }}" class="btn btn-success mb-3">Arsipkan Surat..</a>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Nomor Surat</th>
                <th>Kategori</th>
                <th>Judul</th>
                <th>Waktu Pengarsipan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($surats as $s)
                <tr id="row-{{ $s->id }}">
                    <td>{{ $s->nomor_surat }}</td>
                    <td>{{ $s->kategori->nama ?? '-' }}</td>
                    <td>{{ $s->judul }}</td>
                    <td>{{ $s->waktu_unggah }}</td>
                    <td>
                        <button class="btn btn-danger btn-sm btn-hapus" data-id="{{ $s->id }}">Hapus</button>
                        <a href="{{ route('surat.download', $s) }}" class="btn btn-warning btn-sm">Unduh</a>
                        <a href="{{ route('surat.show', $s) }}" class="btn btn-primary btn-sm">Lihat &raquo;</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $surats->links() }}
@endsection

@push('scripts')
    <script>
        $(document).on('click', '.btn-hapus', function() {
            let id = $(this).data('id');

            Swal.fire({
                title: 'Apakah kamu yakin?',
                text: "Surat akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/surat/' + id,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#row-' + id).remove();

                                Swal.fire(
                                    'Terhapus!',
                                    response.message,
                                    'success'
                                )
                            } else {
                                Swal.fire(
                                    'Gagal!',
                                    'Terjadi kesalahan saat menghapus data.',
                                    'error'
                                )
                            }
                        },
                        error: function() {
                            Swal.fire(
                                'Error!',
                                'Tidak dapat terhubung ke server.',
                                'error'
                            )
                        }
                    });
                }
            })
        });
    </script>
@endpush
