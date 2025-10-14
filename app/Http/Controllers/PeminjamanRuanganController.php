<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ruangan;
use App\Models\Jadwal;
use App\Models\PeminjamanRuangan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class PeminjamanRuanganController extends Controller
{
    //

    public function view(){
        $ruangan = Ruangan::all();
        return view('tata-usaha.peminjaman-ruangan',['title' => 'Ruangan', 'breadcrumb' => 'Ruangan'], compact('ruangan'));
    }
    public function pengajuan_peminjaman(){
       
        if(Auth::user()->hasRole('dosen')){
        $events = Jadwal::join('ruangan', 'jadwal.ruangan_id', '=', 'ruangan.id')
        ->get();        
        $peminjaman=PeminjamanRuangan::where('status','=','Setuju')
        ->get();
        $ruangan=Ruangan::all();
        return view('dosen.pinjam-ruang',['title' => 'Ruangan', 'breadcrumb' => 'Ruangan'], compact('events','peminjaman','ruangan'));
        }
        elseif(Auth::user()->hasRole('tata-usaha')){
        $events = Jadwal::join('ruangan', 'jadwal.ruangan_id', '=', 'ruangan.id')
        ->get();        
        $peminjaman=PeminjamanRuangan::where('status','=','Setuju')
        ->get();
        $ruangan=Ruangan::all();
        return view('tata-usaha.pinjam-ruang',['title' => 'Ruangan', 'breadcrumb' => 'Ruangan'], compact('events','peminjaman','ruangan'));
        }
        elseif(Auth::user()->hasRole('mahasiswa')){
        $events = Jadwal::join('ruangan', 'jadwal.ruangan_id', '=', 'ruangan.id')
        ->get();        
        $peminjaman=PeminjamanRuangan::where('status','=','Setuju')
        ->get();
        $ruangan=Ruangan::all();
        return view('mahasiswa.pinjam-ruang',['title' => 'Ruangan', 'breadcrumb' => 'Ruangan'], compact('events','peminjaman','ruangan'));
        }
        elseif(Auth::user()->hasRole('wadek')){
        $events = Jadwal::join('ruangan', 'jadwal.ruangan_id', '=', 'ruangan.id')
        ->get();        
        $peminjaman=PeminjamanRuangan::where('status','=','Setuju')
        ->get();
        $ruangan=Ruangan::all();
        return view('wakildekan.pinjam-ruang',['title' => 'Peminjaman Ruangan', 'breadcrumb' => 'Ruangan'], compact('events','peminjaman','ruangan'));
        }
    }    

    public function detail_ruangan($id){
        $ruangan = PeminjamanRuangan::join('ruangan','peminjaman_ruangan.ruangan_id','=','ruangan.id')
        ->join('users','peminjaman_ruangan.user_id','=','users.id')
        ->where('peminjaman_ruangan.status','=','Pending')
        ->where('peminjaman_ruangan.ruangan_id','=',$id)   
        ->get('peminjaman_ruangan.*');
        return view('tata-usaha.detail-peminjaman-ruangan',['title' => 'Ruangan', 'breadcrumb' => 'Ruangan',],compact('ruangan'));

    }
    public function update(Request $request, $id){
        $validator = Validator::make($request->all(), [
            'mulai'         =>  'required',
            'selesai'         =>  'required',

        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 101,
                'message' => $validator->errors()
            ]);
        } else {
            $ruangan = PeminjamanRuangan::find($id);
            $ruangan->mulai = $request->mulai;
            $ruangan->selesai = $request->selesai;
            $ruangan->update();
            return back()->with('status', 'Data berhasil diubah.');
        }

    }
    public function create(Request $request){
        
        $validator = Validator::make($request->all(), [
            'ruangan_id'         =>  'required',
            'mulai'         =>  'required',
            'selesai'          =>  'required',
            'surat_keterangan'      => 'required|file|mimes:pdf|max:3072',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 101,
                'message' => $validator->errors()
            ]);
        } else {
            $file = $request->file('surat_keterangan');
            $filename = time() . '-' . $file->getClientOriginalName();
            $request->surat_keterangan->move(public_path('uploads/Surat_Keterangan'), $filename);
            $peminjaman = new PeminjamanRuangan();
            $peminjaman->user_id         = Auth::id();
            $peminjaman->ruangan_id  = $request->ruangan_id;
            $peminjaman->mulai  = $request->mulai;
            $peminjaman->selesai  = $request->selesai;
            $peminjaman->status  = 'Pending';
            $peminjaman->surat_keterangan  = $filename;
            $peminjaman->save();

            return back()->with('status', 'Berhasil ditambahkan.');
        }
    }
    public function daftar_peminjaman(){
        if(Auth::user()->hasRole('dosen')){
        $ruangan = PeminjamanRuangan::join('ruangan','peminjaman_ruangan.ruangan_id','=','ruangan.id')
        ->join('users','peminjaman_ruangan.user_id','=','users.id')
        ->where('peminjaman_ruangan.status','=','Pending')
        ->where('peminjaman_ruangan.user_id','=',Auth::id())
        ->get('peminjaman_ruangan.*');
        return view('dosen.daftar-peminjaman',['title' => 'Ruangan', 'breadcrumb' => 'Ruangan',],compact('ruangan'));

    }
    elseif(Auth::user()->hasRole('mahasiswa')){
        $ruangan = PeminjamanRuangan::join('ruangan', 'peminjaman_ruangan.ruangan_id', '=', 'ruangan.id')
            ->join('users', 'peminjaman_ruangan.user_id', '=', 'users.id')
            ->where(function ($query) {
                $query->where('peminjaman_ruangan.status', 'Setuju')
                      ->orWhere('peminjaman_ruangan.status', 'Pending');
            })
            ->where('peminjaman_ruangan.user_id', '=', Auth::id())
            ->get('peminjaman_ruangan.*');
        return view('mahasiswa.daftar-peminjaman',['title' => 'Ruangan', 'breadcrumb' => 'Ruangan',],compact('ruangan'));

    }
    }
    public function cancel_peminjaman($id){
        $ruangan = PeminjamanRuangan::find($id);
        $ruangan->status='Cancel';
       
        if ($ruangan->update()){
        $delete= 'uploads/Surat_Keterangan/'.$ruangan->surat_keterangan;
        if(File::exists($delete)){
            File::delete($delete);
        }
        $ruangan->surat_keterangan='File Dihapus';
        $ruangan->update();
        }
        return back()->with('status', 'Peminjaman ruangan terkirim & tunggu konfirmasi dari Wakil Dekan');
    }


    public function riwayat_peminjaman(){
        if(Auth::user()->hasRole('dosen')){
        $ruangan = PeminjamanRuangan::join('ruangan','peminjaman_ruangan.ruangan_id','=','ruangan.id')
        ->join('users','peminjaman_ruangan.user_id','=','users.id')
        ->where('peminjaman_ruangan.user_id','=',Auth::id())
        ->get('peminjaman_ruangan.*');
        return view('dosen.riwayat-peminjaman',['title' => 'Ruangan', 'breadcrumb' => 'Ruangan',],compact('ruangan'));
        }
        elseif(Auth::user()->hasRole('mahasiswa')){
            $ruangan = PeminjamanRuangan::join('ruangan', 'peminjaman_ruangan.ruangan_id', '=', 'ruangan.id')
            ->join('users', 'peminjaman_ruangan.user_id', '=', 'users.id')
            ->where('peminjaman_ruangan.user_id', '=', Auth::id())
            ->get('peminjaman_ruangan.*');
        return view('mahasiswa.riwayat-peminjaman',['title' => 'Ruangan', 'breadcrumb' => 'Ruangan',],compact('ruangan'));
        }   
    }


}
