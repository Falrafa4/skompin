<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    return view('auth.login.index');
});

// DASHBOARD ADMIN
Route::prefix('dashboard/admin')->group(function () {
    Route::get('/', fn() => view('dashboard.admin.index'))->name('admin.index');
 
    Route::prefix('siswa')->controller(SiswaController::class)->group(function () {
        Route::get('/', 'index')->name('admin.siswa.index');
        Route::get('/kelola', 'kelola')->name('admin.siswa.kelola');

        Route::post('/kelola', 'store')->name('admin.siswa.store');
        Route::get('/kelola/{id}', 'edit')->name('admin.siswa.edit');
        Route::put('/kelola/{id}/update', 'update')->name('admin.siswa.update');
        Route::delete('/kelola/{id}/delete', 'destroy')->name('admin.siswa.delete');

        Route::put('/reset-pass/{id}', 'resetPass')->name('admin.siswa.resetpass');
    });
 
    Route::prefix('barang')->controller(BarangController::class)->group(function () {
        Route::get('/', 'index')->name('admin.barang.index');
        Route::get('/kelola', 'kelola')->name('admin.barang.kelola');

        Route::post('/kelola', 'store')->name('admin.barang.store');
        Route::get('/kelola/{id}', 'edit')->name('admin.barang.edit');
        Route::put('/kelola/{id}/update', 'update')->name('admin.barang.update');
        Route::delete('/kelola/{id}/delete', 'destroy')->name('admin.barang.delete');
    });

    Route::prefix('peminjaman')->controller(PeminjamanController::class)->group(function () {
        Route::get('/', 'index')->name('admin.peminjaman.index');
        Route::get('/kelola', 'create')->name('admin.peminjaman.kelola');

        Route::post('/kelola', 'store')->name('admin.peminjaman.store');
        Route::get('/kelola/{id}', 'edit')->name('admin.peminjaman.edit');
        Route::put('/kelola/{id}/update', 'update')->name('admin.peminjaman.update');
        Route::delete('/kelola/{id}/delete', 'destroy')->name('admin.peminjaman.delete');
    });

    // Route::get('/peminjaman', fn() => view('dashboard.admin.peminjaman.index'))->name('admin.peminjaman.index');

    Route::get('/pengembalian', fn() => view('dashboard.admin.pengembalian.index'))->name('admin.pengembalian.index');
});

// Route::get('/dashboard/admin/', function() {
//     return view('dashboard.admin.index');
// });

// Route::get('/dashboard/admin/barang', function() {
//     return view('dashboard.admin.barang.index');
// });

// Route::get('/dashboard/admin/peminjaman', function() {
//     return view('dashboard.admin.peminjaman.index');
// });

// Route::get('/dashboard/admin/siswa', function () {
//     return view('dashboard.admin.siswa.index');
// });

Route::get('/dashboard/siswa', function () {
    return view('dashboard.siswa.index');
});
