<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataDiriJemaatController;
use App\Http\Controllers\DataInvController;
use App\Http\Controllers\EvaluasiController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\WartaController;
use App\Http\Controllers\RenunganController;
use App\Http\Controllers\PageLockController;


// ===============================
//            JEMAAT
// ===============================

Route::get('/', [WartaController::class, 'showData'])->name('beranda');
;

Route::get('Pelayanan', function () {
    return view('jemaat.Pelayanan');
})->name('pelayanan');

Route::get('Kegiatan', function () {
    return view('jemaat.Kegiatan');
})->name('kegiatan');

Route::get('Persembahan', function () {
    return view('jemaat.Persembahan');
})->name('persembahan');
Route::get('jemaat-inventaris', [DataDiriJemaatController::class, 'showData'])->name('jemaat_inv');

Route::get('Kontak', function () {
    return view('jemaat.Kontak');
})->name('kontak');

Route::get('Pelayanan/form_evaluasi', function () {
    return view('jemaat.form_evaluasi');
})->name('form_evaluasi');

Route::get('Pelayanan/form_kunjungan', function () {
    return view('jemaat.form_kunjungan');
})->name('form_kunjungan');

Route::post('Pelayanan/evaluasi', [EvaluasiController::class, 'storeData'])->name('evaluasi_simpan');
Route::post('Pelayanan/kunjungan', [KunjunganController::class, 'storeData'])->name('kunjungan_simpan');


// PENTING
Route::get('renungan', [RenunganController::class, 'showData'])->name('renungan');

// Password lock routes
Route::get('/lock', [PageLockController::class, 'showLock'])->name('page.lock');
Route::post('/unlock', [PageLockController::class, 'unlock'])->name('page.unlock');
Route::get('/lock-now', [PageLockController::class, 'lock'])->name('page.lock.now');

// ===============================
//              ADMIN
// ===============================

Route::get('login', [AuthController::class, 'index'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('auth.login');


Route::middleware(['auth'])->group(callback: function () {

    Route::post('logout', [AuthController::class, 'logout'])->name('auth.logout');

    //WARTA

    Route::get('Adminwarta', [WartaController::class, 'index'])->name('admin_warta');

    Route::get('Adminwarta/kegiatan', [WartaController::class, 'createFormKegiatan'])->name('add_warta_kegiatan');
    Route::post('Adminwarta/kegiatan', [WartaController::class, 'storeDataWartaKegiatan'])->name('wartakegiatan_simpan');
    Route::get('Adminwarta/kegiatan/{id}/detail', [WartaController::class, 'detailKegiatan'])->name('warta_kegiatan_detail');
    Route::get('Adminwarta/kegiatan/{id}/edit', [WartaController::class, 'editKegiatan'])->name('warta_kegiatan_edit');
    Route::put('Adminwarta/kegiatan', [WartaController::class, 'updateDataWartaKegiatan'])->name('warta_kegiatan_update');
    Route::delete('Adminwarta/kegiatan/{id}', [WartaController::class, 'destroyDataWartaKegiatan'])->name('warta_kegiatan_delete');

    Route::get('Adminwarta/terkini', [WartaController::class, 'createFormTerkini'])->name('add_warta_terkini');
    Route::post('Adminwarta/terkini', [WartaController::class, 'storeDataWartaTerkini'])->name('wartaterkini_simpan');
    Route::get('Adminwarta/terkini/{id}/detail', [WartaController::class, 'detailTerkini'])->name('warta_terkini_detail');
    Route::get('Adminwarta/terkini/{id}/edit', [WartaController::class, 'editTerkini'])->name('warta_terkini_edit');
    Route::put('Adminwarta/terkini', [WartaController::class, 'updateDataWartaTerkini'])->name('warta_terkini_update');
    Route::delete('Adminwarta/terkini/{id}', [WartaController::class, 'destroyDataWartaTerkini'])->name('warta_terkini_delete');

    // JEMAAT
    Route::get('Adminjemaat', [DataDiriJemaatController::class, 'index'])->name('admin_jemaat');
    Route::get('Adminjemaat/add', [DataDiriJemaatController::class, 'createForm'])->name('add_jemaat');
    Route::post('Adminjemaat', [DataDiriJemaatController::class, 'storeData'])->name('rute_simpan_jemaat');
    Route::get('Adminjemaat/{id}/detail', [DataDiriJemaatController::class, 'detailJemaat'])->name('admin_jemaat_detail');
    Route::get('/admin/jemaat/{id}/edit', [DataDiriJemaatController::class, 'edit'])->name('admin_jemaat_edit');
    Route::put('/admin/jemaat/{id}', [DataDiriJemaatController::class, 'update'])->name('admin_jemaat_update');
    Route::delete('/admin/jemaat/{id}', [DataDiriJemaatController::class, 'destroy'])->name('admin_jemaat_delete');

    // KEMATIAN
    Route::get('Adminkematian', [DataDiriJemaatController::class, 'indexKematian'])->name('admin_kematian');


    // INVENTARIS
    Route::get('Admininv', [DataInvController::class, 'index'])->name('admin_inv');
    Route::get('Admininv/add', [DataInvController::class, 'createForm'])->name('add_inventaris');
    Route::post('Admininv', [DataInvController::class, 'storeData'])->name('rute_simpan_inventaris');
     Route::get('Admininv/{id}/detail', [DataInvController::class, 'detailInventaris'])->name('admin_inventaris_detail');
    Route::get('/admin/inventaris/{id}/edit', [DataInvController::class, 'edit'])->name('admin.inventaris');
    Route::put('/admin/inventaris/{id}', [DataInvController::class, 'update'])->name('admin.inventaris.update');
    Route::delete('/admin/inventaris/{id}', [DataInvController::class, 'destroy'])->name('admin.inventaris.destroy');

    //EVALUASI
    Route::get('Adminevaluasi', [EvaluasiController::class, 'showData'])->name('admin_evaluasi');
    Route::get('Admin/evaluasi/cetak-terbaru/{id}', [EvaluasiController::class, 'cetakPerEvaluasi'])->name('cetak_evaluasi');
    Route::get('Admin/kunjungan/cetak-terbaru/{id}', [KunjunganController::class, 'cetakPerKunjungan'])->name('cetak_kunjungan');

    //RENUNGAN
    Route::get('admin_renungan', [RenunganController::class, 'createForm'])->name('admin_renungan');
    Route::post('admin_renungan', [RenunganController::class, 'storeData'])->name('admin_renungan.store');
});
