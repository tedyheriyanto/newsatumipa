<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\User;
use App\Models\KategoriAset;
use App\Models\Laboratorium;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class AsetController extends Controller
{
    // Table aset
    public function tableAset()
    {
        $_lab = Laboratorium::all();
        $_kategori = KategoriAset::all();
        if (Auth::user()->hasRole('administrator|superadministrator')) {

            return view('admin.manajemen_aset', ['title' => 'Manajemen Aset', 'breadcrumb' => 'Manajemen Aset'], compact('_aset', '_lab', '_kategori'));
        } else if (Auth::user()->hasRole('kabag')) {

            $_aset = Aset::join('laboratorium', 'aset.laboratorium_id', '=', 'laboratorium.id')
                ->where('laboratorium.kalab_id', Auth::id())
                ->get(['aset.*', 'kalab_id', 'nama_lab', 'prodi_id']);

            return view('kabag.Table.table_aset', ['title' => 'Manajemen Aset', 'breadcrumb' => 'Manajemen Aset'], compact('_aset', '_lab', '_kategori'));
        } else if (Auth::user()->hasRole('mahasiswa')) {

            $_aset = Aset::all();

            return view('mahasiswa.table.table_aset', ['title' => 'Manajemen Aset', 'breadcrumb' => 'Manajemen Aset'], compact('_aset', '_lab', '_kategori'));
        }
    }
    public function view()
    {

        $_kategori = KategoriAset::all();
        $_lab = Laboratorium::all();
        if (Auth::user()->hasRole('administrator|superadministrator')) {

            $_aset = Aset::all();

            return view('admin.manajemen_aset', ['title' => 'Manajemen Aset', 'breadcrumb' => 'Manajemen Aset'], compact('_aset', '_lab', '_kategori'));
        } else if (Auth::user()->hasRole('kabag')) {
            $_lab_title = Laboratorium::where('kalab_id', Auth::id())->first();

            $_aset = Aset::join('laboratorium', 'aset.laboratorium_id', '=', 'laboratorium.id')
                ->get(['aset.*', 'kalab_id', 'nama_lab', 'prodi_id']);
            return view('kabag.manajemen_aset', ['title' => 'Manajemen Aset', 'breadcrumb' => 'Manajemen Aset'], compact('_aset', '_lab', '_kategori', '_lab_title'));
        } else if (Auth::user()->hasRole('kalab')) {
            $_lab_title = Laboratorium::where('kalab_id', Auth::id())->first();
            $_aset = Aset::join('laboratorium', 'aset.laboratorium_id', '=', 'laboratorium.id')
                ->where('laboratorium.kalab_id', Auth::id())
                ->get(['aset.*', 'kalab_id', 'nama_lab', 'prodi_id']);
            return view('kabag.manajemen_aset', ['title' => 'Manajemen Aset', 'breadcrumb' => 'Manajemen Aset'], compact('_aset', '_lab', '_kategori', '_lab_title'));
        } else if (Auth::user()->hasRole('mahasiswa')) {

            $_aset = Aset::all();

            return view('mahasiswa.manajemen_aset', ['title' => 'Manajemen Aset', 'breadcrumb' => 'Manajemen Aset'], compact('_aset', '_lab', '_kategori'));
        }
    }
    // Menambahkan aset
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'laboratorium_id'         =>  'required',
            'kategori_id'         =>  'required',
            'nama_aset'         =>  'required',
            'jumlah_aset'          =>  'required',
            'deskripsi'          =>  'required',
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
            Aset::create([
                'laboratorium_id' => $request->laboratorium_id,
                'kategori_id' => $request->kategori_id,
                'nama_aset' => $request->nama_aset,
                'jumlah_aset' => $request->jumlah_aset,
                'status' => 'Tersedia',
                'foto' => $filename,
                'deskripsi' => $request->deskripsi,
            ]);
            return back()->with('status', 'Berhasil ditambahkan.');
        }
    }
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'laboratorium_id'         =>  'required',
            'kategori_id'         =>  'required',
            'nama_aset'         =>  'required',
            'jumlah_aset'          =>  'required',
            'deskripsi'          =>  'required',
            'foto'      =>      'image|mimes:jpeg,jpg,png',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 101,
                'message' => $validator->errors()
            ]);
        } else {
            $_aset = Aset::find($id);
            $_aset->laboratorium_id = $request->laboratorium_id;
            $_aset->kategori_id = $request->kategori_id;
            $_aset->nama_aset = $request->nama_aset;
            $_aset->jumlah_aset = $request->jumlah_aset;
            $_aset->deskripsi = $request->deskripsi;
            if ($request->hasFile('foto')) {
                unlink('uploads/Assets/' . $_aset->foto);
                $file = $request->file('foto');
                $filename = time() . '-' . $file->getClientOriginalName();
                $request->foto->move(public_path('uploads/Assets/'), $filename);
                $_aset->foto = $filename;
            }
            $_aset->update();
            return back()->with('status', 'Data berhasil diubah.');
        }
    }
    public function detailaset(Request $request, $laboratorium_id)
    {

        $_aset = Aset::where('id', $laboratorium_id)->get();

        return view('kabag.detail-manajemen_aset', ['title' => 'Satu Mipa | Data Pengguna', 'breadcrumb' => 'Data Pengguna'], compact('_aset'));
    }
    public function delete($id)
    {
        $_aset = Aset::find($id);
        $_aset->delete();
        return back()->with('status', 'Data berhasil dihapus');
    }
}
