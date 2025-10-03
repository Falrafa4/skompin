@extends('dashboard.admin.admin')

@section('content')
    <h1>Data Barang</h1>
    <hr>
    <p>Berisi kumpulan data barang yang siap untuk dipinjam oleh siswa</p>

    <a href="barang/kelola/" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        Tambah Barang
    </a>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
            <ul>
                @foreach ($errors->all() as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <table class="table align-middle table-bordered table-hover table-responsive mt-4">
        <tr class="text-center table-secondary">
            <th style="width: 10%">ID Barang</th>
            <th>Nama Barang</th>
            <th>Stok</th>
            <th style="width: 15%">Aksi</th>
        </tr>

        @if ($barang->isEmpty())
            <tr>
                <td colspan="6" class="text-center"><p class="text-body-secondary fst-italic mt-3">Belum ada data.</p></td>
            </tr>
        @endif

        @foreach ($barang as $item)
            <tr>
                <td class="text-center">{{ $item->id_barang }}</td>
                <td>{{ $item->nama_barang }}</td>
                <td>{{ $item->stok }}</td>
                <td class="text-center">
                    <a href="{{ route('admin.barang.edit', ['id' => $item->id_barang]) }}" class="btn btn-success">
                        <i class="fas fa-pen"></i>
                    </a>
                    <form action="{{ route('admin.barang.delete', ['id' => $item->id_barang]) }}" class="d-inline" onclick="return confirm('Apakah Anda yakin ingin menghapus data barang ini?')" method="post">
                        @csrf
                        @method('delete')
                        <button class="btn btn-danger">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
