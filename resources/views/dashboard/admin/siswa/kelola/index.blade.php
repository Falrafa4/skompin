@extends('dashboard.admin.admin')

@section('content')
    <h1>{{ isset($siswaDetail) ? 'Edit Siswa' : 'Tambah Siswa' }}</h1>
    <hr>

    <form action="{{ isset($siswaDetail) ? route('admin.siswa.update', ['id' => $siswaDetail->id_siswa]) : route('admin.siswa.store') }}" method="post">
        @csrf
        @if (isset($siswaDetail))
            @method('put')
        @endif

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $siswaDetail->nama ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label for="kelas" class="form-label">Kelas</label>
            <select name="kelas" id="kelas" class="form-select">
                @php
                    $kelasAll = [
                        'XI TJAT 1',
                        'XI TJAT 2',
                        'XI TJAT 3',
                        'XI TJAT 4',
                        'XI TJAT 5',
                        'XI SIJA 1',
                        'XI SIJA 2'
                    ];
                @endphp
                @foreach ($kelasAll as $kelas)
                    <option value="{{ $kelas }}" {{ (isset($siswaDetail) && $siswaDetail->kelas == $kelas) ? 'selected' : '' }}>
                        {{ $kelas }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="nis" class="form-label">NIS</label>
            <input type="number" placeholder="Terdiri dari 9 angka 2025XXXXX" class="form-control" id="nis" name="nis" value="{{ old('nis', $siswaDetail->nis ?? '') }}" required>
        </div>

        @if (!isset($siswaDetail))
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="passwordControl" name="password" value="{{ old('password', $siswaDetail->password ?? '') }}" required>
                    <span class="input-group-text" id="showPass" onclick="showPass()">
                        <i class="fas fa-eye-slash" id="eye"></i>
                    </span>
                </div>
            </div>
        @endif

        <div class="mb-3">
            <label for="role" class="form-label">Role</label>
            <select name="id_role" id="role" class="form-control">
                <option value="3" {{ (isset($siswaDetail) && $siswaDetail->id_role  == '3') ? 'selected' : '' }}>
                    Siswa
                </option>
                <option value="2" {{ (isset($siswaDetail) && $siswaDetail->id_role == '2') ? 'selected' : '' }}>
                    Manajemen
                </option>
                <option value="1" {{ (isset($siswaDetail) && $siswaDetail->id_role == '1') ? 'selected' : '' }}>
                    Administrator
                </option>
            </select>
        </div>

        <div class="action">
            <button type="submit" class="btn btn-primary">{{ isset($siswaDetail) ? 'Perbarui' : 'Simpan' }}</button>
            <a href="{{ route('admin.siswa.index') }}" class="btn btn-danger">Kembali</a>
        </div>
    </form>
@endsection