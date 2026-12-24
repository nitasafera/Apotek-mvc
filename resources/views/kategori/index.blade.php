@extends('layout.app')
@section('content')

<div class="container mt-4">
    <h2 class="text-center">Kategori Obat</h2>

    <a href="{{ route('kategori.create') }}" class="btn btn-success mb-3">Tambah Kategori</a>

    <table class="table table-responsive">
        <thead>
            <tr>
                <th>NO</th>
                <th>Nama Kategori</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach ($kategori as $kategori)
            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ $kategori->nama_kategori }}</td>
                <td>{{ $kategori->keterangan }}</td>
                <td>
                    <a href="{{ route('kategori.edit', $kategori->id_kategori) }}" class="btn btn-primary">Edit</a>

                    <form action="{{ route('kategori.destroy', $kategori->id_kategori) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection