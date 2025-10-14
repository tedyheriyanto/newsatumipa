<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class SuratKeteranganController extends Controller
{
    public function view($surat_keterangan)
    {
        $file = public_path() . "/Uploads/Surat_Keterangan/" . $surat_keterangan;
        $headers = array(
            'Content-Type: application/pdf',
        );
        return response()->file($file, $headers);
    }
    public function download($surat_keterangan)
    {
        $file = public_path() . "/Uploads/Surat_Keterangan/" . $surat_keterangan;
        return response()->download($file);
    }
}
