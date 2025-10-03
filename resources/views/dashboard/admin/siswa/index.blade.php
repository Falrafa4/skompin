@extends('dashboard.admin.admin')
@section('content')
    <h1>Data User</h1>
    <hr>
    <p>Berisi kumpulan data user/siswa dalam proses peminjaman barang.</p>

    <a href="{{ route('admin.siswa.kelola') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        Tambah Siswa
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
            <th style="width: 10%">ID User</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Password</th>
            <th>Role</th>
            <th style="width: 15%">Aksi</th>
        </tr>

        @if ($siswa->isEmpty())
            <tr>
                <td colspan="6" class="text-center">
                    <p class="text-body-secondary fst-italic mt-3">Belum ada data.</p>
                </td>
            </tr>
        @endif

        @foreach ($siswa as $item)
            <tr>
                <td class="text-center">{{ $item->id_siswa }}</td>
                <td>{{ $item->nis }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->kelas }}</td>
                <td>##########</td>
                <td>{{ $item->nama_role }}</td>
                <td class="text-center">
                    <a href="{{ route('admin.siswa.edit', ['id' => $item->id_siswa]) }}" class="btn btn-success">
                        <i class="fas fa-pen"></i>
                    </a>
                    <form action="{{ route('admin.siswa.resetpass', ['id' => $item->id_siswa]) }}" onclick="return confirm('Apakah Anda ingin mereset password akun ini?')" class="d-inline" method="post">
                        @csrf
                        @method('put')
                        <button class="btn btn-primary">
                            <i class="fas fa-key"></i>
                        </button>
                    </form>
                    <form action="{{ route('admin.siswa.delete', ['id' => $item->id_siswa]) }}" class="d-inline"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus data barang ini?')" method="post">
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
