@extends('dashboard.admin.admin')

@section('content')
    <h1>{{ isset($peminjamanDetail) ? 'Edit Peminjaman' : 'Tambah Peminjaman' }}</h1>
    <hr>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
            <ul>
                @foreach ($errors->all() as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ isset($peminjamanDetail) ? route('admin.peminjaman.update', ['id' => $peminjamanDetail->id_peminjaman]) : route('admin.peminjaman.store') }}" method="post">
        @csrf
        @if (isset($peminjamanDetail))
            @method('put')
        @endif

        <div class="mb-3">
            <label for="nama_siswa" class="form-label">Nama Siswa</label>
            <select name="id_siswa" id="nama_siswa" class="form-select">
                @foreach ($siswaAll as $siswa)
                    <option value="{{ $siswa->id_siswa }}" {{ (isset($peminjamanDetail) && $peminjamanDetail->id_siswa == $siswa->id_siswa) ? 'selected' : '' }}>
                        {{ $siswa->kelas . ' - ' . $siswa->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="barang" class="form-label">Barang</label>
            <select name="id_barang" id="barang" class="form-select">
                @foreach ($barangAll as $barang)
                    <option value="{{ $barang->id_barang }}" {{ (isset($peminjamanDetail) && $peminjamanDetail->id_barang == $barang->id_barang) ? 'selected' : '' }}>
                        {{ $barang->nama_barang . ' - ' . $barang->stok }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah</label>
            <input type="number" placeholder="Masukkan Angka" class="form-control" id="jumlah" name="jumlah" value="{{ old('jumlah', $peminjamanDetail->jumlah ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label for="tgl_pinjam" class="form-label">Tgl Pinjam</label>
            <input type="date" class="form-control" id="tgl_pinjam" name="tgl_pinjam" value="{{ old('tgl_pinjam', $peminjamanDetail->tgl_pinjam ?? '') }}" required>
        </div>

        <div class="action">
            <button type="submit" class="btn btn-primary">{{ isset($peminjamanDetail) ? 'Perbarui' : 'Simpan' }}</button>
            <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-danger">Kembali</a>
        </div>
    </form>
@endsection