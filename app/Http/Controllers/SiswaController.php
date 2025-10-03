<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswa = Siswa::join('role', 'siswa.id_role', '=', 'role.id_role')
                ->select('siswa.*', 'role.nama as nama_role')
                ->get();
        return view('dashboard.admin.siswa.index', compact('siswa'));
    }

    public function kelola()
    {
        return view('dashboard.admin.siswa.kelola.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'min:2', 'max:100'],
            'kelas' => ['required'],
            'nis' => ['required', 'min:9', 'max:10'],
            'password' => ['required'],
            'id_role' => ['required', 'integer']
        ]);

        $validated['password'] = Hash::make($validated['password']);

        Siswa::create($validated);
        return redirect()->route('admin.siswa.index')->with('success', 'Data Siswa Berhasil Ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $siswaDetail = siswa::findOrFail($id);
        return view('dashboard.admin.siswa.kelola.index', compact('siswaDetail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama' => ['required', 'min:2', 'max:100'],
            'kelas' => ['required'],
            'nis' => ['required', 'min:9', 'max:10'],
            'id_role' => ['required', 'integer']
        ]);
        siswa::where('id_siswa', $id)->update($validated);
        return redirect()->route('admin.siswa.index')->with('success', 'Data Siswa Berhasil Ditambahkan!');
    }

    public function resetPass(string $id)
    {
        $pass = Hash::make('Skomda1234');
        Siswa::where('id_siswa', $id)->update([
            'password' => $pass
        ]);
        return redirect()->route('admin.siswa.index')->with('success', 'Password Berhasil Direset!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $siswaDetail = siswa::findOrFail($id);
        $siswaDetail->delete();
        return redirect()->route('admin.siswa.index')->with('success', 'Data Siswa Berhasil Dihapus!');
    }
}
