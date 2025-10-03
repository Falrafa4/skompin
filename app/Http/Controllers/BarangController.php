<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::all();
        return view('dashboard.admin.barang.index', compact('barang'));
    }

    public function kelola()
    {
        return view('dashboard.admin.barang.kelola.index');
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
            'nama_barang' => ['required', 'min:2', 'max:255'],
            'stok' => ['required'],
        ]);
        Barang::create($validated);

        return redirect()->route('admin.barang.index')->with('success', 'Data Barang Berhasil Ditambahkan');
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
        $barang_detail = Barang::findOrFail($id);
        return view('dashboard.admin.barang.kelola.index', compact('barang_detail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_barang' => ['required', 'min:2', 'max:255'],
            'stok' => ['required'],
        ]);
        Barang::where('id_barang', $id)->update($validated);
        return redirect()->route('admin.barang.index')->with('success', 'Data Barang Berhasil Diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barang_detail = Barang::findOrFail($id);
        $barang_detail->delete();
        return redirect()->route('admin.barang.index')->with('success', 'Data Barang Berhasil Dihapus');
    }
}
