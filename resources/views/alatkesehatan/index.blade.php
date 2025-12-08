@extends('app')
@section('title','Daftar Alat Kesehatan')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Daftar Alat Kesehatan</h3>
            <a href="{{ route('alatkesehatan.create') }}" class="btn btn-primary">Tambah Alat</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Serial Number</th>
                        <th>Tahun Produksi</th>
                        <th>Merek</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($alatkesehatans as $index => $a)
                        <tr>
                            <td>{{ $alatkesehatans->firstItem() + $index }}</td>
                            <td>{{ $a->nama_alat }}</td>
                            <td>{{ $a->kategori }}</td>
                            <td>{{ $a->jumlah }}</td>
                            <td>{{ $a->kondisi }}</td>
                            <td>{{ $a->serial_number }}</td>
                            <td>{{ $a->tahun_produksi }}</td>
                            <td>{{ $a->merek }}</td>

                            <td style="width: 220px;">
                                <a href="{{ route('alatkesehatan.show', $a) }}" class="btn btn-sm btn-info">Lihat</a>
                                <a href="{{ route('alatkesehatan.edit', $a) }}" class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('alatkesehatan.destroy', $a) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">Belum ada data alat kesehatan.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer">
                {{ $alatkesehatans->links() }}
            </div>
        </div>
    </div>
@endsection
