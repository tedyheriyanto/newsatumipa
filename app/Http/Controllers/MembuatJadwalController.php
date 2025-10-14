<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Ruangan;
use Illuminate\Support\Facades\Validator;



class MembuatJadwalController extends Controller
{
    //
    public function tableAset()
    {
        $events = Jadwal::all();
        $ruangan = Ruangan::all();
        return view('admin.Table.table_aset', ['title' => 'Membuat Jadwal', 'breadcrumb' => 'Membuat Jadwal'], compact('events', 'ruangan'));

    }
    public function view()
    {
        $events = Jadwal::all();
        $ruangan = Ruangan::all();
        return view('admin.penambahan_jadwal', ['title' => 'Membuat Jadwal', 'breadcrumb' => 'Membuat Jadwal'], compact('events', 'ruangan'));
    }
    public function create(Request $request){

        $validator = Validator::make($request->all(), [
            'nama_makul'         =>  'required',
            'jam_mulai'         =>  'required',
            'jam_selesai'         =>  'required',
            'hari'          =>  'required',
            'ruangan_id'          =>  'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 101,
                'message' => $validator->errors()
            ]);
        } else {
            Jadwal::create([
                'nama_makul' => $request->nama_makul,
                'jam_mulai' => $request->jam_mulai,
                'jam_selesai' => $request->jam_selesai,
                'hari' => $request->hari,
                'ruangan_id' => $request->ruangan_id,
            ]);
            return back()->with('status', 'Jadwal berhasil ditambahkan.');
        }


    }
    public function update(Request $request, $id){
        $validator = Validator::make($request->all(), [
            'nama_makul'         =>  'required',
            'jam_mulai'         =>  'required',
            'jam_selesai'         =>  'required',
            'hari'          =>  'required',
            'ruangan_id'          =>  'required',

        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 101,
                'message' => $validator->errors()
            ]);
        } else {
            $_aset = Jadwal::find($id);
            $_aset->nama_makul = $request->nama_makul;
            $_aset->jam_mulai = $request->jam_mulai;
            $_aset->jam_selesai = $request->jam_selesai;
            $_aset->hari = $request->hari;
            $_aset->ruangan_id = $request->ruangan_id;
            $_aset->update();
            return back()->with('status', 'Data berhasil diubah.');
        }

    }
    public function delete($id)
    {
        $_aset = Jadwal::find($id);
        $_aset->delete();
        return back()->with('status', 'Data berhasil dihapus');
    }
}
