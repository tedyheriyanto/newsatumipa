<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Aset;
use App\Models\DetailPeminjaman;
use App\Models\Laboratorium;
use Illuminate\Support\Facades\Auth;
use App\Models\Ruangan;
use App\Models\PeminjamanRuangan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class WakilDekanController extends Controller
{
    public function riwayatPeminjaman()
    {
        $_detail = DetailPeminjaman::join('peminjaman', 'peminjaman.id', 'detail_peminjaman.peminjaman_id')
            ->join('aset', 'aset.id', 'detail_peminjaman.aset_id')
            ->join('users', 'users.id', 'peminjaman.user_id')
            ->join('prodi', 'users.prodi_id', 'prodi.id')
            ->where('peminjaman.status', '!=', 'Tertunda')
            ->get(['detail_peminjaman.*', 'peminjaman.*', 'aset.nama_aset', 'users.name', 'users.nim_nip', 'users.email', 'prodi.nama_prodi', 'aset.foto', 'aset.deskripsi']);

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

        return view('wakildekan.riwayat_peminjaman', ['title' => 'Peminjaman Aset', 'breadcrumb' => 'Manajemen Aset'], compact('_get_lab_temp', '_detail'));
    }
    public function notif(){
        $notifications = PeminjamanRuangan::join('ruangan','peminjaman_ruangan.ruangan_id','=','ruangan.id')
        ->join('users','peminjaman_ruangan.user_id','=','users.id')
        ->where('peminjaman_ruangan.status','=','Pending') 
        ->select('peminjaman_ruangan.*', 'users.name', 'ruangan.nama_ruangan')
        ->get('peminjaman_ruangan.*');
        return response()->json($notifications);
    }
    public function verifikasi_ruangan(){
        $ruangan = PeminjamanRuangan::join('ruangan','peminjaman_ruangan.ruangan_id','=','ruangan.id')
        ->join('users','peminjaman_ruangan.user_id','=','users.id')
        ->where('peminjaman_ruangan.status','=','Pending')
        ->get('peminjaman_ruangan.*');
        return view('wakildekan.verifikasi-ruangan',['title' => 'Peminjaman Ruangan', 'breadcrumb' => 'Ruangan',],compact('ruangan'));

    }
    public function terima($id){
        $number = PeminjamanRuangan::join('ruangan','peminjaman_ruangan.ruangan_id','=','ruangan.id')
        ->join('users','peminjaman_ruangan.user_id','=','users.id')
        ->join('user_detail', 'users.id', '=', 'user_detail.user_id')
        ->where('peminjaman_ruangan.id', $id)
        ->get();
        $ruangan = PeminjamanRuangan::find($id);
        $ruangan->status='Setuju';
        if ($ruangan->update()) {
            // jangan ubah tap atau lainnya
            foreach ($number as $num) {
                $response = Http::post(env('WEBAPI_IP') . '/send-message_verikasimatematika', [
                    'number' => $num->no_hp,
                    'message' => 'Halo, ' . $num->nama_lengkap . '. Peminjaman ruangan kamu telah di *Setujui* oleh wakil dekan.
Dengan data sebagai berikut:
Nama Ruangan: ' . $num->nama_ruangan . '
Kode Ruangan: ' . $num->kode_ruangan . '
Tanggal Pinjam: ' . \Carbon\Carbon::parse($num->Mulai)->translatedFormat('d F Y | H:i') . '
Tanggal Selesai Pinjam: ' . \Carbon\Carbon::parse($num->Selesai)->translatedFormat('d F Y | H:i') . '

--Harap tidak membalas pesan ini--',

                ]);
                $response->throw();
            }
        }
        return back()->with('status', 'Peminjaman ruangan terkirim & tunggu konfirmasi dari Wakil Dekan');
    }
    public function tolak(Request $request,$id){
        $number = PeminjamanRuangan::join('ruangan','peminjaman_ruangan.ruangan_id','=','ruangan.id')
        ->join('users','peminjaman_ruangan.user_id','=','users.id')
        ->join('user_detail', 'users.id', '=', 'user_detail.user_id')
        ->where('peminjaman_ruangan.id', $id)
        ->get();
        $ruangan = PeminjamanRuangan::find($id);
        $ruangan->status='Tolak';
        if ($ruangan->update()){
        $delete= 'uploads/Surat_Keterangan/'.$ruangan->surat_keterangan;
        if(File::exists($delete)){
            File::delete($delete);
        }
        $ruangan->surat_keterangan='File Dihapus';
        if ($ruangan->update()) {
            // jangan ubah tap atau lainnya
            foreach ($number as $num) {
                $response = Http::post(env('WEBAPI_IP') . '/send-message_verikasimatematika', [
                    'number' => $num->no_hp,
                    'message' => 'Halo, ' . $num->nama_lengkap . '. Peminjaman ruangan kamu telah di *Ditolak* oleh wakil dekan.
Dengan data sebagai berikut:
Nama Ruangan: ' . $num->nama_ruangan . '
Kode Ruangan: ' . $num->kode_ruangan . '
Tanggal Pinjam: ' . \Carbon\Carbon::parse($num->Mulai)->translatedFormat('d F Y | H:i') . '
Tanggal Selesai Pinjam: ' . \Carbon\Carbon::parse($num->Selesai)->translatedFormat('d F Y | H:i') . '
*Alasan di tolak: ' . $request->message . '*
--Harap tidak membalas pesan ini--',

                ]);
                $response->throw();
            }
        }
        }
        return back()->with('status', 'Sudah berhasil di verifikasi');
    }


    public function riwayat(){
        $ruangan = Ruangan::all();
        return view('wakildekan.riwayat-peminjaman-ruangan',['title' => 'Peminjaman Ruangan', 'breadcrumb' => 'Ruangan'], compact('ruangan'));
    }

    public function detail_riwayat($id){
        $ruangan = PeminjamanRuangan::join('ruangan','peminjaman_ruangan.ruangan_id','=','ruangan.id')
        ->join('users','peminjaman_ruangan.user_id','=','users.id')
        ->where('peminjaman_ruangan.ruangan_id','=',$id)   
        ->get('peminjaman_ruangan.*');
        return view('wakildekan.riwayat-detail-peminjaman-ruangan',['title' => 'Peminjaman Ruangan', 'breadcrumb' => 'Ruangan',],compact('ruangan'));
    }

}
