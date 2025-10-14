<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ruangan;
use App\Models\PeminjamanRuangan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
class PengembalianRuanganController extends Controller
{
    //
    public function view(){
        $ruangan = Ruangan::all();
        return view('tata-usaha.pengembalian-ruangan',['title' => 'Ruangan', 'breadcrumb' => 'Ruangan'], compact('ruangan'));
    }
    public function penerimaan_ruangan($id){
        $ruangan = PeminjamanRuangan::join('ruangan','peminjaman_ruangan.ruangan_id','=','ruangan.id')
        ->join('users','peminjaman_ruangan.user_id','=','users.id')
        ->where('peminjaman_ruangan.status','=','Setuju')
        ->where('peminjaman_ruangan.ruangan_id','=',$id)   
        ->get('peminjaman_ruangan.*');
        return view('tata-usaha.penerimaaan-ruangan-dipinjam',['title' => 'Ruangan', 'breadcrumb' => 'Ruangan',],compact('ruangan'));
    }
    public function pengembalian($id){
        $ruangan = PeminjamanRuangan::find($id);
        $ruangan->status='Dikembalikan';
        $ruangan->update();
        return back()->with('status', 'Peminjaman ruangan terkirim & tunggu konfirmasi dari Wakil Dekan');
    }
}
