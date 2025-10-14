<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aset;
use App\Models\User;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use App\Models\UserDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class PeminjamanKeKabagController extends Controller
{
    //
    public function view()
    {
        $_detail = DetailPeminjaman::join('peminjaman', 'peminjaman.id', 'detail_peminjaman.peminjaman_id')
            ->join('aset', 'aset.id', 'detail_peminjaman.aset_id')
            ->join('users', 'users.id', 'peminjaman.user_id')
            ->join('prodi', 'users.prodi_id', 'prodi.id')
            ->get(['detail_peminjaman.*', 'peminjaman.*', 'aset.nama_aset', 'users.name', 'users.nim_nip', 'users.email', 'prodi.nama_prodi', 'aset.foto', 'aset.deskripsi']);

        return view('kabag.pengajuan_peminjaman', ['title' => 'Peminjaman Aset', 'breadcrumb' => 'Manajemen Aset'], compact('_detail'));
    }
    public function update($id)
    {
        $number = Peminjaman::join('users', 'peminjaman.user_id', '=', 'users.id')
            ->join('user_detail', 'users.id', '=', 'user_detail.user_id')
            ->join('detail_peminjaman', 'peminjaman.id', '=', 'detail_peminjaman.peminjaman_id')
            ->join('aset', 'detail_peminjaman.aset_id', '=', 'aset.id')
            ->where('peminjaman.id', $id)
            ->get();
        $pinjam = Peminjaman::find($id);
        $pinjam->status = 'Terverifikasi';
        if ($pinjam->update()) {
            // jangan ubah tap atau lainnya
            foreach ($number as $num) {
                $response = Http::post(env('WEBAPI_IP') . '/send-message_verikasimatematika', [
                    'number' => $num->no_hp,
                    'message' => 'Halo, ' . $num->nama_lengkap . '. Peminjaman kamu telah di *TERIMA* oleh kepala lap.
Dengan data sebagai berikut:
Nama Aset: ' . $num->nama_aset . '
Jumlah dipinjam: ' . $num->jumlah . '
Tanggal Pinjam: ' . \Carbon\Carbon::parse($num->tanggal_pinjam)->translatedFormat('d F Y') . '
Tanggal Harus Kembali: ' . \Carbon\Carbon::parse($num->tanggal_harus_kembali)->translatedFormat('d F Y') . '

--Harap tidak membalas pesan ini--',

                ]);
                $response->throw();
            }
        }

        return redirect()->back()->with('status', 'Sudah Terkirim');
    }
    public function tolak(Request $request, $id)
    {

        $number = Peminjaman::join('users', 'peminjaman.user_id', '=', 'users.id')
            ->join('user_detail', 'users.id', '=', 'user_detail.user_id')
            ->join('detail_peminjaman', 'peminjaman.id', '=', 'detail_peminjaman.peminjaman_id')
            ->join('aset', 'detail_peminjaman.aset_id', '=', 'aset.id')
            ->where('peminjaman.id', $id)
            ->get();


        // jangan ubah tap atau lainnya

        $pinjam = Peminjaman::find($id);
        $pinjam->status = $request->status;
        if ($pinjam->update()) {
            foreach ($number as $num) {
                $response = Http::post(env('WEBAPI_IP') . '/send-message_verikasimatematika', [
                    'number' => $num->no_hp,
                    'message' => 'Halo, ' . $num->nama_lengkap . '. Peminjaman kamu telah di *TOLAK* oleh kepala lap.
Dengan data sebagai berikut:
Nama Aset: ' . $num->nama_aset . '
Jumlah dipinjam: ' . $num->jumlah . '
Tanggal Pinjam: ' . \Carbon\Carbon::parse($num->tanggal_pinjam)->translatedFormat('d F Y') . '
Tanggal Harus Kembali: ' . \Carbon\Carbon::parse($num->tanggal_harus_kembali)->translatedFormat('d F Y') . '
*Alasan di tolak: ' . $request->message . '*
--Harap tidak membalas pesan ini--',

                ]);
                $response->throw();
            }
        }

        return redirect()->back()->with('status', 'Sudah Terkirim');
    }
}
