@extends('dashboard.admin.admin')

@section('content')
    <h1>Data Peminjaman</h1>
    <hr>
    <p>Berisi kumpulan peminjaman barang yang dilakukan oleh siswa.</p>

    <a href="{{ route('admin.peminjaman.kelola') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        Tambah Barang
    </a>

    <table class="table align-middle table-bordered table-hover table-responsive mt-4">
        <tr class="text-center table-secondary">
            <th style="width: 10%">ID Peminjaman</th>
            <th>Nama Siswa</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Status</th>
            <th style="width: 15%">Aksi</th>
        </tr>

        @if ($peminjaman->isEmpty())
            <tr>
                <td colspan="8" class="text-center"><p class="text-body-secondary fst-italic mt-3">Belum ada data.</p></td>
            </tr>
        @endif

        @foreach ($peminjaman as $item)
            <tr>
                <td class="text-center">{{ $item->id_peminjaman }}</td>
                <td>{{ $item->nama_siswa }}</td>
                <td>{{ $item->nama_barang }}</td>
                <td>{{ $item->jumlah }}</td>
                <td>{{ $item->tgl_pinjam }}</td>
                <td>{{ $item->tgl_kembali == null ? '-' : $item->tgl_kembali }}</td>
                <td>{{ $item->status }}</td>
                <td class="text-center">
                    <a href="{{ route('admin.peminjaman.edit', ['id' => $item->id_peminjaman]) }}" class="btn btn-success">
                        <i class="fas fa-pen"></i>
                    </a>
                    <form action="{{ route('admin.peminjaman.delete', ['id' => $item->id_peminjaman]) }}" class="d-inline" onclick="return confirm('Apakah Anda yakin ingin menghapus data barang ini?')" method="post">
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