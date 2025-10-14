<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Jadwal;
use App\Models\PeminjamanRuangan;


class JadwalController extends Controller
{
    //
    public function view(Request $request)
    {

        $events = Jadwal::join('ruangan', 'jadwal.ruangan_id', '=', 'ruangan.id')
            ->get();
        $peminjaman = PeminjamanRuangan::all();


        // return response()->json($events);

        return view('admin.jadwal', ['title' => 'Jadwal', 'breadcrumb' => 'Jadwal'], compact('events', 'peminjaman'));
    }
}
