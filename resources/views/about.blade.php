@extends('layouts.app')
@section('content')
    <h2>About</h2>

    <div class="row mt-4">
        <div class="col-md-3 text-center">
            <img src="{{ asset('images/foto formal.jpg') }}" alt="Foto Profil" class="img-thumbnail"
                style="width:220px;height:220px;object-fit:cover">
        </div>
        <div class="col-md-9">
            <h5>Aplikasi ini dibuat oleh:</h5>
            <table class="table table-borderless">
                <tr>
                    <td><strong>Nama</strong></td>
                    <td>: Benedictus Felix Yuda Prasetiyo</td>
                </tr>
                <tr>
                    <td><strong>Prodi</strong></td>
                    <td>: D3-MI PSDKU Pamekasan</td>
                </tr>
                <tr>
                    <td><strong>NIM</strong></td>
                    <td>: 2231750005</td>
                </tr>
                <tr>
                    <td><strong>Tanggal</strong></td>
                    <td>: 20 September 2025</td>
                </tr>
            </table>
        </div>
    </div>
@endsection
