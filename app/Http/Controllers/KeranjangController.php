<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\DetailKeranjang;
use App\Models\Keranjang;
use App\Models\Laboratorium;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class KeranjangController extends Controller
{
    public function view()
    {
        $_detail_cart = DetailKeranjang::leftJoin('keranjang', 'detail_keranjang.keranjang_id', '=', 'keranjang.id')
            ->leftJoin('aset', 'aset.id', 'detail_keranjang.aset_id')
            ->leftJoin('users', 'users.id', 'keranjang.user_id')
            ->leftJoin('prodi', 'users.prodi_id', 'prodi.id')
            ->where('keranjang.user_id', Auth::id())
            ->where('keranjang.status', 'Keranjang')
            ->get(['detail_keranjang.*', 'keranjang.status',  'keranjang.surat_keterangan', 'keranjang.keterangan_keperluan', 'keranjang.tanggal_pinjam', 'keranjang.tanggal_harus_kembali', 'aset.nama_aset', 'users.name', 'users.nim_nip', 'users.email', 'prodi.nama_prodi', 'aset.foto', 'aset.deskripsi']);
        // dd($_detail_cart);
        $_lab                              = Laboratorium::all();

        $_get_lab_id_temp                  = array();
        $_get_lab_temp                     = array();

        foreach ($_detail_cart as $detail_cart) {
            array_push($_get_lab_id_temp, $detail_cart->aset->laboratorium_id);
        }
        $_lab_id_unique    = array_unique($_get_lab_id_temp);

        for ($i = 0; $i < count($_lab_id_unique); $i++) {
            foreach ($_lab->where('id', array_values($_lab_id_unique)[$i]) as $_labs) {
                array_push($_get_lab_temp, $_labs);
            }
        }
        return view('mahasiswa.manajemen_keranjang', ['title' => 'Keranjang Aset', 'breadcrumb' => 'Keranjang Aset'], compact('_detail_cart', '_get_lab_temp'));
    }
    public function store(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'tanggal_pinjam'                =>  'required',
            'tanggal_harus_kembali'         =>  'required',
            'keterangan_keperluan'          =>  'required',
            'jumlah'                        =>  'required',
            'surat_keterangan'           =>     'required|file|mimes:pdf|max:3072',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 101,
                'message' => $validator->errors()
            ]);
        } else {
            if (!$request->hasFile('surat_keterangan')) {
                return response()->json([
                    'status' => 102,
                    'message' => 'Gak ada gambar'
                ]);
            }
            $file = $request->file('surat_keterangan');
            $filename = time() . '-' . $file->getClientOriginalName();
            $request->surat_keterangan->move(public_path('uploads/Surat_Keterangan'), $filename);

            $_cart = new Keranjang();
            $_cart->user_id         = Auth::id();
            $_cart->tanggal_pinjam  = $request->tanggal_pinjam;
            $_cart->tanggal_harus_kembali  = $request->tanggal_harus_kembali;
            $_cart->keterangan_keperluan  = $request->keterangan_keperluan;
            $_cart->status  = 'Keranjang';
            $_cart->surat_keterangan  = $filename;

            if ($_cart->save()) {
                DetailKeranjang::create([
                    'aset_id' => $id,
                    'jumlah' => $request->jumlah,
                    'keranjang_id' => $_cart->id,
                ]);
            }
            return back()->with('status', 'Berhasil dimasukkan ke keranjang');
        }
    }
    public function update(Request $request, $id)
    {
        $_detail_cart           = DetailKeranjang::find($id);
        $_cart                  = Keranjang::find($_detail_cart->keranjang_id);
        if ($_cart->user_id === Auth::id()) {
            $_detail_cart->jumlah   = $request->jumlah;
            $_detail_cart->update();
            return back();
        } else {
            return response()->json([
                'status' => 101,
                'message' => 'Anda tidak bisa merubah keranjang orang lain'
            ]);
        }
    }
    public function delete($id)
    {
        $_detail_cart = DetailKeranjang::find($id);
        $_cart        = Keranjang::find($_detail_cart->keranjang_id);

        if ($_cart->user_id === Auth::id()) {
            unlink('uploads/Surat_Keterangan/' . $_cart->surat_keterangan);
            $_detail_cart->delete();
            $_cart->delete();
            return back();
        } else {
            return response()->json([
                'status' => 101,
                'message' => 'Anda tidak bisa menghapus keranjang orang lain'
            ]);
        }
    }
}
