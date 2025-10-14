<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\DetailKeranjang;
use App\Models\DetailPeminjaman;
use App\Models\Keranjang;
use App\Models\Laboratorium;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;

class PeminjamanController extends Controller
{
    public function view()
    {
        $_detail_cart               = DetailPeminjaman::join('peminjaman', 'detail_peminjaman.peminjaman_id', '=', 'peminjaman.id')
            ->join('aset', 'aset.id', 'detail_peminjaman.aset_id')
            ->join('users', 'users.id', 'peminjaman.user_id')
            ->join('prodi', 'users.prodi_id', 'prodi.id')
            ->where('peminjaman.user_id', Auth::id())
            ->get(['detail_peminjaman.*', 'peminjaman.status',  'peminjaman.surat_keterangan', 'peminjaman.keterangan_keperluan', 'peminjaman.tanggal_pinjam', 'peminjaman.tanggal_harus_kembali', 'aset.nama_aset', 'users.name', 'users.nim_nip', 'users.email', 'prodi.nama_prodi', 'aset.foto', 'aset.deskripsi']);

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

        // return $_detail_cart;

        return view('mahasiswa.manajemen_peminjaman', ['title' => 'Keranjang Aset', 'breadcrumb' => 'Keranjang Aset'], compact('_detail_cart', '_get_lab_temp'));
    }
    // request dari Mahasiswa
    public function store()
    {
        $_detail_cart   = DetailKeranjang::join('keranjang', 'detail_keranjang.keranjang_id', '=', 'keranjang.id')
            ->where('keranjang.user_id', Auth::id())
            ->get(['detail_keranjang.*', 'tanggal_pinjam', 'tanggal_harus_kembali', 'keterangan_keperluan', 'status', 'surat_keterangan', 'user_id']);
        foreach ($_detail_cart as $cart) {
            $_trash_keranjang = Keranjang::find($cart->keranjang_id);
            $_aset           = Aset::find($cart->aset_id);
            if ($_aset->jumlah_aset >= $cart->jumlah) {
                $peminjaman                             = new Peminjaman();
                $peminjaman->user_id                    = $cart->user_id;
                $peminjaman->tanggal_pinjam             = $cart->tanggal_pinjam;
                $peminjaman->tanggal_harus_kembali      = $cart->tanggal_harus_kembali;
                $peminjaman->keterangan_keperluan       = $cart->keterangan_keperluan;
                $peminjaman->status                     = 'Tertunda';
                $peminjaman->surat_keterangan           = $cart->surat_keterangan;
                if ($peminjaman->save()) {
                    DetailPeminjaman::create([
                        'aset_id' => $cart->aset_id,
                        'jumlah' => $cart->jumlah,
                        'peminjaman_id' => $peminjaman->id,
                    ]);

                    $_trash_detail_cart = DetailKeranjang::find($cart->id);

                    if ($_trash_detail_cart->delete() &&   $_trash_keranjang->delete()) {
                        $_aset = Aset::find($cart->aset_id);
                        $_aset->jumlah_aset = $_aset->jumlah_aset - $cart->jumlah;
                        $_aset->update();
                    }
                }
            }
        }
        return back()->with('status', 'Peminjaman aset terkirim & tunggu konfirmasi dari Kepala Lab');
    }
    public function delete($id)
    {
        $_detail_peminjaman = DetailPeminjaman::find($id);
        $_peminjaman        = Peminjaman::find($_detail_peminjaman->peminjaman_id);

        if ($_peminjaman->user_id === Auth::id()) {
            $_aset              = Aset::find($_detail_peminjaman->aset_id);
            $_aset->jumlah_aset      = $_aset->jumlah_aset + $_detail_peminjaman->jumlah;

            if ($_aset->update()) {
                unlink('uploads/Surat_Keterangan/' . $_peminjaman->surat_keterangan);
                $_detail_peminjaman->delete();
                $_peminjaman->delete();
            }
            return back();
        } else {
            return response()->json([
                'status' => 101,
                'message' => 'Anda tidak bisa menghapus peminjaman orang lain'
            ]);
        }
    }
    public function cetak()
    {
        $_detail_cart               = DetailPeminjaman::join('peminjaman', 'detail_peminjaman.peminjaman_id', '=', 'peminjaman.id')
            ->where('peminjaman.user_id', Auth::id())
            ->get(['detail_peminjaman.*', 'tanggal_pinjam', 'tanggal_harus_kembali', 'keterangan_keperluan', 'status', 'surat_keterangan']);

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

        // return $_detail_cart;
        // return view('mahasiswa.Print.print_view', ['title' => 'Keranjang Aset', 'breadcrumb' => 'Keranjang Aset'], compact('_detail_cart', '_get_lab_temp'));
        $pdf = PDF::loadView('mahasiswa.Print.print_view', ['title' => 'Keranjang Aset', 'breadcrumb' => 'Keranjang Aset'], compact('_detail_cart', '_get_lab_temp'));
        return $pdf->download(Auth::user()->email . '-history-peminjaman.pdf');
    }
}
