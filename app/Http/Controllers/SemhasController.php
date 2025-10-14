<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Minat;
use App\Models\ParameterPenilaian;
use App\Models\PassingGrade;
use App\Models\Penilaian;
use App\Models\SeminarSidang;
use App\Models\Sempro;
use App\Models\TugasAkhir;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class SemhasController extends Controller
{
    public function mahasiswaIndex(Request $request)
    {
        $mahasiswa = Mahasiswa::where('nim', Auth::user()->nim_nip)->first()->id;
        if ($request->ajax()) {
            $data = SeminarSidang::select('*')->where('mahasiswa_id', $mahasiswa)->where('tahapan_ta', 'Seminar Hasil')->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->editColumn('judul', function ($order) {
                    return Str::limit($order->tugasAkhir->judul, 100);
                })
                ->editColumn('detail', function ($order) {
                    if ($order->tanggal_pelaksanaan != null & $order->tempat_pelaksanaan != null & $order->jam_pelaksanaan != null) {
                        return $order->tempat_pelaksanaan . '/ ' . Carbon::parse($order->tanggal_pelaksanaan)->translatedformat('d F Y') . '/ ' . Carbon::parse($order->jam_pelaksanaan)->translatedformat('H:i');
                    } elseif ($order->tanggal_pelaksanaan != null & $order->tempat_pelaksanaan != null) {
                        return $order->tempat_pelaksanaan . ' / ' . Carbon::parse($order->tanggal_pelaksanaan)->translatedformat('d F Y');
                    } elseif ($order->tanggal_pelaksanaan != null) {
                        return Carbon::parse($order->tanggal_pelaksanaan)->translatedformat('d F Y');
                    } else {
                        return '-';
                    }
                })
                ->addColumn('action', function ($daftar) {
                    if ($daftar->status_pendaftaran == 'Menunggu Verifikasi') {
                        return '<a  href="' . route('mahasiswa.show.semhas', $daftar->id) . '" class="btn btn-xs btn-info vertical-center" >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                         <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="16" y2="12" />
                         <line x1="12" x2="12.01" y1="8" y2="8" />
                       </svg>
                       Detail</a>
                            <a href="' . route('mahasiswa.edit.semhas', $daftar->id) . '" class="btn btn-xs btn-warning">
                         <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                         <path d="M12 20h9" />
                         <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                       </svg>Ubah</a>
                         <a id="' . $daftar->id . '" class="btn btn-xs btn-danger delete">
                         <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                           <polyline points="3 6 5 6 21 6" />
                           <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                           <line x1="10" x2="10" y1="11" y2="17" />
                           <line x1="14" x2="14" y1="11" y2="17" />
                         </svg>
                         Hapus</a>
                         ';
                    } elseif ($daftar->status_pendaftaran == 'Ditolak') {
                        return '<a  href="' . route('mahasiswa.show.semhas', $daftar->id) . '" class="btn btn-xs btn-info vertical-center" >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                         <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="16" y2="12" />
                         <line x1="12" x2="12.01" y1="8" y2="8" />
                       </svg>
                       Detail</a>
                            <a href="' . route('mahasiswa.edit.semhas', $daftar->id) . '" class="btn btn-xs btn-warning">
                         <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                         <path d="M12 20h9" />
                         <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                       </svg>Ubah</a>
                       <a  id="' . $daftar->id . '" class="btn btn-xs btn-danger alasan">
                       <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                           <circle cx="12" cy="12" r="10" />
                           <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
                           <line x1="12" x2="12.01" y1="17" y2="17" />
                       </svg>
                  Alasan</a>
                         ';
                    } else if ($daftar->status_pendaftaran == 'Diterima' & $daftar->total_nilai_akhir != null) {
                        return '<a  href="' . route('mahasiswa.show.semhas', $daftar->id) . '" class="btn btn-xs btn-info" >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                     <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="16" y2="12" />
                     <line x1="12" x2="12.01" y1="8" y2="8" />
                   </svg>
                   Detail
                   </a>
                   <a  href="' . route('mahasiswa.grade.semhas', $daftar->id) . '" class="btn btn-xs btn-success" >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                     <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="16" y2="12" />
                     <line x1="12" x2="12.01" y1="8" y2="8" />
                   </svg>
                   Nilai</a>
                   ';
                    } else {
                        return '<a  href="' . route('mahasiswa.show.semhas', $daftar->id) . '" class="btn btn-xs btn-info" >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                     <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="16" y2="12" />
                     <line x1="12" x2="12.01" y1="8" y2="8" />
                   </svg>
                   Detail
                   </a>';
                    }
                })
                ->editColumn('status', function ($object) {
                    if ($object->status_pendaftaran == 'Menunggu Verifikasi') {
                        return '<div class="border border-primary border-1 rounded-pill fw-bolder text-primary">Menunggu Verifikasi</div>';
                    } elseif ($object->status_pendaftaran == 'Ditolak') {
                        return '<div class="border border-danger border-1 rounded-pill fw-bolder text-danger pt-2 pb-2">Ditolak</div>';
                    } elseif ($object->status_pendaftaran == 'Diterima') {
                        return '<div class="border border-success border-1 rounded-pill fw-bolder text-success pt-2 pb-2">Diterima</div>';
                    }
                })
                ->escapeColumns(['action'], ['status'],)
                ->make(true);
        }
        return view('mahasiswa.semhas.index');
    }

    public function mahasiswaCreate()
    {
        $mahasiswa = Mahasiswa::where('nim', Auth::user()->nim_nip)->first()->id;
        $judul = TugasAkhir::where('mahasiswa_id', $mahasiswa)->where('status', 'Diterima')->get();
        return view('mahasiswa.semhas.create', compact('judul'));
    }

    public function mahasiswaStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'proposal' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 101,
                'message' => $validator->errors()
            ]);
        } else {
            $mhs_id = Mahasiswa::where('nim', Auth::user()->nim_nip)->first()->id;
            $file = $request->file('proposal');
            $proposal = $file->getClientOriginalName();
            $file->move(public_path('uploads/Proposal'), $proposal);

            if ($request->hasfile('files')) {
                foreach ($request->file('files') as $file) {
                    $name = $file->getClientOriginalName();
                    $file->move(public_path('uploads/Assets'), $name);
                    $data[] = $name;
                }
                SeminarSidang::create([
                    'mahasiswa_id' => $mhs_id,
                    'tugas_akhir_id' => $request->judul,
                    'tanggal_pelaksanaan' => $request->tanggal,
                    'file_dokumen_ta' => $proposal,
                    'file_lampiran' => json_encode($data),
                    'tahapan_ta' => 'Seminar Hasil',
                    'prodi_id' => Auth::user()->prodi_id,
                ]);
            } else {
                SeminarSidang::create([
                    'mahasiswa_id' => $mhs_id,
                    'tugas_akhir_id' => $request->judul,
                    'tanggal_pelaksanaan' => $request->tanggal,
                    'file_dokumen_ta' => $proposal,
                    'tahapan_ta' => 'Seminar Hasil',
                    'prodi_id' => Auth::user()->prodi_id,
                ]);
            }
        }
        return redirect()
            ->route('mahasiswa.index.semhas')
            ->with('success', "Pendaftaran telah diterima");
    }

    public function mahasiswaEdit($id)
    {
        $sempro = SeminarSidang::where('id', $id)->get();
        $mahasiswa = Mahasiswa::where('nim', Auth::user()->nim_nip)->first()->id;
        $judul = TugasAkhir::where('mahasiswa_id', $mahasiswa)->where('status', 'Diterima')->get();
        return view('mahasiswa.semhas.edit', compact('sempro', 'judul'));
    }

    public function mahasiswaUpdate(Request $request, $id)
    {
        $validator = Validator::make($request->all(), []);
        if ($validator->fails()) {
            return response()->json([
                'status' => 101,
                'message' => $validator->errors()
            ]);
        } else {
            $dft = SeminarSidang::find($id);
            if ($request->hasfile('proposal')) {
                $exist_proposal = $dft['file_dokumen_ta'] = true;
                $file_folder = public_path('uploads/Proposal') . $exist_proposal;
                if (file_exists($file_folder)) {
                    unlink($file_folder);
                }
                $file = $request->file('proposal');
                $name = $file->getClientOriginalName();
                $file->move(public_path('uploads/Proposal'), $name);
                $proposal = $name;
                $dft->tugas_akhir_id = $request->judul;
                $dft->file_dokumen_ta = $proposal;
                $dft->tanggal_pelaksanaan = $request->tanggal;
                $dft->status_pendaftaran = "Menunggu Verifikasi";
                $dft->update();
            } else if ($request->hasfile('files')) {
                $exist_images = json_decode($dft['file_lampiran'], true);
                foreach ($exist_images as $exist_image) {
                    $file_path = public_path('uploads/Assets/') . $exist_image;
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                }
                foreach ($request->file('files') as $file) {
                    $name = uniqid() . '-' .  $file->getClientOriginalName();
                    $file->move(public_path('uploads/Assets'), $name);
                    $data[] = $name;
                }
                $dft->tugas_akhir_id = $request->judul;
                $dft->file_lampiran = json_encode($data);
                $dft->tanggal_pelaksanaan = $request->tanggal;
                $dft->status_pendaftaran = "Menunggu Verifikasi";
                $dft->update();
            } else {
                $dft->tugas_akhir_id = $request->judul;
                $dft->tanggal_pelaksanaan = $request->tanggal;
                $dft->status_pendaftaran = "Menunggu Verifikasi";
                $dft->update();
            }
        }
        return redirect()
            ->route('mahasiswa.index.semhas')
            ->with('success', "Pendaftaran berhasil diubah");
    }

    public function mahasiswaShow($id)
    {
        $sempro = SeminarSidang::where('id', $id)->get();
        return view('mahasiswa.semhas.show', compact('sempro'));
    }

    public function mahasiswaGrade($id)
    {
        $sempro = SeminarSidang::where('id', $id)->get();
        $standar = PassingGrade::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Hasil')->first()->nilai;
        $hasil = round((($sempro->sum('total_nilai_pembimbing_1') + $sempro->sum('total_nilai_pembimbing_2') + $sempro->sum('total_nilai_penguji_1') + $sempro->sum('total_nilai_penguji_2')) / 4), 2);
        return view('mahasiswa.semhas.grade', compact('sempro', 'standar', 'hasil'));
    }

    public function adminIndex()
    {
        if (request()->ajax()) {
            $data = SeminarSidang::select('*')
                ->whereRaw('prodi_id = ? AND tahapan_ta = ? AND (status_pendaftaran = ? OR status_pendaftaran = ? )', [
                    Auth::user()->prodi_id,
                    'Seminar Hasil',
                    'Ditolak',
                    'Menunggu Verifikasi',
                ])
                ->get();;
            return datatables()->of($data)
                ->addIndexColumn()
                ->editColumn('nama', function ($order) {
                    return Str::limit(Str::title($order->mahasiswa->nama_lengkap), 15);
                })
                ->editColumn('nim', function ($order) {
                    return $order->mahasiswa->nim;
                })
                ->editColumn('judul', function ($order) {
                    return Str::limit($order->tugasAkhir->judul, 50);
                })
                ->editColumn('created_at', function ($order) {
                    return $order->created_at->translatedformat('d F Y');
                })
                ->editColumn('action', function ($sol) {
                    return '<a href="' . route('admin.show.semhas', $sol->id) . '" class="btn btn-xs btn-info"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                    <circle cx="12" cy="12" r="10" />
                   <line x1="12" x2="12" y1="16" y2="12" />
                    <line x1="12" x2="12.01" y1="8" y2="8" />
                  </svg>Detail</a>';
                })
                ->editColumn('status', function ($object) {
                    if ($object->status_pendaftaran == 'Menunggu Verifikasi') {
                        return '<div class="border border-primary border-1 rounded-pill fw-bolder text-primary">Menunggu Verifikasi</div>';
                    } else {
                        return '<div class="border border-danger border-1 rounded-pill fw-bolder text-danger pt-2 pb-2">Ditolak</div>';
                    }
                })
                ->escapeColumns(['action'], ['status'])

                ->make(true);
        }
        return view('admin.semhas.index');
    }

    public function adminShow($id)
    {
        $sempro = SeminarSidang::where('id', $id)->get();
        return view('admin.semhas.show', compact('sempro'));
    }

    public function adminIndexPenerimaan()
    {
        if (request()->ajax()) {
            $data = SeminarSidang::select('*')->where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Hasil')->where('status_pendaftaran', 'Diterima')->get();
            return datatables()->of($data)
                ->addIndexColumn()
                ->editColumn('nama', function ($order) {
                    return Str::limit(Str::title($order->mahasiswa->nama_lengkap), 15);
                })
                ->editColumn('nim', function ($order) {
                    return $order->mahasiswa->nim;
                })
                ->editColumn('judul', function ($order) {
                    return Str::limit($order->tugasAkhir->judul, 50);
                })
                ->editColumn('action', function ($sol) {
                    return '<a href="' . route('admin.show.penerimaan.semhas', $sol->id) . '" class="btn btn-xs btn-info"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                    <circle cx="12" cy="12" r="10" />
                   <line x1="12" x2="12" y1="16" y2="12" />
                    <line x1="12" x2="12.01" y1="8" y2="8" />
                  </svg> Detail</a>';
                })
                ->editColumn('detail', function ($order) {
                    if ($order->tanggal_pelaksanaan != null & $order->tempat_pelaksanaan != null) {
                        return $order->tempat_pelaksanaan . ' / ' . Carbon::parse($order->tanggal_pelaksanaan)->format('d F Y');
                    } elseif ($order->tanggal_pelaksanaan != null) {
                        return Carbon::parse($order->tanggal_pelaksanaan)->format('d F Y');
                    }
                })
                ->addColumn(
                    'checkbox',
                    '<div class="form-check form-check-info d-block">
                    <input type="checkbox" name="student_checkbox[]" class="student_checkbox form-check-input btn-info " value="{{$id}}" />
                    </div>'
                )
                ->escapeColumns(['action'], ['checkbox'])

                ->make(true);
        }
        return view('admin.semhas.index');
    }

    public function adminShowPenerimaan($id)
    {
        $sempro = SeminarSidang::where('id', $id)->get();
        return view('admin.semhas.show', compact('sempro'));
    }

    public function adminBeritaAcara($id)
    {
        $sempro = SeminarSidang::where('id', $id)->get();
        $standar = PassingGrade::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Hasil')->first()->nilai;
        $tugas_akhir_id = SeminarSidang::where('id', $id)->pluck('tugas_akhir_id');
        $dosen_pembimbing_1_id = TugasAkhir::where('id', $tugas_akhir_id)->pluck('dosen_pembimbing_1_id');
        $dosen_pembimbing_2_id = TugasAkhir::where('id', $tugas_akhir_id)->pluck('dosen_pembimbing_2_id');
        $dosen_pembimbing_1 = Dosen::where('id', $dosen_pembimbing_1_id)->first()->id;
        $dosen_pembimbing_2 = Dosen::where('id', $dosen_pembimbing_2_id)->first()->id;

        $dosen_penguji_1_id = TugasAkhir::where('id', $tugas_akhir_id)->pluck('dosen_penguji_1_id');
        $dosen_penguji_1 = Dosen::where('id', $dosen_penguji_1_id)->first()->id;

        $dosen_penguji_2_id = TugasAkhir::where('id', $tugas_akhir_id)->pluck('dosen_penguji_2_id');
        $dosen_penguji_2 = Dosen::where('id', $dosen_penguji_2_id)->first()->id;
        //nilai
        $seminar = SeminarSidang::where('id', $id)->first()->id;

        $penilaian_pembimbing_1 = Penilaian::where('seminar_sidang_id', $seminar)->where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen_pembimbing_1_id)->get();
        $nilai_pembimbing_1 = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen_pembimbing_1)->where('seminar_sidang_id', $id)->pluck('nilai');
        $bobot_pembimbing_1 = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen_pembimbing_1)->where('seminar_sidang_id', $id)->pluck('terbobot');


        $penilaian_pembimbing_2 = Penilaian::where('seminar_sidang_id', $seminar)->where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen_pembimbing_2_id)->get();
        $nilai_pembimbing_2 = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen_pembimbing_2)->where('seminar_sidang_id', $id)->pluck('nilai');
        $bobot_pembimbing_2 = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen_pembimbing_2)->where('seminar_sidang_id', $id)->pluck('terbobot');


        $penilaian_penguji_1 = Penilaian::where('seminar_sidang_id', $seminar)->where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen_penguji_1_id)->get();
        $nilai_penguji_1 = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen_penguji_1)->where('seminar_sidang_id', $id)->pluck('nilai');
        $bobot_penguji_1 = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen_penguji_1)->where('seminar_sidang_id', $id)->pluck('terbobot');

        $penilaian_penguji_2 = Penilaian::where('seminar_sidang_id', $seminar)->where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen_penguji_2_id)->get();
        $nilai_penguji_2 = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen_penguji_2)->where('seminar_sidang_id', $id)->pluck('nilai');
        $bobot_penguji_2 = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen_penguji_2)->where('seminar_sidang_id', $id)->pluck('terbobot');

        $mahasiswa_id = SeminarSidang::where('id', $id)->first()->mahasiswa_id;
        $kaprodi_user_id =  DB::table('role_user')->where('role_id', 7)->get()->pluck('user_id');
        $dosen = Dosen::whereIn('user_id', $kaprodi_user_id)->where('prodi_id', Auth::user()->prodi_id)->get();
        $mahasiswa_nim = Mahasiswa::where('id', $mahasiswa_id)->first()->nim;
        $mahasiswa_name = Str::title(Str::words(Mahasiswa::where('id', $mahasiswa_id)->first()->nama_lengkap, 2, ''));
        $pdf = PDF::setOptions(['isRemoteEnabled' => true])->loadview(
            'admin.semhas.beritaacara',
            compact(
                'sempro',
                'standar',
                'dosen',
                'penilaian_pembimbing_1',
                'bobot_pembimbing_1',
                'nilai_pembimbing_1',
                'penilaian_pembimbing_2',
                'bobot_pembimbing_2',
                'nilai_pembimbing_2',
                'penilaian_penguji_1',
                'bobot_penguji_1',
                'nilai_penguji_1',
                'penilaian_penguji_2',
                'bobot_penguji_2',
                'nilai_penguji_2'
            )
        )->setPaper('A4');;
        return $pdf->stream('BA-Semhas-' . $mahasiswa_name . '-' . $mahasiswa_nim . '.pdf');
    }

    public function dosenIndex()
    {
        $dosen = Dosen::where('nip_nidk', Auth::user()->nim_nip)->first()->id;
        $tugas = TugasAkhir::where('status', 'Diterima')
            ->where('dosen_pembimbing_1_id', $dosen)
            ->orwhere('dosen_pembimbing_2_id', $dosen)
            ->orwhere('dosen_penguji_1_id', $dosen)
            ->orwhere('dosen_penguji_2_id', $dosen)
            ->get()->pluck('id');
        $coba = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->get()->pluck('seminar_sidang_id')->unique();
        if (request()->ajax()) {
            $data = SeminarSidang::select('*')
                ->where('status_pendaftaran', 'Diterima')
                ->where('prodi_id', Auth::user()->prodi_id)
                ->where('tahapan_ta', 'Seminar Hasil')
                ->where(function ($query) use ($coba) {
                    $query->whereNotIn('id', $coba);
                })
                ->whereIn('tugas_akhir_id', $tugas)
                ->get();

            return datatables()->of($data)
                ->addIndexColumn()
                ->editColumn('nama', function ($order) {
                    return Str::limit(Str::title($order->mahasiswa->nama_lengkap), 15);
                })
                ->editColumn('nim', function ($order) {
                    return $order->mahasiswa->nim;
                })
                ->editColumn('judul', function ($order) {
                    return Str::limit($order->tugasAkhir->judul, 50);
                })
                ->editColumn('detail', function ($order) {
                    if ($order->tanggal_pelaksanaan != null & $order->tempat_pelaksanaan != null & $order->jam_pelaksanaan != null) {
                        return $order->tempat_pelaksanaan . '/ ' . Carbon::parse($order->tanggal_pelaksanaan)->translatedformat('d F Y') . '/ ' . Carbon::parse($order->jam_pelaksanaan)->translatedformat('H:i');
                    } elseif ($order->tanggal_pelaksanaan != null & $order->tempat_pelaksanaan != null) {
                        return $order->tempat_pelaksanaan . ' / ' . Carbon::parse($order->tanggal_pelaksanaan)->translatedformat('d F Y');
                    } elseif ($order->tanggal_pelaksanaan != null) {
                        return Carbon::parse($order->tanggal_pelaksanaan)->translatedformat('d F Y');
                    } else {
                        return '-';
                    }
                })
                ->editColumn('action', function ($sol) {
                    return '<a href="' . route('dosen.show.semhas', $sol->id) . '" class="btn btn-xs btn-info"> 
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" x2="12" y1="16" y2="12" />
                            <line x1="12" x2="12.01" y1="8" y2="8" />
                            </svg>
                            Detail
                            </a>
                            <a href="' . route('dosen.grade.create.semhas', $sol->id) . '" class="btn btn-xs btn-success">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                              <rect height="18" rx="2" ry="2" width="18" x="3" y="3" />
                              <rect height="9" width="3" x="7" y="7" />
                              <rect height="5" width="3" x="14" y="7" />
                            </svg> 
                            Nilai
                            </a>';
                })
                ->escapeColumns(['action'])
                ->make(true);
        }
        return view('dosen.semhas.index');
    }

    public function dosenShow($id)
    {
        $sempro = SeminarSidang::where('id', $id)->get();
        return view('dosen.semhas.show', compact('sempro'));
    }

    public function dosenGradeCreate($id)
    {
        $sempro = SeminarSidang::where('id', $id)->get();
        $parameter = ParameterPenilaian::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Hasil')->get();
        return view('dosen.semhas.grade', compact('sempro', 'parameter'));
    }

    public function dosenGradeStore(Request $request, $id)
    {
        $dft = SeminarSidang::find($id);
        $sem = SeminarSidang::find($id)->where('id', $id)->first()->tugas_akhir_id;
        $dosen = Dosen::where('nip_nidk', Auth::user()->nim_nip)->first()->id;
        $sim = SeminarSidang::find($id)->where('id', $id)->first()->id;
        $mahasiswa = SeminarSidang::find($id)->where('id', $id)->first()->mahasiswa_id;
        $parameter = ParameterPenilaian::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Hasil')->pluck('id');
        foreach ($parameter as $index => $parameter_id) {
            Penilaian::create([
                'dosen_id' => $dosen,
                'mahasiswa_id' => $mahasiswa,
                'prodi_id' => Auth::user()->prodi_id,
                'seminar_sidang_id' => $sim,
                'parameter_penilaian_id' => $parameter_id,
                'nilai' => $request->nilai[$index],
                'terbobot' => $request->hasil[$index],
            ]);
        }

        if (TugasAkhir::where('id', $sem)->where('dosen_pembimbing_1_id', $dosen)->exists()) {
            if ($request->deskripsi === null) {
                $dft->catatan_ta_pembimbing_1 = null;
                $dft->total_nilai_pembimbing_1 = $request->result;
                $dft->update();
            } else {
                $dft->catatan_ta_pembimbing_1 = $request->deskripsi;
                $dft->total_nilai_pembimbing_1 = $request->result;
                $dft->update();
            }
        } else if (TugasAkhir::where('id', $sem)->where('dosen_pembimbing_2_id', $dosen)->exists()) {
            if ($request->deskripsi === null) {
                $dft->catatan_ta_pembimbing_2 = null;
                $dft->total_nilai_pembimbing_2 = $request->result;
                $dft->update();
            } else {
                $dft->catatan_ta_pembimbing_2 = $request->deskripsi;
                $dft->total_nilai_pembimbing_2 = $request->result;
                $dft->update();
            }
        } else if (TugasAkhir::where('id', $sem)->where('dosen_penguji_1_id', $dosen)->exists()) {
            if ($request->deskripsi === null) {
                $dft->catatan_ta_penguji_1 = null;
                $dft->total_nilai_penguji_1 = $request->result;
                $dft->update();
            } else {
                $dft->catatan_ta_penguji_1 = $request->deskripsi;
                $dft->total_nilai_penguji_1 = $request->result;
                $dft->update();
            }
        } else if (TugasAkhir::where('id', $sem)->where('dosen_penguji_2_id', $dosen)->exists()) {
            if ($request->deskripsi === null) {
                $dft->catatan_ta_penguji_2 = null;
                $dft->total_nilai_penguji_2 = $request->result;
                $dft->update();
            } else {
                $dft->catatan_ta_penguji_2 = $request->deskripsi;
                $dft->total_nilai_penguji_2 = $request->result;
                $dft->update();
            }
        }
        return redirect()
            ->route('dosen.index.semhas')
            ->with('success', "Penilaian berhasil disimpan");
    }

    public function dosenIndexRiwayat()
    {
        $dosen = Dosen::where('nip_nidk', Auth::user()->nim_nip)->first()->id;
        $tugas = TugasAkhir::where('dosen_pembimbing_1_id', $dosen)->orwhere('dosen_pembimbing_2_id', $dosen)->orwhere('dosen_penguji_1_id', $dosen)->orwhere('dosen_penguji_2_id', $dosen)->get()->pluck('id');
        $coba1 = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->get()->pluck('seminar_sidang_id')->unique();
        if (request()->ajax()) {
            $data = SeminarSidang::select('*')
                ->where('status_pendaftaran', 'Diterima')
                ->where('prodi_id', Auth::user()->prodi_id)
                ->where('tahapan_ta', 'Seminar Hasil')
                ->where(function ($query) use ($coba1) {
                    $query->whereIn('id', $coba1);
                })
                ->whereIn('tugas_akhir_id', $tugas)
                ->get();
            return datatables()->of($data)
                ->addIndexColumn()
                ->editColumn('nama', function ($order) {
                    return Str::limit(Str::title($order->mahasiswa->nama_lengkap), 15);
                })
                ->editColumn('nim', function ($order) {
                    return $order->mahasiswa->nim;
                })
                ->editColumn('judul', function ($order) {
                    return Str::limit($order->tugasAkhir->judul, 50);
                })
                ->editColumn('detail', function ($order) {
                    if ($order->tanggal_pelaksanaan != null & $order->tempat_pelaksanaan != null & $order->jam_pelaksanaan != null) {
                        return $order->tempat_pelaksanaan . '/ ' . Carbon::parse($order->tanggal_pelaksanaan)->translatedformat('d F Y') . '/ ' . Carbon::parse($order->jam_pelaksanaan)->translatedformat('H:i');
                    } elseif ($order->tanggal_pelaksanaan != null & $order->tempat_pelaksanaan != null) {
                        return $order->tempat_pelaksanaan . ' / ' . Carbon::parse($order->tanggal_pelaksanaan)->translatedformat('d F Y');
                    } elseif ($order->tanggal_pelaksanaan != null) {
                        return Carbon::parse($order->tanggal_pelaksanaan)->translatedformat('d F Y');
                    } else {
                        return '-';
                    }
                })
                ->editColumn('action', function ($sol) {
                    return '<a href="' . route('dosen.show.riwayat.semhas', $sol->id) . '" class="btn btn-xs btn-info"> 
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" x2="12" y1="16" y2="12" />
                            <line x1="12" x2="12.01" y1="8" y2="8" />
                            </svg>
                            Detail
                            </a>
                            <a href="' . route('dosen.show.grade.riwayat.semhas', $sol->id) . '" class="btn btn-xs btn-success">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                              <rect height="18" rx="2" ry="2" width="18" x="3" y="3" />
                              <rect height="9" width="3" x="7" y="7" />
                              <rect height="5" width="3" x="14" y="7" />
                            </svg> 
                            Nilai
                            </a>';
                })
                ->escapeColumns(['action'])
                ->make(true);
        }

        return view('dosen.semhas.index');
    }

    public function dosenShowRiwayat($id)
    {
        $sempro = SeminarSidang::where('id', $id)->get();
        return view('dosen.semhas.show', compact('sempro'));
    }

    public function dosenGradeShow($id)
    {
        $dosen = Dosen::where('nip_nidk', Auth::user()->nim_nip)->first()->id;
        $sempro = SeminarSidang::where('id', $id)->get();
        $seminar = SeminarSidang::where('id', $id)->first()->id;
        $penilaian = Penilaian::where('seminar_sidang_id', $seminar)->where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->get();
        $parameter_penilaian = Penilaian::where('seminar_sidang_id', $seminar)->where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->get()->pluck('parameter_penilaian_id');
        $parameter = ParameterPenilaian::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Hasil')->whereIn('id', $parameter_penilaian)->get()->pluck('persentase');
        $nilai = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->where('seminar_sidang_id', $id)->pluck('nilai');
        $terbobot = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->where('seminar_sidang_id', $id)->pluck('terbobot');
        $total = $nilai->map(function ($item, $key) use ($parameter) {
            return $item * $parameter[$key] / 100;
        })->sum();
        $pembimbing_1 = SeminarSidang::where('id', $id)->where('total_nilai_pembimbing_1', $total)->exists();
        $pembimbing_2 = SeminarSidang::where('id', $id)->where('total_nilai_pembimbing_2', $total)->exists();
        $penguji_1 = SeminarSidang::where('id', $id)->where('total_nilai_penguji_1', $total)->exists();
        $penguji_2 = SeminarSidang::where('id', $id)->where('total_nilai_penguji_2', $total)->exists();
        return view('dosen.semhas.grade', compact('sempro', 'parameter', 'penilaian', 'nilai', 'terbobot', 'total', 'pembimbing_1', 'pembimbing_2', 'penguji_1', 'penguji_2'));
    }

    public function dosenGradeEdit($id)
    {
        $ubah = ParameterPenilaian::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Hasil')->get();
        $dosen = Dosen::where('nip_nidk', Auth::user()->nim_nip)->first()->id;
        $sempro = SeminarSidang::where('id', $id)->get();
        $seminar = SeminarSidang::where('id', $id)->first()->id;
        $penilaian = Penilaian::where('seminar_sidang_id', $seminar)->where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->get();
        $parameter_penilaian = Penilaian::where('seminar_sidang_id', $seminar)->where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->get()->pluck('parameter_penilaian_id');
        $parameter = ParameterPenilaian::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Hasil')->get()->pluck('persentase');
        $nilai = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->where('seminar_sidang_id', $id)->pluck('nilai');
        $terbobot = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->where('seminar_sidang_id', $id)->pluck('terbobot');
        $total = $nilai->map(function ($item, $key) use ($parameter) {
            return $item * $parameter[$key] / 100;
        })->sum();
        $pembimbing_1 = SeminarSidang::where('id', $id)->where('total_nilai_pembimbing_1', $total)->exists();
        $pembimbing_2 = SeminarSidang::where('id', $id)->where('total_nilai_pembimbing_2', $total)->exists();
        $penguji_1 = SeminarSidang::where('id', $id)->where('total_nilai_penguji_1', $total)->exists();
        $penguji_2 = SeminarSidang::where('id', $id)->where('total_nilai_penguji_2', $total)->exists();
        return view('dosen.semhas.edit', compact('sempro', 'ubah', 'parameter', 'penilaian', 'nilai', 'terbobot', 'total', 'pembimbing_1', 'pembimbing_2', 'penguji_1', 'penguji_2'));
    }

    public function dosenGradeUpdate(Request $request, $id)
    {
        $dft = SeminarSidang::find($id);
        $sem = SeminarSidang::find($id)->where('id', $id)->first()->tugas_akhir_id;
        $dosen = Dosen::where('nip_nidk', Auth::user()->nim_nip)->first()->id;
        $sim = SeminarSidang::find($id)->where('id', $id)->first()->id;
        $mahasiswa = SeminarSidang::find($id)->where('id', $id)->first()->mahasiswa_id;
        $parameter = ParameterPenilaian::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Hasil')->pluck('id');

        foreach ($parameter as $index => $parameter_id) {
            $penilaian = Penilaian::where([
                ['seminar_sidang_id', $sim],
                ['parameter_penilaian_id', $parameter_id],
            ])->first();

            if ($penilaian) {
                $penilaian->nilai = $request->nilai[$index];
                $penilaian->terbobot = $request->hasil[$index];
                $penilaian->save();
            } else {
                Penilaian::create([
                    'dosen_id' => $dosen,
                    'mahasiswa_id' => $mahasiswa,
                    'prodi_id' => Auth::user()->prodi_id,
                    'seminar_sidang_id' => $sim,
                    'parameter_penilaian_id' => $parameter_id,
                    'nilai' => $request->nilai[$index],
                    'terbobot' => $request->hasil[$index],
                ]);
            }
        }

        if (TugasAkhir::where('id', $sem)->where('dosen_pembimbing_1_id', $dosen)->exists()) {
            if ($request->deskripsi === null) {
                $dft->catatan_ta_pembimbing_1 = null;
                $dft->total_nilai_pembimbing_1 = $request->result;
                $dft->update();
            } else {
                $dft->catatan_ta_pembimbing_1 = $request->deskripsi;
                $dft->total_nilai_pembimbing_1 = $request->result;
                $dft->update();
            }
        } else if (TugasAkhir::where('id', $sem)->where('dosen_pembimbing_2_id', $dosen)->exists()) {
            if ($request->deskripsi === null) {
                $dft->catatan_ta_pembimbing_2 = null;
                $dft->total_nilai_pembimbing_2 = $request->result;
                $dft->update();
            } else {
                $dft->catatan_ta_pembimbing_2 = $request->deskripsi;
                $dft->total_nilai_pembimbing_2 = $request->result;
                $dft->update();
            }
        } else if (TugasAkhir::where('id', $sem)->where('dosen_penguji_1_id', $dosen)->exists()) {
            if ($request->deskripsi === null) {
                $dft->catatan_ta_penguji_1 = null;
                $dft->total_nilai_penguji_1 = $request->result;
                $dft->update();
            } else {
                $dft->catatan_ta_penguji_1 = $request->deskripsi;
                $dft->total_nilai_penguji_1 = $request->result;
                $dft->update();
            }
        } else if (TugasAkhir::where('id', $sem)->where('dosen_penguji_2_id', $dosen)->exists()) {
            if ($request->deskripsi === null) {
                $dft->catatan_ta_penguji_2 = null;
                $dft->total_nilai_penguji_2 = $request->result;
                $dft->update();
            } else {
                $dft->catatan_ta_penguji_2 = $request->deskripsi;
                $dft->total_nilai_penguji_2 = $request->result;
                $dft->update();
            }
        }
        if (SeminarSidang::find($id)->total_nilai_pembimbing_1 != null && SeminarSidang::find($id)->total_nilai_pembimbing_2 != null && SeminarSidang::find($id)->total_nilai_penguji_1 != null && SeminarSidang::find($id)->total_nilai_penguji_2 != null) {
            $dft->total_nilai_akhir = round((($dft->total_nilai_pembimbing_1 + $dft->total_nilai_pembimbing_2 + $dft->total_nilai_penguji_1 + $dft->total_nilai_penguji_2) / 4), 2);
            $dft->update();
        }
        return redirect()->route('dosen.index.riwayat.semhas')
            ->with('success', "Penilaian berhasil diperbarui");
    }
}
