<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Str;

class DosenController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Dosen::select('*')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('prodi', function ($order) {
                    return $order->prodi->nama_prodi;
                })
                ->editColumn('action', function ($sol) {
                    return '<a id="' . $sol->id . '" class="btn btn-xs btn-warning edit">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                <path d="M12 20h9" />
                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
              </svg>Ubah</a>
                ';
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
        return view('admin.data-dosen');
    }

    public function store(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'name' => 'required',
            'nip' => 'required',
            'jabatan' => 'required',
            'prodi' => 'required',
        ]);
        $error_array = array();
        $success_output = '';
        if ($validation->fails()) {
            foreach ($validation->messages()->getMessages() as $field_name => $messages) {
                $error_array[] = $messages;
            }
        } else {
            Dosen::create([
                'nama_dosen' => $request->name,
                'nip_nidk' => $request->nip,
                'jabatan_fungsional' => $request->jabatan,
                'prodi_id' => $request->prodi,
            ]);
        }
        return back()->with('success', 'Data dosen telah ditambahkan');
    }

    public function edit(Request $request)
    {
        $id = $request->input('id');
        $student = Dosen::find($id);
        $output = array(
            'name' => $student->nama_dosen,
            'nip' => $student->nip_nidk,
            'jabatan' => $student->jabatan_fungsional,
            'prodi' => $student->prodi_id,
        );
        echo json_encode($output);
    }

    public function update(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'name_edit' => 'required',
            'nip_edit' => 'required',
            'jabatan_edit' => 'required',
            'prodi_edit' => 'required',
        ]);
        $error_array = array();
        $success_output = '';
        if ($validation->fails()) {
            foreach ($validation->messages()->getMessages() as $field_name => $messages) {
                $error_array[] = $messages;
            }
            return redirect()->back()->withErrors($error_array);
        } else {
            $student = Dosen::find($request->get('dosen_id'));
            $student->nama_dosen = $request->name_edit;
            $student->nip_nidk = $request->nip_edit;
            $student->jabatan_fungsional = $request->jabatan_edit;
            $student->prodi_id = $request->prodi_edit;
            $student->update();
            $success_output = '<div class="alert alert-success">Data Terkirim</div>';
        }
        $output = array(
            'error'     =>  $error_array,
            'success'   =>  $success_output
        );
        return redirect()->back()->with('success', 'Data dosen telah diperbarui');
    }

    public function destroy(Request $request)
    {
        $student_id_array = $request->input('id');
        $student = Dosen::whereIn('id', $student_id_array);
        $student->delete();
    }
}
