@extends('dashboard.admin.admin')

@section('content')
    <h1>{{ isset($barang_detail) ? 'Edit Barang' : 'Tambah Barang' }}</h1>
    <hr>

    <form action="{{ isset($barang_detail) ? route('admin.barang.update', ['id' => $barang_detail->id_barang]) : route('admin.barang.store') }}" method="post">
        @csrf
        @if (isset($barang_detail))
            @method('put')
        @endif

        <div class="mb-3">
            <label for="nama_barang" class="form-label">Nama Barang</label>
            <input type="text" class="form-control" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang_detail->nama_barang ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" class="form-control" id="stok" name="stok" value="{{ old('stok', $barang_detail->stok ?? '') }}" required>
        </div>
        <div class="action">
            <button type="submit" class="btn btn-primary">{{ isset($barang_detail) ? 'Perbarui' : 'Simpan' }}</button>
            <a href="{{ route('admin.barang.index') }}" class="btn btn-danger">Kembali</a>
        </div>
    </form>
@endsection
