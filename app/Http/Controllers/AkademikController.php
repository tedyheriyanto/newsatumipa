<?php

namespace App\Http\Controllers;

use App\Models\DetailPeminjaman;
use App\Models\Jurusan;
use App\Models\Laboratorium;
use App\Models\User;
use Illuminate\Http\Request;

class AkademikController extends Controller
{
    public function riwayatPeminjaman()
    {
        // belum selesai
        $_users = User::whereRoleIs('mahasiswa')
            ->join('prodi', 'prodi.id', 'users.prodi_id')
            ->get(['users.*', 'prodi.nama_prodi']);
        $_detail = DetailPeminjaman::join('peminjaman', 'peminjaman.id', 'detail_peminjaman.peminjaman_id')
            ->join('aset', 'aset.id', 'detail_peminjaman.aset_id')
            ->join('users', 'users.id', 'peminjaman.user_id')
            ->join('prodi', 'users.prodi_id', 'prodi.id')
            ->where('peminjaman.status', '!=', 'Tertunda')
            ->get(['detail_peminjaman.*', 'aset.nama_aset', 'users.name', 'users.nim_nip', 'users.email', 'prodi.nama_prodi', 'aset.foto', 'aset.deskripsi']);

        $_lab = Laboratorium::all();
        $_get_lab_id_temp = array();
        $_get_lab_temp = array();

        foreach ($_detail as $detail) {
            array_push($_get_lab_id_temp, $detail->aset->laboratorium_id);
        }
        $_lab_id_unique = array_unique($_get_lab_id_temp);

        for ($i = 0; $i < count($_lab_id_unique); $i++) {

            foreach ($_lab->where('id', array_values($_lab_id_unique)[$i]) as $_labs) {
                array_push($_get_lab_temp, $_labs);
            }
        }
        // return $_users;
        return view('akademik.riwayat_peminjaman', ['title' => 'Peminjaman Aset', 'breadcrumb' => 'Manajemen Aset'], compact('_users'));
    }
    public function detailMahasiswa($nim_nip)
    {
        $_user = User::where('nim_nip', $nim_nip)->first();
        $_jurusan = Jurusan::find($_user->prodi_id);
        $_detail = DetailPeminjaman::join('peminjaman', 'peminjaman.id', 'detail_peminjaman.peminjaman_id')
            ->join('aset', 'aset.id', 'detail_peminjaman.aset_id')
            ->where('peminjaman.status', '!=', 'Tertunda')
            ->where('peminjaman.user_id', $_user->id)
            ->get(['detail_peminjaman.*', 'peminjaman.*', 'aset.nama_aset', 'aset.foto', 'aset.deskripsi']);

        $_lab                              = Laboratorium::all();
        $_get_lab_id_temp                  = array();
        $_get_lab_temp                     = array();

        foreach ($_detail as $detail) {
            array_push($_get_lab_id_temp, $detail->aset->laboratorium_id);
        }
        $_lab_id_unique    = array_unique($_get_lab_id_temp);

        for ($i = 0; $i < count($_lab_id_unique); $i++) {

            foreach ($_lab->where('id', array_values($_lab_id_unique)[$i]) as $_labs) {
                array_push($_get_lab_temp, $_labs);
            }
        }
        // return $_detail;
        return view('akademik.components.detail_mahasiswa', ['title' => 'Peminjaman Aset', 'breadcrumb' => 'Manajemen Aset'], compact('_user', '_get_lab_temp', '_detail', '_jurusan'));
    }
}
