<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ruangan;
use App\Models\PeminjamanRuangan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class RuanganController extends Controller
{
    //
    public function view(){
        $ruangan = Ruangan::all();
        return view('tata-usaha.ruangan',['title' => 'Ruangan', 'breadcrumb' => 'Ruangan'], compact('ruangan'));
    }
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_ruangan'         =>  'required',
            'jenis_gedung'         =>  'required',
            'kode_ruangan'          =>  'required',
            'kapasitas'          =>  'required',
            'foto'      =>      'required|image|mimes:jpeg,jpg,png',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 101,
                'message' => $validator->errors()
            ]);
        } else {
            $file = $request->file('foto');
            $filename = time() . '-' . $file->getClientOriginalName();
            $request->foto->move(public_path('uploads/Assets'), $filename);
            Ruangan::create([
                'nama_ruangan' => $request->nama_ruangan,
                'jenis_gedung' => $request->jenis_gedung,
                'kode_ruangan' => $request->kode_ruangan,
                'kapasitas' => $request->kapasitas,
                'foto' => $filename,            ]);
            return back()->with('status', 'Berhasil ditambahkan.');
        }
    }
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_ruangan'         =>  'required',
            'jenis_gedung'         =>  'required',
            'kode_ruangan'          =>  'required',
            'kapasitas'          =>  'required',
            'foto'      =>      'image|mimes:jpeg,jpg,png',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 101,
                'message' => $validator->errors()
            ]);
        } else {
            $ruangan = Ruangan::find($id);
            $ruangan->nama_ruangan = $request->nama_ruangan;
            $ruangan->jenis_gedung = $request->jenis_gedung;
            $ruangan->kode_ruangan = $request->kode_ruangan;
            $ruangan->kapasitas = $request->kapasitas;
            if ($request->hasFile('foto')) {
                ($ruangan->foto) ? unlink('uploads/Assets/' . $ruangan->foto) : $ruangan->foto = '';
                $file = $request->file('foto');
                $filename = time() . '-' . $file->getClientOriginalName();
                $request->foto->move(public_path('uploads/Assets/'), $filename);
                $ruangan->foto = $filename;
            }
            $ruangan->update();
            return back()->with('status', 'Data berhasil diubah.');
        }
    }
    public function delete($id)
    {
        $ruangan = Ruangan::find($id);
        if($ruangan->delete()){
            $delete= 'uploads/Assets/'.$ruangan->foto;
            if(File::exists($delete)){
                File::delete($delete);
            }
        }    
        return back()->with('status', 'Data berhasil dihapus');
    }
    public function riwayat(){
        $ruangan = Ruangan::all();
        return view('tata-usaha.riwayat-peminjaman-ruangan',['title' => 'Ruangan', 'breadcrumb' => 'Ruangan'], compact('ruangan'));
    }

    public function detail_riwayat($id){
        $ruangan = PeminjamanRuangan::join('ruangan','peminjaman_ruangan.ruangan_id','=','ruangan.id')
        ->join('users','peminjaman_ruangan.user_id','=','users.id')
        ->where('peminjaman_ruangan.ruangan_id','=',$id)   
        ->get('peminjaman_ruangan.*');
        return view('tata-usaha.riwayat-detail-peminjaman-ruangan',['title' => 'Ruangan', 'breadcrumb' => 'Ruangan',],compact('ruangan'));
    }
}
