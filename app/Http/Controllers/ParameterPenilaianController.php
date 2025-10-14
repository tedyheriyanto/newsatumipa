<?php

namespace App\Http\Controllers;

use App\Models\ParameterPenilaian;
use App\Models\PassingGrade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\Datatables\Datatables;

class ParameterPenilaianController extends Controller
{
    public function indexSempro(Request $request)
    {
        $grade = PassingGrade::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Proposal')->first();
        $pass = PassingGrade::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Proposal')->get();

        if ($request->ajax()) {
            $data = ParameterPenilaian::select('*')->where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Proposal')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('persentase', function ($order) {
                    return $order->persentase . '%';
                })
                ->addColumn('action', function ($daftar) {
                    return '<a href="' . route('admin.edit.parameter.sempro', $daftar->id) . '" class="btn btn-xs bg-gradient btn-warning">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                    <path d="M12 20h9" />
                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                  </svg>Ubah</a>
                    <a id="' . $daftar->id . '" class="btn btn-xs btn-danger bg-gradient delete">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                      <polyline points="3 6 5 6 21 6" />
                      <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                      <line x1="10" x2="10" y1="11" y2="17" />
                      <line x1="14" x2="14" y1="11" y2="17" />
                    </svg>
                    Hapus</a>
                    ';
                })
                ->escapeColumns(['action'])
                ->make(true);
        }
        return view('admin.parameter.sempro.index', compact('grade', 'pass'));
    }

    public function createSempro()
    {
        return view('admin.parameter.sempro.create');
    }

    public function storeSempro(Request $request)
    {
        $request->validate([
            'indikator' => 'required',
            'persentase' => 'required',
        ]);
        ParameterPenilaian::create([
            'prodi_id' => Auth::user()->prodi_id,
            'indikator' => $request->indikator,
            'persentase' => $request->persentase,
            'tahapan_ta' => 'Seminar Proposal'

        ]);
        return redirect()
            ->route('admin.index.parameter.sempro')
            ->with('success', 'Parameter penilaian telah ditambahkan.');
    }

    public function editSempro($id)
    {
        $parameter = ParameterPenilaian::where('id', $id)->get();
        return view('admin.parameter.sempro.edit', compact('parameter'));
    }

    public function updateSempro(Request $request, $id)
    {

        $request->validate([
            'indikator' => 'required',
            'persentase' => 'required',
        ]);
        $minat = ParameterPenilaian::find($id);
        $minat->update([
            'indikator' => $request->indikator,
            'persentase' => $request->persentase,
        ]);


        return redirect()
            ->route('admin.index.parameter.sempro')
            ->with('success', 'Parameter penilaian telah diubah');
    }

    public function destroySempro(Request $request)
    {
        $param = ParameterPenilaian::find($request->input('id'));
        $param->delete();
    }

    public function storeStandarSempro(Request $request)
    {
        $request->validate([
            'nilai' => 'required',
        ]);
        PassingGrade::create([
            'prodi_id' => Auth::user()->prodi_id,
            'nilai' => $request->nilai,
            'tahapan_ta' => 'Seminar Proposal'

        ]);
        return back()
            ->with('success', 'Standar kelulusan telah ditambahkan.');
    }

    public function updateStandarSempro(Request $request, $id)
    {

        $request->validate([
            'nilai_edit' => 'required',
        ]);
        $minat = PassingGrade::find($id);
        $minat->update([
            'nilai' => $request->nilai_edit,
        ]);
        return back()
            ->with('success', 'Standar kelulusan berhasil diubah');
    }

    public function indexSemhas(Request $request)
    {
        $grade = PassingGrade::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Hasil')->first();
        $pass = PassingGrade::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Hasil')->get();

        if ($request->ajax()) {
            $data = ParameterPenilaian::select('*')->where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Seminar Hasil')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('persentase', function ($order) {
                    return $order->persentase . '%';
                })
                ->addColumn('action', function ($daftar) {
                    return '<a href="' . route('admin.edit.parameter.semhas', $daftar->id) . '" class="btn btn-xs bg-gradient btn-warning">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                    <path d="M12 20h9" />
                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                  </svg>Ubah</a>
                    <a id="' . $daftar->id . '" class="btn btn-xs bg-gradient btn-danger delete">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                      <polyline points="3 6 5 6 21 6" />
                      <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                      <line x1="10" x2="10" y1="11" y2="17" />
                      <line x1="14" x2="14" y1="11" y2="17" />
                    </svg>
                    Hapus</a>
                    ';
                })
                ->escapeColumns(['action'])
                ->make(true);
        }
        return view('admin.parameter.semhas.index', compact('grade', 'pass'));
    }

    public function createSemhas()
    {
        return view('admin.parameter.semhas.create');
    }

    public function storeSemhas(Request $request)
    {
        $request->validate([
            'indikator' => 'required',
            'persentase' => 'required',
        ]);
        ParameterPenilaian::create([
            'prodi_id' => Auth::user()->prodi_id,
            'indikator' => $request->indikator,
            'persentase' => $request->persentase,
            'tahapan_ta' => 'Seminar Hasil'

        ]);
        return redirect()
            ->route('admin.index.parameter.semhas')
            ->with('success', 'Parameter penilaian telah ditambahkan.');
    }

    public function editSemhas($id)
    {
        $parameter = ParameterPenilaian::where('id', $id)->get();
        return view('admin.parameter.semhas.edit', compact('parameter'));
    }

    public function updateSemhas(Request $request, $id)
    {
        $request->validate([
            'indikator' => 'required',
            'persentase' => 'required',
        ]);
        $minat = ParameterPenilaian::find($id);
        $minat->update([
            'indikator' => $request->indikator,
            'persentase' => $request->persentase,
        ]);
        return redirect()
            ->route('admin.index.parameter.semhas')
            ->with('success', 'Parameter penilaian telah diubah');
    }

    public function destroySemhas(Request $request)
    {
        $param = ParameterPenilaian::find($request->input('id'));
        $param->delete();
    }

    public function storeStandarSemhas(Request $request)
    {
        $request->validate([
            'nilai' => 'required',
        ]);
        PassingGrade::create([
            'prodi_id' => Auth::user()->prodi_id,
            'nilai' => $request->nilai,
            'tahapan_ta' => 'Seminar Hasil'

        ]);
        return back()
            ->with('success', 'Standar kelulusan telah ditambahkan.');
    }

    public function updateStandarSemhas(Request $request, $id)
    {

        $request->validate([
            'nilai_edit' => 'required',
        ]);
        $minat = PassingGrade::find($id);
        $minat->update([
            'nilai' => $request->nilai_edit,
        ]);
        return back()
            ->with('success', 'Standar kelulusan berhasil diubah');
    }

    public function indexSidang(Request $request)
    {
        $grade = PassingGrade::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Sidang Akhir')->first();
        $pass = PassingGrade::where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Sidang Akhir')->get();

        if ($request->ajax()) {
            $data = ParameterPenilaian::select('*')->where('prodi_id', Auth::user()->prodi_id)->where('tahapan_ta', 'Sidang Akhir')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('persentase', function ($order) {
                    return $order->persentase . '%';
                })
                ->addColumn('action', function ($daftar) {
                    return '<a href="' . route('admin.edit.parameter.sidang', $daftar->id) . '" class="btn btn-xs bg-gradient btn-warning">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                    <path d="M12 20h9" />
                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                  </svg>Ubah</a>
                    <a id="' . $daftar->id . '" class="btn btn-xs bg-gradient btn-danger delete">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                      <polyline points="3 6 5 6 21 6" />
                      <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                      <line x1="10" x2="10" y1="11" y2="17" />
                      <line x1="14" x2="14" y1="11" y2="17" />
                    </svg>
                    Hapus</a>
                    ';
                })
                ->escapeColumns(['action'])
                ->make(true);
        }
        return view('admin.parameter.sidang.index', compact('grade', 'pass'));
    }

    public function createSidang()
    {
        return view('admin.parameter.sidang.create');
    }

    public function storeSidang(Request $request)
    {
        $request->validate([
            'indikator' => 'required',
            'persentase' => 'required',
        ]);
        ParameterPenilaian::create([
            'prodi_id' => Auth::user()->prodi_id,
            'indikator' => $request->indikator,
            'persentase' => $request->persentase,
            'tahapan_ta' => 'Sidang Akhir'

        ]);
        return redirect()
            ->route('admin.index.parameter.sidang');
    }

    public function editSidang($id)
    {
        $parameter = ParameterPenilaian::where('id', $id)->get();
        return view('admin.parameter.sidang.edit', compact('parameter'));
    }

    public function updateSidang(Request $request, $id)
    {
        $request->validate([
            'indikator' => 'required',
            'persentase' => 'required',
        ]);
        $minat = ParameterPenilaian::find($id);
        $minat->update([
            'indikator' => $request->indikator,
            'persentase' => $request->persentase,
        ]);
        return redirect()
            ->route('admin.index.parameter.sidang')
            ->with('success', 'Parameter penilaian telah diubah');
    }

    public function destroySidang(Request $request)
    {
        $param = ParameterPenilaian::find($request->input('id'));
        $param->delete();
    }

    public function storeStandarSidang(Request $request)
    {
        $request->validate([
            'nilai' => 'required',
        ]);
        PassingGrade::create([
            'prodi_id' => Auth::user()->prodi_id,
            'nilai' => $request->nilai,
            'tahapan_ta' => 'Sidang Akhir'

        ]);
        return back()
            ->with('success', 'Standar kelulusan telah ditambahkan.');
    }

    public function updateStandarSidang(Request $request, $id)
    {

        $request->validate([
            'nilai_edit' => 'required',
        ]);
        $minat = PassingGrade::find($id);
        $minat->update([
            'nilai' => $request->nilai_edit,
        ]);
        return back()
            ->with('success', 'Standar kelulusan berhasil diubah');
    }
}
