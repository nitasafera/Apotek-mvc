@extends('layout.app')
@section('content')

<h2 class="text-center my-5">Tambah Kategori</h2>

<div class="card card-xl border-0 shadow-sm rounded-4 mt-5">
    <div class="card-body border-shadow">
        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nama_kategori" class="form-label">Nama Kategori</label>
                <input type="text" name="nama_kategori" id="nama_kategori"
                    class="form-control" value="{{ old('nama_kategori') }}" required>
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea name="keterangan" id="keterangan"
                    class="form-control" rows="3">{{ old('keterangan') }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@endsection