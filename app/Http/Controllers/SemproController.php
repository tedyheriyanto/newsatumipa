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
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Illuminate\Support\Facades\App;
use Dompdf\Options;
use Illuminate\Support\Facades\DB;

class SemproController extends Controller
{
    public function adminIndex()
    {
        if (request()->ajax()) {
            $data = SeminarSidang::select('*')
                ->whereRaw('prodi_id = ? AND tahapan_ta = ? AND (status_pendaftaran = ? OR status_pendaftaran = ? )', [
                    Auth::user()->prodi_id,
                    'Seminar Proposal',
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
                ->addColumn('action', function ($sol) {
                    return '<a href="' . route('admin.show.sempro', $sol->id) . '" class="btn btn-xs btn-info">
                    <svg fill="#ffffff" width="10px" height="10px" viewBox="0 0 2200 2200" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M960 0c530.193 0 960 429.807 960 960s-429.807 960-960 960S0 1490.193 0 960 429.807 0 960 0Zm0 101.053c-474.384 0-858.947 384.563-858.947 858.947S485.616 1818.947 960 1818.947 1818.947 1434.384 1818.947 960 1434.384 101.053 960 101.053Zm-42.074 626.795c-85.075 39.632-157.432 107.975-229.844 207.898-10.327 14.249-10.744 22.907-.135 30.565 7.458 5.384 11.792 3.662 22.656-7.928 1.453-1.562 1.453-1.562 2.94-3.174 9.391-10.17 16.956-18.8 33.115-37.565 53.392-62.005 79.472-87.526 120.003-110.867 35.075-20.198 65.9 9.485 60.03 47.471-1.647 10.664-4.483 18.534-11.791 35.432-2.907 6.722-4.133 9.646-5.496 13.23-13.173 34.63-24.269 63.518-47.519 123.85l-1.112 2.886c-7.03 18.242-7.03 18.242-14.053 36.48-30.45 79.138-48.927 127.666-67.991 178.988l-1.118 3.008a10180.575 10180.575 0 0 0-10.189 27.469c-21.844 59.238-34.337 97.729-43.838 138.668-1.484 6.37-1.484 6.37-2.988 12.845-5.353 23.158-8.218 38.081-9.82 53.42-2.77 26.522-.543 48.24 7.792 66.493 9.432 20.655 29.697 35.43 52.819 38.786 38.518 5.592 75.683 5.194 107.515-2.048 17.914-4.073 35.638-9.405 53.03-15.942 50.352-18.932 98.861-48.472 145.846-87.52 41.11-34.26 80.008-76 120.788-127.872 3.555-4.492 3.555-4.492 7.098-8.976 12.318-15.707 18.352-25.908 20.605-36.683 2.45-11.698-7.439-23.554-15.343-19.587-3.907 1.96-7.993 6.018-14.22 13.872-4.454 5.715-6.875 8.77-9.298 11.514-9.671 10.95-19.883 22.157-30.947 33.998-18.241 19.513-36.775 38.608-63.656 65.789-13.69 13.844-30.908 25.947-49.42 35.046-29.63 14.559-56.358-3.792-53.148-36.635 2.118-21.681 7.37-44.096 15.224-65.767 17.156-47.367 31.183-85.659 62.216-170.048 13.459-36.6 19.27-52.41 26.528-72.201 21.518-58.652 38.696-105.868 55.04-151.425 20.19-56.275 31.596-98.224 36.877-141.543 3.987-32.673-5.103-63.922-25.834-85.405-22.986-23.816-55.68-34.787-96.399-34.305-45.053.535-97.607 15.256-145.963 37.783Zm308.381-388.422c-80.963-31.5-178.114 22.616-194.382 108.33-11.795 62.124 11.412 115.76 58.78 138.225 93.898 44.531 206.587-26.823 206.592-130.826.005-57.855-24.705-97.718-70.99-115.729Z" fill-rule="evenodd"></path> </g></svg>
                   Detail</a>';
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
        return view('admin.sempro.index');
    }

    public function adminShow($id)
    {

        $sempro = SeminarSidang::where('id', $id)->get();

        return view('admin.sempro.show', compact('sempro'));
    }

    public function adminIndexPenerimaan()
    {
        if (request()->ajax()) {
            $data = SeminarSidang::select('*')->where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Proposal')->where('status_pendaftaran', 'Diterima')->get();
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
                    return '<a href="' . route('admin.show.penerimaan.sempro', $sol->id) . '" class="btn btn-xs btn-info"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                    <circle cx="12" cy="12" r="10" />
                   <line x1="12" x2="12" y1="16" y2="12" />
                    <line x1="12" x2="12.01" y1="8" y2="8" />
                  </svg> Detail</a>';
                })
                ->editColumn('detail', function ($order) {
                    if ($order->tanggal_pelaksanaan != null & $order->tempat_pelaksanaan != null & $order->jam_pelaksanaan != null) {
                        return $order->tempat_pelaksanaan . '/ ' . Carbon::parse($order->tanggal_pelaksanaan)->translatedformat('d F Y') . '/ ' . Carbon::parse($order->jam_pelaksanaan)->translatedformat('H:i');
                    } elseif ($order->tanggal_pelaksanaan != null & $order->tempat_pelaksanaan != null) {
                        return $order->tempat_pelaksanaan . ' / ' . Carbon::parse($order->tanggal_pelaksanaan)->translatedformat('d F Y');
                    } elseif ($order->tanggal_pelaksanaan != null) {
                        return Carbon::parse($order->tanggal_pelaksanaan)->translatedformat('d F Y');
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
        return view('admin.sempro.index');
    }

    public function adminShowPenerimaan($id)
    {
        $sempro = SeminarSidang::where('id', $id)->get();
        return view('admin.sempro.show', compact('sempro'));
    }

    public function adminBeritaAcara($id)
    {
        $sempro = SeminarSidang::where('id', $id)->get();
        $mahasiswa_id = SeminarSidang::where('id', $id)->first()->mahasiswa_id;
        $mahasiswa_nim = Mahasiswa::where('id', $mahasiswa_id)->first()->nim;
        $kaprodi_user_id =  DB::table('role_user')->where('role_id', 7)->get()->pluck('user_id');
        $dosen = Dosen::whereIn('user_id', $kaprodi_user_id)->where('prodi_id', Auth::user()->prodi_id)->get();
        $standar = PassingGrade::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Proposal')->first()->nilai;
        $mahasiswa_name = Str::title(Str::words(Mahasiswa::where('id', $mahasiswa_id)->first()->nama_lengkap, 2, ''));
        $pdf = PDF::setOptions(['isRemoteEnabled' => true])->loadview('admin.sempro.beritaacara', compact('sempro', 'dosen', 'standar'))->setPaper('A4');;
        return $pdf->stream('BA-Sempro-' . $mahasiswa_name . '-' . $mahasiswa_nim . '.pdf');
    }

    public function mahasiswaIndex(Request $request)
    {
        $mahasiswa = Mahasiswa::where('nim', Auth::user()->nim_nip)->first()->id;
        if ($request->ajax()) {
            $data = SeminarSidang::select('*')->where('mahasiswa_id', $mahasiswa)->where('tahapan_ta', 'Seminar Proposal')->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->editColumn('judul', function ($order) {
                    return Str::limit($order->tugasAkhir->judul, 100);
                })
                // ->editColumn('hasil', function ($order) {
                //     if ($order->total_nilai_pembimbing_1 != null & $order->total_nilai_pembimbing_2 != null & $order->total_nilai_penguji_1 != null & $order->total_nilai_penguji_2 != null) {
                //         $hasil = ($order->total_nilai_pembimbing_1 + $order->total_nilai_pembimbing_2 + $order->total_nilai_penguji_1 + $order->total_nilai_penguji_2) / 4;
                //         $grade = PassingGrade::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Proposal')->first()->nilai;
                //         if ($hasil < $grade) {
                //             return '<div class="p-2 bg-danger bg-gradient text-white rounded">Tidak Lulus</div>';
                //         } else {
                //             return '<div class="p-2 bg-success bg-gradient text-white rounded">Lulus</div>';
                //         }
                //     }
                // })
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
                        return '<a  href="' . route('mahasiswa.show.sempro', $daftar->id) . '" class="btn btn-xs btn-info vertical-center" >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                         <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="16" y2="12" />
                         <line x1="12" x2="12.01" y1="8" y2="8" />
                       </svg>
                       Detail</a>
                            <a href="' . route('mahasiswa.edit.sempro', $daftar->id) . '" class="btn btn-xs btn-warning">
                         <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                         <path d="M12 20h9" />
                         <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                       </svg>Ubah</a>
                         <a id="' . $daftar->id . '" class="btn btn-xs btn-danger delete">
                         <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                           <polyline points="3 6 5 6 21 6" />
                           <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                           <line x1="10" x2="10" y1="11" y2="17" />
                           <line x1="14" x2="14" y1="11" y2="17" />
                         </svg>
                         Hapus</a>
                         ';
                    } elseif ($daftar->status_pendaftaran == 'Ditolak') {
                        return '<a  href="' . route('mahasiswa.show.sempro', $daftar->id) . '" class="btn btn-xs btn-info vertical-center" >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                         <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="16" y2="12" />
                         <line x1="12" x2="12.01" y1="8" y2="8" />
                       </svg>
                       Detail</a>
                            <a href="' . route('mahasiswa.edit.sempro', $daftar->id) . '" class="btn btn-xs btn-warning">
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
                    } else if ($daftar->status_pendaftaran == 'Diterima' & $daftar->total_nilai_pembimbing_1 != null & $daftar->total_nilai_pembimbing_2 != null & $daftar->total_nilai_penguji_1 != null & $daftar->total_nilai_penguji_2 != null) {
                        return '<a  href="' . route('mahasiswa.show.sempro', $daftar->id) . '" class="btn btn-xs btn-info" >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                     <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="16" y2="12" />
                     <line x1="12" x2="12.01" y1="8" y2="8" />
                   </svg>
                   Detail
                   </a>
                   <a  href="' . route('mahasiswa.grade.sempro', $daftar->id) . '" class="btn btn-xs btn-success" >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                     <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="16" y2="12" />
                     <line x1="12" x2="12.01" y1="8" y2="8" />
                   </svg>
                   Nilai</a>
                   ';
                    } else {
                        return '<a  href="' . route('mahasiswa.show.sempro', $daftar->id) . '" class="btn btn-xs btn-info" >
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
        return view('mahasiswa.sempro.index');
    }

    public function mahasiswaCreate()
    {
        $mahasiswa = Mahasiswa::where('nim', Auth::user()->nim_nip)->first()->id;
        $daftar = TugasAkhir::where('mahasiswa_id', $mahasiswa)->where('status', 'Diterima')->get();
        return view('mahasiswa.sempro.create', compact('daftar'));
    }

    public function mahasiswaStore(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'proposal' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status_pendaftaran' => 101,
                'message' => $validator->errors()
            ]);
        } else {
            $mhs_id = Mahasiswa::where('nim', Auth::user()->nim_nip)->first()->id;
            $tgs_id = TugasAkhir::where('judul', $request->judul)->first()->id;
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
                    'tugas_akhir_id' => $tgs_id,
                    'tanggal_pelaksanaan' => $request->tanggal,
                    'file_dokumen_ta' => $proposal,
                    'file_lampiran' => json_encode($data),
                    'tahapan_ta' => 'Seminar Proposal',
                    'prodi_id' => Auth::user()->prodi_id,

                ]);
            } else {
                SeminarSidang::create([
                    'mahasiswa_id' => $mhs_id,
                    'tugas_akhir_id' => $tgs_id,
                    'tanggal_pelaksanaan' => $request->tanggal,
                    'file_dokumen_ta' => $proposal,
                    'tahapan_ta' => 'Seminar Proposal',
                    'prodi_id' => Auth::user()->prodi_id,

                ]);
            }
        }
        return redirect()
            ->route('mahasiswa.index.sempro')
            ->with('success', "Pendaftaran telah diterima");
    }

    public function mahasiswaShow($id)
    {
        $sempro = SeminarSidang::where('id', $id)->get();
        return view('mahasiswa.sempro.show', compact('sempro'));
    }

    public function mahasiswaGrade($id)
    {
        $sempro = SeminarSidang::where('id', $id)->get();
        $standar = PassingGrade::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Proposal')->first()->nilai;
        $hasil = round((($sempro->sum('total_nilai_pembimbing_1') + $sempro->sum('total_nilai_pembimbing_2') + $sempro->sum('total_nilai_penguji_1') + $sempro->sum('total_nilai_penguji_2')) / 4), 2);
        return view('mahasiswa.sempro.grade', compact('sempro', 'standar', 'hasil'));
    }

    public function mahasiswaEdit($id)
    {
        $sempro = SeminarSidang::where('id', $id)->get();
        $mahasiswa = Mahasiswa::where('nim', Auth::user()->nim_nip)->first()->id;
        $daftar = TugasAkhir::where('mahasiswa_id', $mahasiswa)->where('status', 'Diterima')->get();
        return view('mahasiswa.sempro.edit', compact('sempro', 'daftar'));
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
            $tgs_id = TugasAkhir::where('id', $request->judul)->first()->id;
            $exist_proposal = $dft['file_dokumen_ta'] = true;
            $file_folder = public_path('uploads/Proposal') . $exist_proposal;
            if (file_exists($file_folder)) {
                unlink($file_folder);
            }
            $file = $request->file('proposal');
            $name = $file->getClientOriginalName();
            $file->move(public_path('uploads/Proposal'), $name);
            $proposal = $name;

            if ($request->hasfile('files')) {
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
                $dft->tugas_akhir_id = $tgs_id;
                $dft->file_dokumen_ta = $proposal;
                $dft->file_lampiran = json_encode($data);
                $dft->tanggal_pelaksanaan = $request->tanggal;
                $dft->status_pendaftaran = "Menunggu Verifikasi";
                $dft->update();
            } else {
                $dft->tugas_akhir_id = $tgs_id;
                $dft->file_dokumen_ta = $proposal;
                $dft->tanggal_pelaksanaan = $request->tanggal;
                $dft->status_pendaftaran = "Menunggu Verifikasi";
                $dft->update();
            }
        }

        return redirect()
            ->route('mahasiswa.index.sempro')
            ->with('success', "Pendaftaran berhasil diubah");
    }



    public function dosenIndex()
    {
        $dosen = Dosen::where('nip_nidk', Auth::user()->nim_nip)->first()->id;
        $tugas = TugasAkhir::where('status', 'Diterima')
            ->where('dosen_pembimbing_1_id', $dosen)
            ->orwhere('dosen_pembimbing_2_id', $dosen)
            ->orwhere('dosen_penguji_1_id', $dosen)
            ->orwhere('dosen_penguji_2_id', $dosen)
            ->get()
            ->pluck('id');
        $coba = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->get()->pluck('seminar_sidang_id')->unique();

        // $coba = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->firstOr(function () {
        //     return new Penilaian(['seminar_sidang_id' => null]);
        // })->seminar_sidang_id;
        if (request()->ajax()) {
            $data = SeminarSidang::select('*')
                ->where('status_pendaftaran', 'Diterima')
                ->where('prodi_id', Auth::user()->prodi_id)
                ->where('tahapan_ta', 'Seminar Proposal')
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
                    return '<a href="' . route('dosen.show.sempro', $sol->id) . '" class="btn btn-xs btn-info"> 
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" x2="12" y1="16" y2="12" />
                            <line x1="12" x2="12.01" y1="8" y2="8" />
                            </svg>
                            Detail
                            </a>
                            <a href="' . route('dosen.grade.create.sempro', $sol->id) . '" class="btn btn-xs btn-success">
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
        return view('dosen.sempro.index');
    }

    public function dosenShow($id)
    {
        $sempro = SeminarSidang::where('id', $id)->get();
        return view('dosen.sempro.show', compact('sempro'));
    }

    public function dosenGradeCreate($id)
    {
        $sempro = SeminarSidang::where('id', $id)->get();
        $parameter = ParameterPenilaian::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Proposal')->get();

        return view('dosen.sempro.grade', compact('sempro', 'parameter'));
    }

    public function dosenGradeStore(Request $request, $id)
    {
        $dft = SeminarSidang::find($id);
        $sem = SeminarSidang::find($id)->where('id', $id)->first()->tugas_akhir_id;
        $dosen = Dosen::where('nip_nidk', Auth::user()->nim_nip)->first()->id;
        $sim = SeminarSidang::find($id)->where('id', $id)->first()->id;
        $mahasiswa = SeminarSidang::find($id)->where('id', $id)->first()->mahasiswa_id;
        $parameter = ParameterPenilaian::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Proposal')->pluck('id');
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

        if (SeminarSidang::find($id)->total_nilai_pembimbing_1 != null && SeminarSidang::find($id)->total_nilai_pembimbing_2 != null && SeminarSidang::find($id)->total_nilai_penguji_1 != null && SeminarSidang::find($id)->total_nilai_penguji_2 != null) {
            $dft->total_nilai_akhir = round((($dft->total_nilai_pembimbing_1 + $dft->total_nilai_pembimbing_2 + $dft->total_nilai_penguji_1 + $dft->total_nilai_penguji_2) / 4), 2);
            $dft->update();
        }
        return redirect()->route('dosen.index.sempro')
            ->with('success', "Penilaian berhasil disimpan");
    }

    public function dosenIndexRiwayat()
    {
        //$seminar = SeminarSidang::where('id', $id)->first()->id;
        $dosen = Dosen::where('nip_nidk', Auth::user()->nim_nip)->first()->id;
        //  $parameter = Penilaian::where('seminar_sidang_id', $seminar)->where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->get()->pluck('parameter_penilaian_id');
        $tugas = TugasAkhir::where('dosen_pembimbing_1_id', $dosen)
            ->orwhere('dosen_pembimbing_2_id', $dosen)
            ->orwhere('dosen_penguji_1_id', $dosen)
            ->orwhere('dosen_penguji_2_id', $dosen)
            ->withTrashed()
            ->get()->pluck('id');
        $coba1 = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->get()->pluck('seminar_sidang_id')->unique();
        if (request()->ajax()) {
            $data = SeminarSidang::select('*')
                ->where('status_pendaftaran', 'Diterima')
                ->where('prodi_id', Auth::user()->prodi_id)
                ->where('tahapan_ta', 'Seminar Proposal')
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
                    return '<a href="' . route('dosen.show.riwayat.sempro', $sol->id) . '" class="btn btn-xs btn-info"> 
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" x2="12" y1="16" y2="12" />
                            <line x1="12" x2="12.01" y1="8" y2="8" />
                            </svg>
                            Detail
                            </a>
                            <a href="' . route('dosen.show.grade.riwayat.sempro', $sol->id) . '" class="btn btn-xs btn-success">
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

        return view('dosen.sempro.index');
    }

    public function dosenShowRiwayat($id)
    {
        $sempro = SeminarSidang::where('id', $id)->get();
        return view('dosen.sempro.show', compact('sempro'));
    }

    public function dosenGradeShow($id)
    {
        $dosen = Dosen::where('nip_nidk', Auth::user()->nim_nip)->first()->id;
        $sempro = SeminarSidang::where('id', $id)->get();
        $seminar = SeminarSidang::where('id', $id)->first()->id;
        $penilaian = Penilaian::where('seminar_sidang_id', $seminar)->where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->get();
        $parameter_penilaian = Penilaian::where('seminar_sidang_id', $seminar)->where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->get()->pluck('parameter_penilaian_id');
        $parameter = ParameterPenilaian::withTrashed()->where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Proposal')->whereIn('id', $parameter_penilaian)->get()->pluck('persentase');

        // $persen = ParameterPenilaian::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Proposal')->pluck('persentase');

        $nilai = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->where('seminar_sidang_id', $id)->pluck('nilai');
        $terbobot = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->where('seminar_sidang_id', $id)->pluck('terbobot');
        $total = $nilai->map(function ($item, $key) use ($parameter) {
            return $item * $parameter[$key] / 100;
        })->sum();
        $pembimbing_1 = SeminarSidang::where('id', $id)->where('total_nilai_pembimbing_1', $total)->exists();
        $pembimbing_2 = SeminarSidang::where('id', $id)->where('total_nilai_pembimbing_2', $total)->exists();
        $penguji_1 = SeminarSidang::where('id', $id)->where('total_nilai_penguji_1', $total)->exists();
        $penguji_2 = SeminarSidang::where('id', $id)->where('total_nilai_penguji_2', $total)->exists();
        return view('dosen.sempro.grade', compact('sempro', 'parameter', 'penilaian', 'nilai', 'total', 'terbobot', 'pembimbing_1', 'pembimbing_2', 'penguji_1', 'penguji_2'));
    }

    public function dosenGradeEdit($id)
    {
        $ubah = ParameterPenilaian::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Proposal')->get();
        $dosen = Dosen::where('nip_nidk', Auth::user()->nim_nip)->first()->id;
        $sempro = SeminarSidang::where('id', $id)->get();
        $seminar = SeminarSidang::where('id', $id)->first()->id;
        $penilaian = Penilaian::where('seminar_sidang_id', $seminar)->where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->get();
        $parameter_penilaian = Penilaian::where('seminar_sidang_id', $seminar)->where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->get()->pluck('parameter_penilaian_id');
        $parameter = ParameterPenilaian::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Proposal')->get()->pluck('persentase');
        $nilai = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->where('seminar_sidang_id', $id)->pluck('nilai');
        $terbobot = Penilaian::where('prodi_id', Auth::user()->prodi_id)->where('dosen_id', $dosen)->where('seminar_sidang_id', $id)->pluck('terbobot');

        $total = $nilai->map(function ($item, $key) use ($parameter) {
            return $item * $parameter[$key] / 100;
        })->sum();
        $pembimbing_1 = SeminarSidang::where('id', $id)->where('total_nilai_pembimbing_1', $total)->exists();
        $pembimbing_2 = SeminarSidang::where('id', $id)->where('total_nilai_pembimbing_2', $total)->exists();
        $penguji_1 = SeminarSidang::where('id', $id)->where('total_nilai_penguji_1', $total)->exists();
        $penguji_2 = SeminarSidang::where('id', $id)->where('total_nilai_penguji_2', $total)->exists();
        return view('dosen.sempro.edit', compact('sempro', 'ubah', 'parameter', 'penilaian', 'nilai', 'terbobot', 'total', 'pembimbing_1', 'pembimbing_2', 'penguji_1', 'penguji_2'));
    }

    public function dosenGradeUpdate(Request $request, $id)
    {
        $dft = SeminarSidang::find($id);
        $sem = SeminarSidang::find($id)->where('id', $id)->first()->tugas_akhir_id;
        $dosen = Dosen::where('nip_nidk', Auth::user()->nim_nip)->first()->id;
        $sim = SeminarSidang::find($id)->where('id', $id)->first()->id;
        $mahasiswa = SeminarSidang::find($id)->where('id', $id)->first()->mahasiswa_id;
        $parameter = ParameterPenilaian::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Proposal')->pluck('id');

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
        return redirect()->route('dosen.index.riwayat.sempro')
            ->with('success', "Penilaian berhasil diperbarui");
    }
}
