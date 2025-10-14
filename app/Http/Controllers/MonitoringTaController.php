<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Judul;
use App\Models\Mahasiswa;
use App\Models\SeminarSidang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class MonitoringTaController extends Controller
{
    public function view(Request $request)
    {
        if ($request->ajax()) {
            // $data = DB::table('seminar_sidang')
            //     ->select(DB::raw('MAX(id) as id, mahasiswa_id, MAX(tahapan_ta) as tahapan_ta'))
            //     ->groupBy('mahasiswa_id')
            //     ->get();

            $data = SeminarSidang::select(DB::raw('MAX(id) as id, mahasiswa_id, MAX(tahapan_ta) as tahapan_ta'))
                ->groupBy('mahasiswa_id')
                ->get();

            // Ambil data lengkap dari setiap mahasiswa_id dan id yang terbaru
            $latestSeminarSidangs = SeminarSidang::whereIn('id', $data->pluck('id'))
                ->get();

            // Hitung jumlah hari untuk setiap mahasiswa
            $latestSeminarSidangs->each(function ($item) {
                // Cari tanggal_pelaksanaan seminar proposal untuk mahasiswa yang sama
                $proposalDate = SeminarSidang::where('mahasiswa_id', $item->mahasiswa_id)
                    ->where('tahapan_ta', 'Seminar Proposal')
                    ->latest('tanggal_pelaksanaan')
                    ->value('tanggal_pelaksanaan');

                if ($proposalDate) {
                    $proposalDate = Carbon::parse($proposalDate);

                    // Cari tanggal_pelaksanaan sidang akhir untuk mahasiswa yang sama
                    $sidangAkhir = SeminarSidang::where('mahasiswa_id', $item->mahasiswa_id)
                        ->where('tahapan_ta', 'Sidang Akhir')
                        ->latest('tanggal_pelaksanaan')
                        ->value('tanggal_pelaksanaan');

                    if ($sidangAkhir) {
                        $akhirDate = Carbon::parse($sidangAkhir);
                        $diffInDays = $proposalDate->diffInDays($akhirDate);

                        $formattedDiff = $this->formatDiff($diffInDays);
                        $item->durasi = $formattedDiff;
                    } else {
                        $diffInDays = $proposalDate->diffInDays(Carbon::now());

                        $formattedDiff = $this->formatDiff($diffInDays);
                        $item->durasi = $formattedDiff;
                    }
                } else {
                    // Jika belum ada seminar proposal, set jumlah_hari ke null
                    $item->durasi = null;
                }
            });

            return DataTables::of($latestSeminarSidangs)
                ->addIndexColumn()
                ->addColumn('action', function ($detail) {
                    return (string) view('kaprodi.action', ['id' => $detail->id]);
                })
                ->addColumn('nama_mahasiswa', function ($row) {
                    // return DB::table('mahasiswa')->where('id', $row->mahasiswa_id)->value('nama_lengkap');
                    return $row->mahasiswa->nama_lengkap;
                })
                ->addColumn('nim_mahasiswa', function ($row) {
                    // return DB::table('mahasiswa')->where('id', $row->mahasiswa_id)->value('nim');
                    return $row->mahasiswa->nim;
                })
                ->addColumn('durasi_pengerjaan', function ($row) {
                    return $row->durasi;
                })
                ->escapeColumns(['action'], ['status'], ['checkbox'])
                ->make(true);
        }
        return view('kaprodi.monitoring', ['title' => 'Satu MIPA | Monitoring', 'breadcrumb' => 'Monitoring']);
    }

    private function formatDiff($days)
    {
        $years = floor($days / 365);
        $months = floor(($days % 365) / 30);
        $remainingDays = $days % 30;

        $formattedDiff = '';
        if ($years > 0) {
            $formattedDiff .= "$years tahun ";
        }

        if ($months > 0) {
            $formattedDiff .= "$months bulan ";
        }

        if ($remainingDays > 0) {
            $formattedDiff .= "$remainingDays hari";
        }

        return $formattedDiff;
    }

    public function detailMahasiswa($id)
    {

        $mahasiswa = SeminarSidang::where('id', $id)->get();
        $maha = SeminarSidang::where('id', $id)->get()->pluck('mahasiswa_id');

        // $seminarProposal = DB::table('seminar_sidang');
        // $sidangAkhir = DB::table('seminar_sidang');
        // $akhirDate = Carbon::parse($sidangAkhir);
        // dd($mahasiswa);
        return view('kaprodi.detail', compact('mahasiswa', 'maha'));
    }
}
