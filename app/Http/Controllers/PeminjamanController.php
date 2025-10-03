<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::join('siswa', 'peminjaman.id_siswa', '=', 'siswa.id_siswa')->join('barang', 'peminjaman.id_barang', '=', 'barang.id_barang')->select('peminjaman.*', 'siswa.nama as nama_siswa', 'barang.nama_barang')->get();
        return view('dashboard.admin.peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $siswaAll = Siswa::all();
        $barangAll = Barang::all();
        return view('dashboard.admin.peminjaman.kelola.index', compact('siswaAll', 'barangAll'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_siswa' => ['required', 'integer'],
            'id_barang' => ['required', 'integer'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tgl_pinjam' => ['required', 'date'],
            'tgl_kembali' => ['nullable', 'date']
        ]);
        Peminjaman::create($validated);
        return redirect()->route('admin.peminjaman.index')->with('success', 'Data Peminjaman Berhasil Ditambahkan!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $peminjamanDetail = Peminjaman::findOrFail($id);
        return view('dashboard.admin.peminjaman.kelola.index', compact('peminjamanDetail'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'id_siswa' => ['required', 'integer'],
            'id_barang' => ['required', 'integer'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tgl_pinjam' => ['required', 'date'],
            'tgl_kembali' => ['nullable', 'date'],
            'status' => ['required']
        ]);
        Peminjaman::where('id_peminjaman', $id)->update($validated);
        return redirect()->route('admin.peminjaman.index')->with('success', 'Data Peminjaman Berhasil Diubah!');
    }

    public function destroy(string $id)
    {
        $peminjamanDetail = Peminjaman::findOrFail($id);
        $peminjamanDetail->delete();
        return redirect()->route('admin.peminjaman.index')->with('success', 'Data Peminjaman Berhasil Dihapus!');
    }
}
