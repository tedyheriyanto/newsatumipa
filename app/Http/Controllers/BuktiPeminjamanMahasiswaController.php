<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PDF;
use App\Models\PeminjamanRuangan;
use Auth;
class BuktiPeminjamanMahasiswaController extends Controller
{
    //
    public function ruangan_pdf($id){
        $ruangan = PeminjamanRuangan::join('ruangan','peminjaman_ruangan.ruangan_id','=','ruangan.id')
        ->join('users','peminjaman_ruangan.user_id','=','users.id')
        ->where('peminjaman_ruangan.status','=','Setuju')
        ->where('peminjaman_ruangan.user_id','=',Auth::id())
        ->get('peminjaman_ruangan.*');
        $pdf = PDF::loadView('mahasiswa.PDF.peminjaman-ruangan',compact('ruangan'));
        $pdf = PDF::loadView('mahasiswa.PDF.peminjaman-ruangan',compact('ruangan'))->setPaper('a4', 'portrait',['name=> $name']);
        return $pdf->download(Auth::user()->name.'-Surat Peminjaman Ruangan-'.Auth::user()->nim_nip.'.pdf');
    }
}
