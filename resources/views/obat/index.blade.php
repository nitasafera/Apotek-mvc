@extends('layout.app')
@section('content')

<div class="container mt-4">
    <h2 class="text-center">Daftar Obat</h2>

    <a href="{{ route('obat.create') }}" class="btn btn-success mb-3">
        Tambah Obat
    </a>

    <table class="table table-responsive">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Obat</th>
                <th>Nama Obat</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @php $no = 1; @endphp

            @forelse ($obats as $obat)
            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ $obat->kode_obat }}</td>
                <td>{{ $obat->nama_obat }}</td>
                <td>{{ $obat->kategori->nama_kategori ?? '-' }}</td>
                <td>Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                <td>{{ $obat->stok }}</td>
                <td>
                    <a href="{{ route('obat.edit', $obat->id_obat) }}"
                       class="btn btn-primary">Edit</a>

                    <form action="{{ route('obat.destroy', $obat->id_obat) }}"
                          method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger"
                            onclick="return confirm('Yakin ingin menghapus obat ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">
                    Belum ada data obat.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection