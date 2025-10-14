<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Judul;
use App\Models\Mahasiswa;
use App\Models\Minat;
use App\Models\Tugas;
use App\Models\TugasAkhir;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PendaftaranTugasAkhirController extends Controller
{
    // Controller Mahasiswa
    public function mahasiswaIndex(Request $request)
    {
        $mahasiswa = Mahasiswa::where('nim', Auth::user()->nim_nip)->first()->id;

        if ($request->ajax()) {
            $data = TugasAkhir::select('*')->where('mahasiswa_id', $mahasiswa)->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->editColumn('pembimbing', function ($order) {
                    return  Str::limit($order->dosen_pembimbing_1->nama_dosen, 20) . '<br>' . Str::limit($order->dosen_pembimbing_2->nama_dosen, 20);
                })
                ->addColumn('action', function ($daftar) {
                    if ($daftar->status == 'Menunggu Verifikasi') {
                        return '<a  href="' . route('mahasiswa.show.tugas.akhir', $daftar->id) . '" class="btn btn-xs btn-info " >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                         <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="16" y2="12" />
                         <line x1="12" x2="12.01" y1="8" y2="8" />
                       </svg>
                       Detail</a>
                            <a href="' . route('mahasiswa.edit.tugas.akhir', $daftar->id) . '" class="btn btn-xs btn-warning">
                         <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                         <path d="M12 20h9" />
                         <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                       </svg>Ubah</a>
                         <a href="#" id="' . $daftar->id . '" class="btn btn-xs btn-danger delete">
                         <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                           <polyline points="3 6 5 6 21 6" />
                           <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                           <line x1="10" x2="10" y1="11" y2="17" />
                           <line x1="14" x2="14" y1="11" y2="17" />
                         </svg>
                         Hapus</a>
                         ';
                    } else if ($daftar->status == 'Ditolak') {
                        return '<a  href="' . route('mahasiswa.show.tugas.akhir', $daftar->id) . '" class="btn btn-xs btn-info vertical-center" >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                         <circle cx="12" cy="12" r="10" />
                        <line x1="12" x2="12" y1="16" y2="12" />
                         <line x1="12" x2="12.01" y1="8" y2="8" />
                       </svg>
                       Detail</a>
                            <a href="' . route('mahasiswa.edit.tugas.akhir', $daftar->id) . '" class="btn btn-xs btn-warning">
                         <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                         <path d="M12 20h9" />
                         <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                       </svg>Ubah</a>
                       <a href="#" id="' . $daftar->id . '" class="btn btn-xs btn-danger alasan">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
                                <line x1="12" x2="12.01" y1="17" y2="17" />
                            </svg>
                       Alasan</a>
                       ';
                    } else {
                        return '<a  href="' . route('mahasiswa.show.tugas.akhir', $daftar->id) . '" class="btn btn-xs btn-info" >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                     <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="16" y2="12" />
                     <line x1="12" x2="12.01" y1="8" y2="8" />
                   </svg>
                   Detail</a>';
                    }
                })
                ->editColumn('status', function ($object) {
                    if ($object->status == 'Menunggu Verifikasi') {
                        return '<div class="border border-primary border-1 rounded-pill fw-bolder text-primary">Menunggu Verifikasi</div>';
                    } elseif ($object->status == 'Ditolak') {
                        return '<div class="border border-danger border-1 rounded-pill fw-bolder text-danger pt-2 pb-2">Ditolak</div>';
                    } elseif ($object->status == 'Diterima') {
                        return '<div class="border border-success border-1 rounded-pill fw-bolder text-success pt-2 pb-2">Diterima</div>';
                    }
                })
                ->escapeColumns(['action'], ['status'],)
                ->make(true);
        }

        return view('mahasiswa.tugas_akhir.index');
    }

    public function mahasiswaCreate()
    {
        $dosen = Dosen::where('prodi_id', Auth::user()->prodi_id)->get();
        $minat = Minat::where('prodi_id', Auth::user()->prodi_id)->get();
        return view('mahasiswa.tugas_akhir.create', compact('dosen', 'minat',));
    }

    public function mahasiswaStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required',
            'bidangMinat' => 'required',
            'dospem1' => 'required',
            'dospem2' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 101,
                'message' => $validator->errors()
            ]);
        } else {
            $mhs_id = Mahasiswa::where('nim', Auth::user()->nim_nip)->first()->id;
            if ($request->hasfile('files')) {
                foreach ($request->file('files') as $file) {
                    $name = $file->getClientOriginalName();
                    $file->move(public_path('uploads/Assets'), $name);
                    $data[] = $name;
                }

                TugasAkhir::create([
                    'mahasiswa_id' => $mhs_id,
                    'bidang_minat_id' => $request->bidangMinat,
                    'lampiran' => json_encode($data),
                    'judul' => $request->judul,
                    'prodi_id' => Auth::user()->prodi_id,
                    'dosen_pembimbing_1_id' => $request->dospem1,
                    'dosen_pembimbing_2_id' => $request->dospem2,
                ]);
            } else {
                TugasAkhir::create([
                    'mahasiswa_id' => $mhs_id,
                    'bidang_minat_id' => $request->bidangMinat,
                    'judul' => $request->judul,
                    'prodi_id' => Auth::user()->prodi_id,
                    'dosen_pembimbing_1_id' => $request->dospem1,
                    'dosen_pembimbing_2_id' => $request->dospem2,
                ]);
            }
        }
        return redirect()
            ->route('mahasiswa.index.tugas.akhir')
            ->with('success', "Pendaftaran telah diterima");
    }

    public function mahasiswaShow($id)
    {
        $daftar = TugasAkhir::where('id', $id)->get();
        return view('mahasiswa.tugas_akhir.show', compact('daftar'));
    }

    public function mahasiswaEdit($id)
    {
        $daftar = TugasAkhir::where('id', $id)->get();
        $dosen = Dosen::where('prodi_id', Auth::user()->prodi_id)->get();
        $minat = Minat::where('prodi_id', Auth::user()->prodi_id)->get();
        //  $ruangan = Ruangan::all();
        return view('mahasiswa.tugas_akhir.edit', compact('dosen', 'minat', 'daftar'));
    }

    public function mahasiswaUpdate(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required',
            'bidangMinat' => 'required',
            'dospem1' => 'required',
            'dospem2' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 101,
                'message' => $validator->errors()
            ]);
        } else {
            $dft = TugasAkhir::find($id);
            $data = [];
            if ($request->hasfile('files')) {
                $exist_images = json_decode($dft['lampiran'], true);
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


                $dft->bidang_minat_id   =    $request->bidangMinat;
                $dft->lampiran = json_encode($data);
                $dft->judul = $request->judul;
                $dft->dosen_pembimbing_1_id = $request->dospem1;
                $dft->dosen_pembimbing_2_id = $request->dospem2;
                $dft->status = "Menunggu Verifikasi";
                $dft->update();
            } else {
                $dft->bidang_minat_id   =    $request->bidangMinat;
                $dft->judul = $request->judul;
                $dft->dosen_pembimbing_1_id = $request->dospem1;
                $dft->dosen_pembimbing_2_id = $request->dospem2;
                $dft->status = "Menunggu Verifikasi";
                $dft->update();
            }
        }

        return redirect()
            ->route('mahasiswa.index.tugas.akhir')
            ->with('success', "Pendaftaran berhasil diubah");
    }

    public function mahasiswaDestroy(Request $request)
    {
        $judul = TugasAkhir::find($request->input('id'));
        $judul->delete();
    }

    public function mahasiswaAlasan(Request $request)
    {
        $id = $request->input('id');
        $student = TugasAkhir::find($id);
        $output = array(
            'alasan' => $student->alasan_penolakan,
        );
        echo json_encode($output);
    }









    //Controller Admin
    public function adminIndex(Request $request)
    {
        $dosen = Dosen::where('prodi_id', Auth::user()->prodi_id)->get();

        if ($request->ajax()) {
            $data = TugasAkhir::select('*')
                ->whereRaw('prodi_id = ? AND (status = ? OR status = ? )', [
                    Auth::user()->prodi_id,
                    'Ditolak',
                    'Menunggu Verifikasi',
                ])
                ->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->editColumn('nama', function ($order) {
                    return Str::limit(Str::title($order->mahasiswa->nama_lengkap), 15, '...');
                })
                ->editColumn('judul', function ($order) {
                    return Str::limit(Str::title($order->judul), 50, '...');
                })
                ->editColumn('nim', function ($order) {
                    return $order->mahasiswa->nim;
                })
                ->editColumn('created_at', function ($order) {
                    return $order->created_at->translatedformat('d F Y');
                })
                ->addColumn('action', function ($daftar) {
                    // return  (string) view('admin.pendaftaran.action', ['id' => $daftar->id]);
                    return '<a  href="' . route('admin.show.judul', $daftar->id) . '" class="btn btn-xs btn-info" >
                    <svg fill="#ffffff" width="10px" height="10px" viewBox="0 0 2200 2200" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M960 0c530.193 0 960 429.807 960 960s-429.807 960-960 960S0 1490.193 0 960 429.807 0 960 0Zm0 101.053c-474.384 0-858.947 384.563-858.947 858.947S485.616 1818.947 960 1818.947 1818.947 1434.384 1818.947 960 1434.384 101.053 960 101.053Zm-42.074 626.795c-85.075 39.632-157.432 107.975-229.844 207.898-10.327 14.249-10.744 22.907-.135 30.565 7.458 5.384 11.792 3.662 22.656-7.928 1.453-1.562 1.453-1.562 2.94-3.174 9.391-10.17 16.956-18.8 33.115-37.565 53.392-62.005 79.472-87.526 120.003-110.867 35.075-20.198 65.9 9.485 60.03 47.471-1.647 10.664-4.483 18.534-11.791 35.432-2.907 6.722-4.133 9.646-5.496 13.23-13.173 34.63-24.269 63.518-47.519 123.85l-1.112 2.886c-7.03 18.242-7.03 18.242-14.053 36.48-30.45 79.138-48.927 127.666-67.991 178.988l-1.118 3.008a10180.575 10180.575 0 0 0-10.189 27.469c-21.844 59.238-34.337 97.729-43.838 138.668-1.484 6.37-1.484 6.37-2.988 12.845-5.353 23.158-8.218 38.081-9.82 53.42-2.77 26.522-.543 48.24 7.792 66.493 9.432 20.655 29.697 35.43 52.819 38.786 38.518 5.592 75.683 5.194 107.515-2.048 17.914-4.073 35.638-9.405 53.03-15.942 50.352-18.932 98.861-48.472 145.846-87.52 41.11-34.26 80.008-76 120.788-127.872 3.555-4.492 3.555-4.492 7.098-8.976 12.318-15.707 18.352-25.908 20.605-36.683 2.45-11.698-7.439-23.554-15.343-19.587-3.907 1.96-7.993 6.018-14.22 13.872-4.454 5.715-6.875 8.77-9.298 11.514-9.671 10.95-19.883 22.157-30.947 33.998-18.241 19.513-36.775 38.608-63.656 65.789-13.69 13.844-30.908 25.947-49.42 35.046-29.63 14.559-56.358-3.792-53.148-36.635 2.118-21.681 7.37-44.096 15.224-65.767 17.156-47.367 31.183-85.659 62.216-170.048 13.459-36.6 19.27-52.41 26.528-72.201 21.518-58.652 38.696-105.868 55.04-151.425 20.19-56.275 31.596-98.224 36.877-141.543 3.987-32.673-5.103-63.922-25.834-85.405-22.986-23.816-55.68-34.787-96.399-34.305-45.053.535-97.607 15.256-145.963 37.783Zm308.381-388.422c-80.963-31.5-178.114 22.616-194.382 108.33-11.795 62.124 11.412 115.76 58.78 138.225 93.898 44.531 206.587-26.823 206.592-130.826.005-57.855-24.705-97.718-70.99-115.729Z" fill-rule="evenodd"></path> </g></svg>
                   Detail</a>';
                })
                ->editColumn('status', function ($object) {
                    if ($object->status == 'Menunggu Verifikasi') {
                        return '<div class="border border-primary border-1 rounded-pill fw-bolder text-primary">Menunggu Verifikasi</div>';
                    } else {
                        return '<div class="border border-danger border-1 rounded-pill fw-bolder text-danger pt-2 pb-2">Ditolak</div>';
                        //  return '<div class="p-2 bg-danger bg-gradient text-white rounded">' . $object->status . '</div>';
                    }
                })
                ->escapeColumns(['action'], ['status'])

                ->make(true);
        }
        return view('admin.pendaftaran.index', compact('dosen'));
    }

    public function adminShow($id)
    {
        $daftar = TugasAkhir::where('id', $id)->get();
        $dosen = Dosen::where('prodi_id', Auth::user()->prodi_id)->get();
        return view('admin.pendaftaran.show', compact('dosen', 'daftar'));
    }

    public function adminShowTerima(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'dosuji1' => 'required',
            'dosuji2' => 'required',
        ]);
        $error_array = array();
        $success_output = '';
        if ($validation->fails()) {
            foreach ($validation->messages()->getMessages() as $field_name => $messages) {
                $error_array[] = $messages;
            }
        } else {
            $student = TugasAkhir::find($request->get('penguji_id'));
            $student->dosen_penguji_1_id = $request->get('dosuji1');
            $student->dosen_penguji_2_id = $request->get('dosuji2');
            $student->status = 'Diterima';
            $student->alasan_penolakan = null;
            $student->verification_at = now();
            $student->save();
            $success_output = '<div class="alert alert-success">Data Terkirim</div>';
        }
        $output = array(
            'error'     =>  $error_array,
            'success'   =>  $success_output
        );
        echo json_encode($output);
    }

    public function adminShowTolak(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'alasan' => 'required',
        ]);
        $error_array = array();
        $success_output = '';
        if ($validation->fails()) {
            foreach ($validation->messages()->getMessages() as $field_name => $messages) {
                $error_array[] = $messages;
            }
        } else {
            $student = TugasAkhir::find($request->get('alasan_id'));
            $student->alasan_penolakan = $request->get('alasan');
            $student->status = 'Ditolak';
            $student->verification_at = now();
            $student->save();
            $success_output = '<div class="alert alert-success">Data Terkirim</div>';
        }
        $output = array(
            'error'     =>  $error_array,
            'success'   =>  $success_output
        );
        echo json_encode($output);
    }


    public function adminIndexPenerimaan(Request $request)
    {
        $dosen = Dosen::where('prodi_id', Auth::user()->prodi_id)->get();

        if ($request->ajax()) {
            $data = TugasAkhir::select('*')
                ->whereRaw('prodi_id = ? AND (status = ?  )', [
                    Auth::user()->prodi_id,
                    'Diterima',
                ])
                ->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->editColumn('nama', function ($order) {
                    return Str::limit(Str::title($order->mahasiswa->nama_lengkap), 15, '...');
                })
                ->editColumn('nim', function ($order) {
                    return $order->mahasiswa->nim;
                })
                ->editColumn('judul', function ($order) {
                    return Str::limit(Str::title($order->judul), 50, '...');
                })
                ->editColumn('penguji', function ($order) {
                    return  Str::limit($order->dosen_penguji_1->nama_dosen, 20) . '<br>' . Str::limit($order->dosen_penguji_2->nama_dosen, 20);
                })
                ->addColumn('action', function ($daftar) {
                    // return  (string) view('admin.pendaftaran.action', ['id' => $daftar->id]);
                    return '<a  href="' . route('admin.show.penerimaan.judul', $daftar->id) . '" class="btn btn-xs btn-info" >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                     <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="16" y2="12" />
                     <line x1="12" x2="12.01" y1="8" y2="8" />
                   </svg>
                   Detail</a>';
                })
                ->editColumn('status', function ($object) {
                    if ($object->status == 'Diterima') {
                        return '<div class="border border-success border-1 rounded-pill fw-bolder text-success pt-2 pb-2">Diterima</div>';
                    };
                })
                ->addColumn(
                    'checkbox',
                    '<div class="form-check form-check-info d-block">
                    <input type="checkbox" name="student_checkbox[]" class="student_checkbox form-check-input btn-info " value="{{$id}}" />
                    </div>'
                )
                ->escapeColumns(['action'], ['status'], ['checkbox'])

                ->make(true);
        }
        return view('admin.pendaftaran.index', compact('dosen'));
    }

    public function adminShowPenerimaan($id)
    {

        $daftar = TugasAkhir::where('id', $id)->get();
        $dosen = Dosen::where('prodi_id', Auth::user()->prodi_id)->get();
        return view('admin.pendaftaran.show', compact('dosen', 'daftar'));
    }

    public function adminDestroyAll(Request $request)
    {
        $student_id_array = $request->input('id');
        $student = TugasAkhir::whereIn('id', $student_id_array);
        $student->delete();
    }
}
