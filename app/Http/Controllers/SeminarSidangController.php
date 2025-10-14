<?php

namespace App\Http\Controllers;

use App\Models\SeminarSidang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SeminarSidangController extends Controller
{
    public function adminTerima(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'tempat' => 'required',
            'tanggal' => 'required',
            'waktu' => 'required',
        ]);
        $error_array = array();
        $success_output = '';
        if ($validation->fails()) {
            foreach ($validation->messages()->getMessages() as $field_name => $messages) {
                $error_array[] = $messages;
            }
        } else {
            $student = SeminarSidang::find($request->get('diterima_id'));
            $student->tempat_pelaksanaan = $request->get('tempat');
            $student->tanggal_pelaksanaan = $request->get('tanggal');
            $student->jam_pelaksanaan = $request->get('waktu');
            $student->status_pendaftaran = 'Diterima';
            $student->verification_at = now();
            $student->alasan_penolakan = null;
            $student->save();
            $success_output = '<div class="alert alert-success">Data Terkirim</div>';
        }
        $output = array(
            'error'     =>  $error_array,
            'success'   =>  $success_output
        );
        echo json_encode($output);
    }

    public function adminTolak(Request $request)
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
            $student = SeminarSidang::find($request->get('alasan_id'));
            $student->alasan_penolakan = $request->get('alasan');
            $student->status_pendaftaran = 'Ditolak';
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

    public function adminDestroy(Request $request)
    {
        $student_id_array = $request->input('id');
        $student = SeminarSidang::whereIn('id', $student_id_array);
        $student->delete();
    }

    public function mahasiswaDestroy(Request $request)
    {
        $seminar = SeminarSidang::find($request->input('id'));
        $seminar->delete();
    }

    public function mahasiswaAlasan(Request $request)
    {
        $id = $request->input('id');
        $student = SeminarSidang::find($id);
        $output = array(
            'alasan' => $student->alasan_penolakan,
        );
        echo json_encode($output);
    }
}
