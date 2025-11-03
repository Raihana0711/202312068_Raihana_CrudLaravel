<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return redirect()->route('mahasiswa.index');
});

Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {

    // 🧾 Daftar mahasiswa + Search + Pagination
    Route::get('/', [MahasiswaController::class, 'index'])->name('index');

    // 🔎 Search mahasiswa (Nama / NIM / Email)
    Route::get('/search', [MahasiswaController::class, 'search'])->name('search');

    // ➕ Tambah mahasiswa
    Route::get('/create', [MahasiswaController::class, 'create'])->name('create');
    Route::post('/', [MahasiswaController::class, 'store'])->name('store');

    // ✏️ Edit mahasiswa
    Route::get('/{mahasiswa}/edit', [MahasiswaController::class, 'edit'])->name('edit');

    // ✅ Update data
    Route::put('/{mahasiswa}', [MahasiswaController::class, 'update'])->name('update');

    // ❌ Hapus mahasiswa
    Route::delete('/{mahasiswa}', [MahasiswaController::class, 'destroy'])->name('destroy');

    // 📄 Cetak PDF
    Route::get('/cetak/pdf', [MahasiswaController::class, 'cetakPdf'])->name('cetak.pdf');

    // ✅ Export Excel
    Route::get('/export/excel', [MahasiswaController::class, 'exportExcel'])->name('export.excel');
});
