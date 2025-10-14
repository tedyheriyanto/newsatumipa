<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aset;
use App\Models\User;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\UserDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class PengembalianKabagController extends Controller
{
    //
    public function view(){
        $namaaset=Aset::all();
        $pinjam=Peminjaman::join('detail_peminjaman','peminjaman.id','=','detail_peminjaman.peminjaman_id')
        ->join('users','peminjaman.user_id','=','users.id')
        ->join('aset','detail_peminjaman.aset_id','=','aset.id')
        ->where('peminjaman.status','=','Terverifikasi')
        ->where('users.prodi_id', Auth::user()->prodi_id)
        ->get('peminjaman.*');
        return view('kabag.pengembalian',['title'=>'Peminjaman Aset','breadcrumb'=>'Manajemen Aset'],compact('pinjam','namaaset'));
    }
    public function update(Request $request,$id){
        $pinjam=Peminjaman::find($id);
        $pinjam->status='Dikembalikan';
        $pinjam->update();
        Pengembalian::create([
            'tanggal_pengembalian' => $request->tanggal_pengembalian,
            'keadaan_barang' => $request->keadaan_barang,
            'users_id' => $request->users_id,
            'peminjaman_id' => $request->peminjaman_id,
            'status' => 'Dikembalikan',

        ]);
        return back()->with('status', 'Peminjaman aset terkirim & tunggu konfirmasi dari Kepala Lab');
       
        
    }

}
