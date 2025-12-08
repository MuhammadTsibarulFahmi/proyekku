@extends('app')
@section('title','Detail Alat Kesehatan')

@section('content')
    <div class="container mt-4">
        <h3>Detail Alat Kesehatan</h3>

        <div class="card">
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 200px">Nama Alat</th>
                        <td>{{ $alatkesehatan->nama_alat }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $alatkesehatan->kategori }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah</th>
                        <td>{{ $alatkesehatan->jumlah }}</td>
                    </tr>
                    <tr>
                        <th>Kondisi</th>
                        <td>{{ $alatkesehatan->kondisi }}</td>
                    </tr>
                    <tr>
                        <th>Serial Number</th>
                        <td>{{ $alatkesehatan->serial_number }}</td>
                    </tr>
                    <tr>
                        <th>Tahun Produksi</th>
                        <td>{{ $alatkesehatan->tahun_produksi }}</td>
                    </tr>
                    <tr>
                        <th>Merek</th>
                        <td>{{ $alatkesehatan->merek }}</td>
                    </tr>
                </table>

                <a href="{{ route('alatkesehatan.edit', $alatkesehatan) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('alatkesehatan.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
@endsection
