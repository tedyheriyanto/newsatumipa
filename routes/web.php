<?php

use App\Http\Controllers\Account\AccountManagementController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AkademikController;
use App\Http\Controllers\AsetController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredDosenController;
use App\Http\Controllers\Auth\RegisteredMahasiswaController;
use App\Http\Controllers\BuktiPeminjamanMahasiswaController;
use App\Http\Controllers\DataPenggunaController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\MembuatJadwalController;
use App\Http\Controllers\MinatController;

use App\Http\Controllers\MonitoringTaController;

use App\Http\Controllers\ParameterPenilaianController;
use App\Http\Controllers\ParameterSemproController;

use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PeminjamanKeKabagController;
use App\Http\Controllers\PeminjamanRuanganController;
use App\Http\Controllers\PendaftaranTugasAkhirController;
use App\Http\Controllers\PengembalianKabagController;
use App\Http\Controllers\PengembalianRuanganController;
use App\Http\Controllers\Penggunaan;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\SamplePageController;
use App\Http\Controllers\SemhasController;
use App\Http\Controllers\SeminarSidangController;
use App\Http\Controllers\SemproController;
use App\Http\Controllers\SidangController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SuratKeteranganController;
use App\Http\Controllers\WakilDekanController;
use App\Models\SeminarSidang;
use App\Models\Sempro;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Profiler\Profile;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//const TABLE_ASET = '/table-aset';
//const RIWAYAT = '/riwayat';
//const PROFILE = '/profile';


Route::get('/', function () {
    if (Auth::check()) {
        return redirect('dashboard');
    } else {
        return redirect('login');
    }
})->name('home');



Route::get('/dosen/register', [RegisteredDosenController::class, 'create'])->name('auth.register_dosen');
Route::post('/dosen/register', [RegisteredDosenController::class, 'store'])->name('auth.register_dosen.store');
Route::get('/mahasiswa/register', [RegisteredMahasiswaController::class, 'create'])->name('auth.register_mahasiswa');
Route::post('/mahasiswa/register', [RegisteredMahasiswaController::class, 'store'])
    ->name('auth.register_mahasiswa.store');

// Mahasiswa
// Route::get('/dashboard/index', [MahasiswaController::class, 'index'])->name('maintanence');
// Route::get('/dashboard/index', [SamplePageController::class, 'index'])->name('sample.dashboard');
// Route::prefix('sample')->group(function () {
//     Route::get('/empty', [SamplePageController::class, 'empty'])->name('empty');
// });
Route::get('/aktifasi', [AccountManagementController::class, 'aktifasi'])->name('aktifasi');
Route::get('/dashboard', [SiteController::class, 'dashboard'])->middleware(['auth', 'verified'])
    ->name('dashboard');
Route::get('/simple', [SiteController::class, 'simple'])->middleware(['auth', 'verified'])
    ->name('simple');
Route::get('/reset', [SiteController::class, 'reset'])->middleware(['auth', 'verified'])
    ->name('reset');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// TU
Route::group(['prefix' => 'tata-usaha', 'middleware' => ['role:tata-usaha|wadek']], function () {


    //keola ruangan
    Route::get('/ruangan', [RuanganController::class, 'view'])
        ->name('tata-usaha.ruangan');
    Route::post('/ruangan/create', [RuanganController::class, 'create'])
        ->name('ruangan.create');
    Route::post('/ruangan/update/{id}', [RuanganController::class, 'update'])
        ->name('ruangan.update');
    Route::post('/ruangan/hapus/{id}', [RuanganController::class, 'delete'])
        ->name('ruangan.hapus-jadwal');

    //peminjaman ruangan
    Route::get('/peminjaman-ruangan', [PeminjamanRuanganController::class, 'view'])
        ->name('peminjaman.ruangan');
    Route::get('/peminjaman-ruangan/{id}', [PeminjamanRuanganController::class, 'detail_ruangan'])
        ->name('detail_peminjaman.ruangan');
    Route::post('/peminjaman-ruangan/edit/{id}', [PeminjamanRuanganController::class, 'update'])
        ->name('detail_peminjaman-update-jadwal');
    Route::get('/pengajuan-peminjaman', [PeminjamanRuanganController::class, 'pengajuan_peminjaman'])
        ->name('pengajuan-peminjaman.ruangan');
    Route::post('/pengajuan-peminjaman/create', [PeminjamanRuanganController::class, 'create'])
        ->name('ruangan.pengajuan-peminjaman');
    Route::get('/pengembalian-ruangan', [PengembalianRuanganController::class, 'view'])
        ->name('pengembalian.ruangan');
    Route::get('/pengembalian-ruangan/{id}', [PengembalianRuanganController::class, 'penerimaan_ruangan'])
        ->name('pengembalian.ruangan-id');
    Route::post('/pengembalian-ruangan/pengembalian/{id}', [PengembalianRuanganController::class, 'pengembalian'])
        ->name('ruangan.terima-pengembalian');
    Route::get('/riwayat', [RuanganController::class, 'riwayat'])
        ->name('ruangan.riwayat');
    Route::get('/riwayat/{id}', [RuanganController::class, 'detail_riwayat'])
        ->name('ruangan.detail-riwayat');
});
// admin
Route::group(['prefix' => 'administrator', 'middleware' => ['role:administrator']], function () {
    // Manage Jadwal
    Route::get('/jadwal', [JadwalController::class, 'view'])->name('admin.jadwal');
    Route::get('/membuat-jadwal', [MembuatJadwalController::class, 'view'])->name('admin.membuat-jadwal');
    Route::get('/table-aset', [MembuatJadwalController::class, 'tableAset'])->name('admin.table.table_aset');
    Route::post('/jadwal/tambah', [MembuatJadwalController::class, 'create'])->name('admin.tambah-jadwal');
    Route::post('/jadwal/edit/{id}', [MembuatJadwalController::class, 'update'])->name('admin.edit-jadwal');
    Route::post('/jadwal/hapus/{id}', [MembuatJadwalController::class, 'delete'])->name('admin.hapus-jadwal');

    //Tugas Akhir
    Route::get('/minat', [MinatController::class, 'index'])
        ->name('minat.index');
    Route::get('/minat/tambah', [MinatController::class, 'create'])
        ->name('minat.create');
    Route::post('/minat/tambah/store', [MinatController::class, 'store'])
        ->name('minat.store');
    Route::get('/minat/ubah/{id}', [MinatController::class, 'edit'])
        ->name('minat.edit');
    Route::post('/minat/ubah/update/{id}', [MinatController::class, 'update'])
        ->name('minat.update');
    Route::get('/minat/hapus', [MinatController::class, 'destroy'])
        ->name('minat.destroy');


    // Route::resource('parameter-sempro', ParameterSemproController::class);

    //Parameter Sempro
    Route::get('/parameter-sempro', [ParameterPenilaianController::class, 'indexSempro'])
        ->name('admin.index.parameter.sempro');
    Route::get('/parameter-sempro/tambah', [ParameterPenilaianController::class, 'createSempro'])
        ->name('admin.create.parameter.sempro');
    Route::post('/parameter-sempro/tambah/store', [ParameterPenilaianController::class, 'storeSempro'])
        ->name('admin.store.parameter.sempro');
    Route::get('/parameter-sempro/ubah/{id}', [ParameterPenilaianController::class, 'editSempro'])
        ->name('admin.edit.parameter.sempro');
    Route::post('/parameter-sempro/ubah/update/{id}', [ParameterPenilaianController::class, 'updateSempro'])
        ->name('admin.update.parameter.sempro');
    Route::post('/standar-sempro/store}', [ParameterPenilaianController::class, 'storeStandarSempro'])
        ->name('admin.store.nilai.parameter.sempro');
    Route::post('/standar-sempro/update/{id}}', [ParameterPenilaianController::class, 'updateStandarSempro'])
        ->name('admin.update.nilai.parameter.sempro');
    Route::get('/parameter-sempro/delete', [ParameterPenilaianController::class, 'destroySempro'])
        ->name('admin.destroy.parameter.sempro');

    //Parameter Semhas
    Route::get('/parameter-semhas', [ParameterPenilaianController::class, 'indexSemhas'])
        ->name('admin.index.parameter.semhas');
    Route::get('/parameter-semhas/tambah', [ParameterPenilaianController::class, 'createSemhas'])
        ->name('admin.create.parameter.semhas');
    Route::post('/parameter-semhas/tambah/store', [ParameterPenilaianController::class, 'storeSemhas'])
        ->name('admin.store.parameter.semhas');
    Route::get('/parameter-semhas/ubah/{id}', [ParameterPenilaianController::class, 'editSemhas'])
        ->name('admin.edit.parameter.semhas');
    Route::post('/parameter-semhas/ubah/update/{id}', [ParameterPenilaianController::class, 'updateSemhas'])
        ->name('admin.update.parameter.semhas');
    Route::post('/parameter-semhas/store}', [ParameterPenilaianController::class, 'storeStandarSemhas'])
        ->name('admin.store.standar.parameter.semhas');
    Route::post('/parameter-semhas/update/{id}}', [ParameterPenilaianController::class, 'updateStandarSemhas'])
        ->name('admin.update.standar.parameter.semhas');
    Route::get('/parameter-semhas/delete', [ParameterPenilaianController::class, 'destroySemhas'])
        ->name('admin.destroy.parameter.semhas');

    //Parameter Sidang
    Route::get('/parameter-sidang', [ParameterPenilaianController::class, 'indexSidang'])
        ->name('admin.index.parameter.sidang');
    Route::get('/parameter-sidang/tambah', [ParameterPenilaianController::class, 'createSidang'])
        ->name('admin.create.parameter.sidang');
    Route::post('/parameter-sidang/tambah/store', [ParameterPenilaianController::class, 'storeSidang'])
        ->name('admin.store.parameter.sidang');
    Route::get('/parameter-sidang/ubah/{id}', [ParameterPenilaianController::class, 'editSidang'])
        ->name('admin.edit.parameter.sidang');
    Route::post('/parameter-sidang/ubah/update/{id}', [ParameterPenilaianController::class, 'updateSidang'])
        ->name('admin.update.parameter.sidang');
    Route::post('/parameter-sidang/store}', [ParameterPenilaianController::class, 'storeStandarSidang'])
        ->name('admin.store.standar.parameter.sidang');
    Route::post('/parameter-sidang/update/{id}}', [ParameterPenilaianController::class, 'updateStandarSidang'])
        ->name('admin.update.standar.parameter.sidang');
    Route::get('/parameter-sidang/delete', [ParameterPenilaianController::class, 'destroySidang'])
        ->name('admin.destroy.parameter.sidang');

    // Pendaftaran Judul
    Route::get('/pendaftaran-judul', [PendaftaranTugasAkhirController::class, 'adminIndex'])
        ->name('admin.index.judul');
    Route::get('/pendaftaran-judul/detail/{id}', [PendaftaranTugasAkhirController::class, 'adminShow'])
        ->name('admin.show.judul');
    Route::post('/pendaftaran-judul/detail/terima', [PendaftaranTugasAkhirController::class, 'adminShowTerima'])
        ->name('admin.show.terima.judul');
    Route::post('/pendaftaran-judul/detail/tolak', [PendaftaranTugasAkhirController::class, 'adminShowTolak'])
        ->name('admin.show.tolak.judul');

    Route::get('/penerimaan-judul', [PendaftaranTugasAkhirController::class, 'adminIndexPenerimaan'])
        ->name('admin.index.penerimaan.judul');
    Route::get('/penerimaan-judul/detail/{id}', [PendaftaranTugasAkhirController::class, 'adminShowPenerimaan'])
        ->name('admin.show.penerimaan.judul');
    Route::get('/penerimaan-judul/hapus', [PendaftaranTugasAkhirController::class, 'adminDestroyAll'])
        ->name('admin.destroy.penerimaan.judul');



    //Seminar Proposal
    Route::get('/seminar-proposal', [SemproController::class, 'adminIndex'])
        ->name('admin.index.sempro');
    Route::get('/seminar-proposal/detail/{id}', [SemproController::class, 'adminShow'])
        ->name('admin.show.sempro');


    Route::get('/penerimaan-sempro', [SemproController::class, 'adminIndexPenerimaan'])
        ->name('admin.index.penerimaan.sempro');
    Route::get('/penerimaan-sempro/detail/{id}', [SemproController::class, 'adminShowPenerimaan'])
        ->name('admin.show.penerimaan.sempro');
    Route::get('/seminar-proposal/berita-acara/{id}', [SemproController::class, 'adminBeritaAcara'])
        ->name('admin.berita.acara.sempro');


    //Seminar hasil
    Route::get('/seminar-hasil', [SemhasController::class, 'adminIndex'])
        ->name('admin.index.semhas');
    Route::get('/seminar-hasil/detail/{id}', [SemhasController::class, 'adminShow'])
        ->name('admin.show.semhas');


    Route::get('/penerimaan-semhas', [SemhasController::class, 'adminIndexPenerimaan'])
        ->name('admin.index.penerimaan.semhas');
    Route::get('/penerimaan-semhas/detail/{id}', [SemhasController::class, 'adminShowPenerimaan'])
        ->name('admin.show.penerimaan.semhas');
    Route::get('/seminar-hasil/berita-acara/{id}', [SemhasController::class, 'adminBeritaAcara'])
        ->name('admin.berita.acara.semhas');


    //Sidang Akhir
    Route::get('/sidang-akhir', [SidangController::class, 'adminIndex'])
        ->name('admin.index.sidang');
    Route::get('/pendaftaran-sidang/detail/{id}', [SidangController::class, 'adminShow'])
        ->name('admin.show.sidang');

    Route::get('/penerimaan-sidang', [SidangController::class, 'adminIndexPenerimaan'])
        ->name('admin.index.penerimaan.sidang');
    Route::get('/penerimaan-sidang/detail/{id}', [SidangController::class, 'adminShowPenerimaan'])
        ->name('admin.show.penerimaan.sidang');
    Route::get('/sidang-akhir/berita-acara/{id}', [SidangController::class, 'adminBeritaAcara'])
        ->name('admin.berita.acara.sidang');

    // Route pengunaan bersama
    Route::post('/terima', [SeminarSidangController::class, 'adminTerima'])
        ->name('admin.terima.seminar.sidang');
    Route::post('/tolak', [SeminarSidangController::class, 'adminTolak'])
        ->name('admin.tolak.seminar.sidang');
    Route::get('/hapus', [SeminarSidangController::class, 'adminDestroy'])
        ->name('admin.destroy.seminar.sidang');



    Route::post('/data-pengguna/tambah', [DataPenggunaController::class, 'store'])->name('admin.tambah.user');
    Route::post('/data-pengguna/edit/{id}', [DataPenggunaController::class, 'updateByAdmin'])->name('admin.edit.user');
    Route::get('/data-pengguna', [DataPenggunaController::class, 'viewdosen'])->name('admin.datapengguna');
    Route::get('/data-pengguna/detail/{id}', [DataPenggunaController::class, 'detailUser'])->name('admin.detail.user');

    Route::get('/data-pengguna/password/{id}', [DataPenggunaController::class, 'aturpass'])->name('admin.view.password');
    Route::post('/data-pengguna/password/{id}', [DataPenggunaController::class, 'changePasswordSave'])->name('admin.ubah.password');

    Route::delete('/delete/{id}', [DataPenggunaController::class, 'deletebyAdmin'])
        ->name('admin.delete.user');

    Route::get('/pengumuman', [PengumumanController::class, 'index'])
        ->name('admin.pengumuman');
    Route::get('/pengumuman/tambah', [PengumumanController::class, 'create'])
        ->name('admin.pengumuman.create');
    Route::post('/pengumuman/store', [PengumumanController::class, 'store'])
        ->name('admin.pengumuman.store');
    Route::get('/pengumuman/detail/{id}', [PengumumanController::class, 'show'])
        ->name('admin.pengumuman.show');
    Route::get('/pengumuman/detail/ubah/{id}', [PengumumanController::class, 'edit'])
        ->name('admin.pengumuman.edit');
    Route::post('/pengumuman/show/update/{id}', [PengumumanController::class, 'update'])
        ->name('admin.pengumuman.update');
    Route::get('/pengumuman/show/delete', [PengumumanController::class, 'destroy'])
        ->name('admin.pengumuman.delete');
    //  Route::get('/pengumuman/{id}', [PengumumanController::class, 'getUserDetails'])->name('get.pengumuman');

    Route::get('/pengumuman/delete', [PengumumanController::class, 'massremove'])->name('admin.pengumuman.delete.all');
});

// Kepala Bagian
Route::group(['prefix' => 'kepala-bagian', 'middleware' => ['role:kabag']], function () {
    Route::get('/table-aset', [AsetController::class, 'tableAset'])
        ->name('kabag.table.table_aset');
    Route::get('/manajemen-aset', [AsetController::class, 'view'])
        ->name('kabag.manajemen_aset');
    Route::post('/asset/store', [AsetController::class, 'create'])
        ->name('aset.store');
    Route::post('/asset/update/{id}', [AsetController::class, 'update'])
        ->name('aset.update');
    Route::post('/asset/delete/{id}', [AsetController::class, 'delete'])
        ->name('aset.delete');
    Route::get('/peminjaman-aset', [PeminjamanKeKabagController::class, 'view'])
        ->name('kabag.pengajuan_peminjaman');
    Route::get('/peminjaman-riwayat', [PeminjamanKeKabagController::class, 'riwayatPeminjaman'])
        ->name('Kabag.riwayat_peminjaman');
    Route::post('/peminjaman-aset/terima/{id}', [PeminjamanKeKabagController::class, 'update'])
        ->name('kabag.peminjaman.update');
    Route::post('/peminjaman-aset/tolak/{id}', [PeminjamanKeKabagController::class, 'tolak'])
        ->name('kabag.peminjaman.tolak');
    Route::get('/pengembalian-aset', [PengembalianKabagController::class, 'view'])
        ->name('kabag.pengembalian');
    Route::post('/pengembalian-aset/terima/{id}', [PengembalianKabagController::class, 'update'])
        ->name('Kabag.penerimaan');
});

//Dosen
Route::group(['prefix' => 'dosen', 'middleware' => ['role:dosen']], function () {
    Route::get('/dosen-peminjaman-ruangan', [PeminjamanRuanganController::class, 'pengajuan_peminjaman'])
        ->name('pengajuan-peminjaman.ruangan.dosen');
    Route::post('/dosen-peminjaman-ruangan/create', [PeminjamanRuanganController::class, 'create'])
        ->name('ruangan.pengajuan-peminjaman.dosen');
    Route::get('/daftar-peminjaman', [PeminjamanRuanganController::class, 'daftar_peminjaman'])
        ->name('daftar_peminjaman.dosen');
    Route::post('/daftar-peminjaman/cancel/{id}', [PeminjamanRuanganController::class, 'cancel_peminjaman'])
        ->name('cancel_peminjaman.dosen');

    Route::get('/riwayat', [PeminjamanRuanganController::class, 'riwayat_peminjaman'])
        ->name('ruangan.riwayat.dosen');

    //Seminar Proposal
    Route::get('/seminar-proposal', [SemproController::class, 'dosenIndex'])
        ->name('dosen.index.sempro');
    Route::get('/seminar-proposal/detail/{id}', [SemproController::class, 'dosenShow'])
        ->name('dosen.show.sempro');
    Route::get('/seminar-proposal/nilai/{id}', [SemproController::class, 'dosenGradeCreate'])
        ->name('dosen.grade.create.sempro');
    Route::post('/seminar-proposal/nilai/store/{id}', [SemproController::class, 'dosenGradeStore'])
        ->name('dosen.grade.store.sempro');


    Route::get('/riwayat-penilaian-sempro', [SemproController::class, 'dosenIndexRiwayat'])
        ->name('dosen.index.riwayat.sempro');
    Route::get('/riwayat-penilaian-sempro/detail/{id}', [SemproController::class, 'dosenShowRiwayat'])
        ->name('dosen.show.riwayat.sempro');
    Route::get('/riwayat-penilaian-sempro/nilai/{id}', [SemproController::class, 'dosenGradeShow'])
        ->name('dosen.show.grade.riwayat.sempro');
    Route::get('/riwayat-penilaian-sempro/nilai/edit/{id}', [SemproController::class, 'dosenGradeEdit'])
        ->name('dosen.edit.grade.riwayat.sempro');
    Route::post('/riwayat-penilaian-sempro/nilai/edit/update/{id}', [SemproController::class, 'dosenGradeUpdate'])
        ->name('dosen.update.grade.riwayat.sempro');

    //Seminar Hasil
    Route::get('/seminar-hasil', [SemhasController::class, 'dosenIndex'])
        ->name('dosen.index.semhas');
    Route::get('/seminar-hasil/detail/{id}', [SemhasController::class, 'dosenShow'])
        ->name('dosen.show.semhas');
    Route::get('/seminar-hasil/nilai/{id}', [SemhasController::class, 'dosenGradeCreate'])
        ->name('dosen.grade.create.semhas');
    Route::post('/seminar-hasil/nilai/store/{id}', [SemhasController::class, 'dosenGradeStore'])
        ->name('dosen.grade.store.semhas');


    Route::get('/riwayat-penilaian-semhas', [SemhasController::class, 'dosenIndexRiwayat'])
        ->name('dosen.index.riwayat.semhas');
    Route::get('/riwayat-penilaian-semhas/detail/{id}', [SemhasController::class, 'dosenShowRiwayat'])
        ->name('dosen.show.riwayat.semhas');
    Route::get('/riwayat-penilaian-semhas/nilai/{id}', [SemhasController::class, 'dosenGradeShow'])
        ->name('dosen.show.grade.riwayat.semhas');
    Route::get('/riwayat-penilaian-semhas/nilai/edit/{id}', [SemhasController::class, 'dosenGradeEdit'])
        ->name('dosen.edit.grade.riwayat.semhas');
    Route::post('/riwayat-penilaian-semhas/nilai/edit/update/{id}', [SemhasController::class, 'dosenGradeUpdate'])
        ->name('dosen.update.grade.riwayat.semhas');


    //Sidang Akhir
    Route::get('/sidang-akhir', [SidangController::class, 'dosenIndex'])
        ->name('dosen.index.sidang');
    Route::get('/sidang-akhir/detail/{id}', [SidangController::class, 'dosenShow'])
        ->name('dosen.show.sidang');
    Route::get('/sidang-akhir/nilai/{id}', [SidangController::class, 'dosenGradeCreate'])
        ->name('dosen.grade.create.sidang');
    Route::post('/sidang-akhir/nilai/store/{id}', [SidangController::class, 'dosenGradeStore'])
        ->name('dosen.grade.store.sidang');



    Route::get('/riwayat-penilaian-sidang', [SidangController::class, 'dosenIndexRiwayat'])
        ->name('dosen.index.riwayat.sidang');
    Route::get('/riwayat-penilaian-sidang/detail/{id}', [SidangController::class, 'dosenShowRiwayat'])
        ->name('dosen.show.riwayat.sidang');
    Route::get('/riwayat-penilaian-sidang/nilai/{id}', [SidangController::class, 'dosenGradeShow'])
        ->name('dosen.show.grade.riwayat.sidang');
    Route::get('/riwayat-penilaian-sidang/nilai/edit/{id}', [SidangController::class, 'dosenGradeEdit'])
        ->name('dosen.edit.grade.riwayat.sidang');
    Route::post('/riwayat-penilaian-sidang/nilai/edit/update/{id}', [SidangController::class, 'dosenGradeUpdate'])
        ->name('dosen.update.grade.riwayat.sidang');


    Route::get('/pengumuman', [PengumumanController::class, 'dosenShow'])
        ->name('dosen.pengumuman');
});

//Dosen & Kaprodi
Route::group(['prefix' => 'kaprodi', 'middleware' => ['role:kaprodi']], function () {
    Route::get('/kaprodi-monitoring', [MonitoringTaController::class, 'view'])
        ->name('kaprodi.monitoring');
    // Route::get('/kaprodi-monitoring', [MonitoringTaController::class, 'getDataTable']);
    Route::get('/kaprodi-monitoring/detail/{id}', [MonitoringTaController::class, 'detailMahasiswa'])->name('monitoring.detail');
    Route::post('/nim/get-data', [MonitoringTaController::class, 'getNimData']);
});

//Wakil Dekan
Route::group(['middleware' => ['role:wadek']], function () {
    Route::get('/notification', [WakilDekanController::class, 'notif'])->name('notifications');
});

Route::group(['prefix' => 'wakil-dekan', 'middleware' => ['role:wadek']], function () {

    Route::get('/riwayat-peminjaman', [WakilDekanController::class, 'riwayatPeminjaman'])
        ->name('wakildekan.riwayat_peminjaman');
    // melihat peminjaman yang sedang berlangsung
    Route::get('/peminjaman', [PeminjamanRuanganController::class, 'pengajuan_peminjaman'])
        ->name('pengajuan-peminjaman.ruangan.wadek');

    //verifikasi peminjaman
    Route::get('/pengajuan-peminjaman', [WakilDekanController::class, 'verifikasi_ruangan'])
        ->name('verikasi.peminjaman.ruangan');
    Route::post('/peminjaman-ruangan/terima/{id}', [WakilDekanController::class, 'terima'])
        ->name('ruangan.terima-pinjaman');
    Route::post('/peminjaman-ruangan/tolak/{id}', [WakilDekanController::class, 'tolak'])
        ->name('ruangan.tolak-pinjaman');

    //riwayat
    Route::get('/riwayat', [WakilDekanController::class, 'riwayat'])
        ->name('ruangan.riwayat.wadek');
    Route::get('/riwayat/{id}', [WakilDekanController::class, 'detail_riwayat'])
        ->name('ruangan.detail-riwayat.wadek');
});

//Operator Akademik
Route::group(['prefix' => 'operator-akademik', 'middleware' => ['role:operator-akademik']], function () {
    Route::get('/riwayat-peminjaman', [AkademikController::class, 'riwayatPeminjaman'])
        ->name('akademik.riwayat_peminjaman');
    Route::get('/riwayat-peminjaman/{nim_nip}', [AkademikController::class, 'detailMahasiswa'])
        ->name('akademik.Components.detail_mahasiswa');
});

//Mahasiswa
Route::group(['prefix' => 'mahasiswa', 'middleware' => ['role:mahasiswa']], function () {
    Route::get('/table-aset', [AsetController::class, 'tableAset'])
        ->name('mahasiswa.table.table_aset');
    Route::get('/manajemen-aset', [AsetController::class, 'view'])
        ->name('mahasiswa.manajemen_aset');
    // Keranjang
    Route::get('/keranjang-aset', [KeranjangController::class, 'view'])
        ->name('mahasiswa.manajemen_keranjang');
    Route::post('/keranjang/store/{id}', [KeranjangController::class, 'store'])
        ->name('keranjang.store');
    Route::post('/keranjang/update/{id}', [KeranjangController::class, 'update'])
        ->name('keranjang.update');
    Route::post('/keranjang/delete/{id}', [KeranjangController::class, 'delete'])
        ->name('keranjang.delete');
    // Peminjaman
    Route::get('/manajemen-peminjaman', [PeminjamanController::class, 'view'])
        ->name('mahasiswa.manajemen_peminjaman');
    Route::post('/peminjaman/store', [PeminjamanController::class, 'store'])
        ->name('peminjaman.store');
    Route::post('/peminjaman/delete/{id}', [PeminjamanController::class, 'delete'])
        ->name('peminjaman.delete');
    // cetak
    //ruangan
    Route::get('/mahasiswa-peminjaman-ruangan', [PeminjamanRuanganController::class, 'pengajuan_peminjaman'])
        ->name('pengajuan-peminjaman.mahasiswa');
    Route::post('/mahasiswa-peminjaman-ruangan/create', [PeminjamanRuanganController::class, 'create'])
        ->name('ruangan.pengajuan-peminjaman');
    Route::get('/daftar-peminjaman', [PeminjamanRuanganController::class, 'daftar_peminjaman'])
        ->name('daftar_peminjaman.mahasiswa');
    Route::post('/daftar-peminjaman/cancel/{id}', [PeminjamanRuanganController::class, 'cancel_peminjaman'])
        ->name('cancel_peminjaman.mahasiswa');
    Route::get('/riwayat', [PeminjamanRuanganController::class, 'riwayat_peminjaman'])
        ->name('ruangan.riwayat.mahasiswa');
    //ruangan(PDF)
    Route::get('/mahasiswa-peminjaman-ruangan-pdf/{id}', [BuktiPeminjamanMahasiswaController::class, 'ruangan_pdf'])
        ->name('pengajuan-peminjaman-pdf.mahasiswa');

    Route::get('/pengumuman', [PengumumanController::class, 'mahasiswaShow'])
        ->name('mahasiswa.pengumuman');

    //Tugas Akhir
    Route::get('/tugas-akhir', [PendaftaranTugasAkhirController::class, 'mahasiswaIndex'])
        ->name('mahasiswa.index.tugas.akhir');
    // Route::get('/pendaftaran-TA', [PendaftaranTugasAkhirController::class, 'cekPendaftaran'])
    // ->name('mahasiswa.pendaftaran-TA-cek');
    Route::get('/tugas-akhir/daftar', [PendaftaranTugasAkhirController::class, 'mahasiswaCreate'])
        ->name('mahasiswa.create.tugas.akhir');
    Route::post('/tugas-akhir/daftar/store', [PendaftaranTugasAkhirController::class, 'mahasiswaStore'])
        ->name('mahasiswa.store.tugas.akhir');
    Route::get('/tugas-akhir/detail/{id}', [PendaftaranTugasAkhirController::class, 'mahasiswaShow'])
        ->name('mahasiswa.show.tugas.akhir');
    Route::get('/tugas-akhir/ubah/{id}', [PendaftaranTugasAkhirController::class, 'mahasiswaEdit'])
        ->name('mahasiswa.edit.tugas.akhir');
    Route::post('/tugas-akhir/ubah/update/{id}', [PendaftaranTugasAkhirController::class, 'mahasiswaUpdate'])
        ->name('mahasiswa.update.tugas.akhir');
    Route::get('/tugas-akhir/hapus', [PendaftaranTugasAkhirController::class, 'mahasiswaDestroy'])
        ->name('mahasiswa.destroy.tugas.akhir');
    Route::get('/tugas-akhir/alasan', [PendaftaranTugasAkhirController::class, 'mahasiswaAlasan'])
        ->name('mahasiswa.alasan.tugas.akhir');

    //Seminar Proposal
    Route::get('/seminar-proposal', [SemproController::class, 'mahasiswaIndex'])
        ->name('mahasiswa.index.sempro');
    Route::get('/seminar-proposal/daftar', [SemproController::class, 'mahasiswaCreate'])
        ->name('mahasiswa.create.sempro');
    Route::post('/seminar-proposal/daftar/store', [SemproController::class, 'mahasiswaStore'])
        ->name('mahasiswa.store.sempro');
    Route::get('/seminar-proposal/ubah/{id}', [SemproController::class, 'mahasiswaEdit'])
        ->name('mahasiswa.edit.sempro');
    Route::post('/seminar-proposal/ubah/update/{id}', [SemproController::class, 'mahasiswaUpdate'])
        ->name('mahasiswa.update.sempro');
    Route::get('/seminar-proposal/detail/{id}', [SemproController::class, 'mahasiswaShow'])
        ->name('mahasiswa.show.sempro');
    Route::get('/seminar-proposal/nilai/{id}', [SemproController::class, 'mahasiswaGrade'])
        ->name('mahasiswa.grade.sempro');




    //Seminar hasil
    Route::get('/seminar-hasil', [SemhasController::class, 'mahasiswaIndex'])
        ->name('mahasiswa.index.semhas');
    Route::get('/seminar-hasil/daftar', [SemhasController::class, 'mahasiswaCreate'])
        ->name('mahasiswa.create.semhas');
    Route::post('/seminar-hasil/daftar/store', [SemhasController::class, 'mahasiswaStore'])
        ->name('mahasiswa.store.semhas');
    Route::get('/seminar-hasil/ubah/{id}', [SemhasController::class, 'mahasiswaEdit'])
        ->name('mahasiswa.edit.semhas');
    Route::post('/seminar-hasil/ubah/update/{id}', [SemhasController::class, 'mahasiswaUpdate'])
        ->name('mahasiswa.update.semhas');
    Route::get('/seminar-hasil/detail/{id}', [SemhasController::class, 'mahasiswaShow'])
        ->name('mahasiswa.show.semhas');
    Route::get('/seminar-hasil/nilai/{id}', [SemhasController::class, 'mahasiswaGrade'])
        ->name('mahasiswa.grade.semhas');


    //Sidang Akhir
    Route::get('/sidang-akhir', [SidangController::class, 'mahasiswaIndex'])
        ->name('mahasiswa.sidang.index');
    Route::get('/sidang-akhir/daftar', [SidangController::class, 'mahasiswaCreate'])
        ->name('mahasiswa.sidang.create');
    Route::post('/sidang-akhir/daftar/store', [SidangController::class, 'mahasiswaStore'])
        ->name('mahasiswa.sidang.store');
    Route::get('/sidang-akhir/ubah/{id}', [SidangController::class, 'mahasiswaEdit'])
        ->name('mahasiswa.sidang.edit');
    Route::post('/sidang-akhir/ubah/update/{id}', [SidangController::class, 'mahasiswaUpdate'])
        ->name('mahasiswa.sidang.update');
    Route::get('/sidang-akhir/detail/{id}', [SidangController::class, 'mahasiswaShow'])
        ->name('mahasiswa.sidang.show');
    Route::get('/sidang-akhir/nilai/{id}', [SidangController::class, 'mahasiswaGrade'])
        ->name('mahasiswa.sidang.grade');


    Route::get('/hapus', [SeminarSidangController::class, 'mahasiswaDestroy'])
        ->name('mahasiswa.destroy');
    Route::get('/alasan', [SeminarSidangController::class, 'mahasiswaAlasan'])
        ->name('mahasiswa.alasan');
});

Route::get('/surat-keterangan/{surat_keterangan}', [SuratKeteranganController::class, 'view'])
    ->name('surat_keterangan.view');
Route::get('/surat-keterangan/get/{surat_keterangan}', [SuratKeteranganController::class, 'download'])
    ->name('surat_keterangan.download');
Route::get('/cetak/peminjaman/', [PeminjamanController::class, 'cetak'])
    ->name('peminjaman.print');

require __DIR__ . '/auth.php';
require __DIR__ . '/superadmin.php';
require __DIR__ . '/cork_template.php';
