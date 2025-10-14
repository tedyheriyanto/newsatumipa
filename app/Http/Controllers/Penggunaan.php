<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Aset;
use App\Models\Laboratorium;
class Penggunaan extends Controller
{
    public function index(Request $request)
    {
        $aset= Aset::join('laboratorium', 'aset.laboratorium_id', '=', 'laboratorium.id')
        ->where('nama_lab', 'like', "%{$request->keyword}%")
        ->orwhere('nama_aset', 'like', "%{$request->keyword}%")
        ->paginate(10);
        return view('admin.data_penggunaan', ['title' => 'Satu Mipa | Data Penggunaan', 'breadcrumb' => 'Data Penggunaan'],compact('aset'));
    }
    public function editAset(Request $request,Aset $aset,$id)
    {
        $aset = Aset::find($id);
        $aset->nama_aset    = $request->nama_aset;
        $aset->status    = $request->status;
        $aset->jumlah_aset    = $request->jumlah_aset;
        $aset->laboratorium_id    = $request->laboratorium_id;
        $aset->save();

        
      

        return back()->with('status', 'Data berhasil diubah');
    
    }
    public function hapusAset($id)
    {
        $user = Aset::find($id);
        $user->delete();
        return back()->with('status', 'Aset berhasil dihapus');
    }
}
