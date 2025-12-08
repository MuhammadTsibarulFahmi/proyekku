@extends('app')
@section('title','Tambah Alat Kesehatan')

@section('content')
    <div class="container mt-4">
        <h3>Tambah Alat Kesehatan</h3>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form action="{{ route('alatkesehatan.store') }}" method="POST">
                    @include('alatkesehatan._form')
                    <div class="mt-3">
                        <a href="{{ route('alatkesehatan.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
