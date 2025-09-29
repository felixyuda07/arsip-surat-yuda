@extends('layouts.app')
@section('content')
    <h2>Kategori Surat</h2>
    <p>Berikut ini adalah kategori yang bisa digunakan untuk melabeli surat.</p>

    <form method="GET" action="{{ route('kategori.index') }}" class="row g-2 align-items-center mb-3">
        <div class="col-auto"><label>Cari kategori:</label></div>
        <div class="col"><input type="text" name="q" class="form-control" value="{{ $q ?? '' }}"
                placeholder="search"></div>
        <div class="col-auto"><button class="btn btn-primary">Cari!</button></div>
    </form>

    <a href="{{ route('kategori.create') }}" class="btn btn-success mb-3">[ + ] Tambah Kategori Baru...</a>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>ID Kategori</th>
                <th>Nama Kategori</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kategoris as $k)
                <tr id="row-{{ $k->id }}">
                    <td>{{ $k->id }}</td>
                    <td>{{ $k->nama }}</td>
                    <td>{{ $k->keterangan }}</td>
                    <td>
                        <button class="btn btn-danger btn-sm btn-hapus" data-id="{{ $k->id }}">Hapus</button>
                        <a href="{{ route('kategori.edit', $k->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $kategoris->links() }}
@endsection

@push('scripts')
    <script>
        $(document).on('click', '.btn-hapus', function() {
            let id = $(this).data('id');

            Swal.fire({
                title: 'Apakah kamu yakin?',
                text: "Data kategori akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/kategori/' + id,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                // Hapus row dari tabel tanpa reload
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
