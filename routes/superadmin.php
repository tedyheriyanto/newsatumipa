<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AsetController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\Penggunaan;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RuanganController;

// super admin
Route::group(['prefix' => 'administrator', 'middleware' => ['role:superadministrator']], function () {
    Route::patch('/profile/update', [ProfileController::class, 'updateByAdmin'])
        ->name('admin.profile.update');
    Route::get('/manajemen-user', [AdminController::class, 'dataPengguna'])
        ->name('site.admin.manajemen_user');

    // Manajemen Aset
    Route::get('/manajemen-aset', [AsetController::class, 'view'])
        ->name('site.admin.manajemen_aset');
    Route::post('/asset/store', [AsetController::class, 'create'])
        ->name('aset.store');
    Route::post('/asset/update/{id}', [AsetController::class, 'update'])
        ->name('aset.update');
    Route::get('/datatable-example', [AdminController::class, 'dataTable'])
        ->name('site.admin.datatable_ex');
    Route::get('/data-pengguna', [ProfileController::class, 'view'])
        ->name('data_pengguna.view');
    //Manajemen Dosen
    Route::get('/data-dosen', [DosenController::class, 'index'])
        ->name('superadmin.data.dosen.index');
    Route::post('/data-dosen/store', [DosenController::class, 'store'])
        ->name('superadmin.data.dosen.store');
    Route::get('/data-dosen/edit', [DosenController::class, 'edit'])
        ->name('superadmin.data.dosen.edit');
    Route::post('/data-dosen/update', [DosenController::class, 'update'])
        ->name('superadmin.data.dosen.update');
    Route::get('/data-dosen/delete', [DosenController::class, 'destroy'])
        ->name('superadmin.data.dosen.destroy');
    Route::get('/data_penggunaan', [Penggunaan::class, 'index'])
        ->name('admin.penggunaan');
    Route::get('/data_pengguna/{id}', [ProfileController::class, 'detailUser'])
        ->name('data_pengguna.detailuser');
    Route::get('/data_pengguna/ubahpass/{id}', [ProfileController::class, 'aturpass'])
        ->name('admin.ubahpass');
    Route::post('/data_pengguna/ubahpass/{id}', [ProfileController::class, 'changePasswordSave'])->name('postChangePassword');



    // Master Jurusan
    Route::resource('jurusan', JurusanController::class);
    // Master Prodi
    Route::resource('prodi', ProdiController::class);
    // Master Prodi
    Route::resource('laboratorium', LaboratoriumController::class);

    // Master Ruangan
    Route::get('/ruangan', [RuanganController::class, 'view'])
        ->name('ruangan.index.admin');
    Route::post('/ruangan/create', [RuanganController::class, 'create'])
        ->name('ruangan.create');
    Route::post('/ruangan/update/{id}', [RuanganController::class, 'update'])
        ->name('ruangan.update');
    Route::post('/ruangan/hapus/{id}', [RuanganController::class, 'delete'])
        ->name('ruangan.hapus-jadwal');
});

Route::middleware(['auth', 'role:superadministrator'])->group(function () {
    Route::post('/administrator/data_pengguna/edit/{id}', [ProfileController::class, 'updateByAdmin'])
        ->name('admin.profile.data-pengguna');
    Route::delete('data_pengguna/delete/{id}', [ProfileController::class, 'deletebyAdmin'])
        ->name('delete.admin-user');
    Route::post('/administrator/datapengguna', [ProfileController::class, 'store'])
        ->name('tambah.admin-user');
    Route::post('/data_penggunaan/edit/{id}', [Penggunaan::class, 'editAset'])
        ->name('admin.editAset');
    Route::delete('data_penggunaan/delete/{id}', [Penggunaan::class, 'hapusAset'])
        ->name('delete.hapusAset');
    //Manajemen Data Dosen


});
