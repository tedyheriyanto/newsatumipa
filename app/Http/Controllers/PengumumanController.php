<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use App\Models\Sempro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class PengumumanController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Pengumuman::select('*')->where('prodi_id', Auth::user()->prodi_id)->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->editColumn('created_at', function ($sol) {
                    return $sol->created_at->format('d F Y');
                })
                ->editColumn('isi_pengumuman', function ($order) {
                    return Str::limit($order->isi_pengumuman, 200);
                })
                ->editColumn('action', function ($sol) {
                    return '<a href="' . route('admin.pengumuman.show', $sol->id) . '" class="btn btn-primary"  > 
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" width="24" height="24" class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                    <circle cx="12" cy="12" r="10" />
                   <line x1="12" x2="12" y1="16" y2="12" />
                    <line x1="12" x2="12.01" y1="8" y2="8" />
                  </svg>
                    Detail</a>';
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
        return view('admin.pengumuman.index');
    }

    public function  create(Request $request)
    {
        return view('admin.pengumuman.create');
    }

    public function store(Request $request)
    {
        $validation = Validator::make(
            $request->all(),
            [
                'judul_pengumuman' => 'required',
                'isi_pengumuman' => 'required',
                'lampiran.*' => 'mimes:jpeg,jpg,png,pdf|max:2048',


            ],
            [
                'lampiran.*.mimes' => 'Salah tu, harus jpeg, jpg, png, atau pdf',
                'lampiran.*.max' => 'Salah tu, ukuran lampiran tidak boleh melebihi 2MB',
            ]
        );
        if ($validation->fails()) {
            return redirect()->back()->withErrors($validation)->withInput();
        }
        if ($request->hasfile('lampiran')) {
            foreach ($request->file('lampiran') as $file) {
                $name = $file->getClientOriginalName();
                $file->move(public_path('uploads/Assets'), $name);
                $data[] = $name;
            }
            Pengumuman::create([
                'judul_pengumuman' => $request->judul_pengumuman,
                'isi_pengumuman' => $request->isi_pengumuman,
                'lampiran' => json_encode($data),
                'prodi_id' => Auth::user()->prodi_id,
            ]);
        } else {
            Pengumuman::create([
                'judul_pengumuman' => $request->judul_pengumuman,
                'isi_pengumuman' => $request->isi_pengumuman,
                'prodi_id' => Auth::user()->prodi_id,
            ]);
        }
        return redirect()
            ->route('admin.pengumuman')
            ->with('success', 'Pengumuman telah ditambahkan');
    }

    public function  edit(Request $request, $id)
    {
        $pengumuman = Pengumuman::where('id', $id)->get();

        return view('admin.pengumuman.edit', compact('pengumuman'));
    }



    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required',
            'files.*' => 'mimes:jpeg,jpg,png,gif,xlsx,docx,csv,txt,pdf|max:2048'
        ]);
        $pengumuman = Pengumuman::find($id);
        $data = [];
        if ($request->hasfile('files')) {
            $exist_images = json_decode($pengumuman['lampiran'], true);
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

            $pengumuman->judul_pengumuman = $request->judul;
            $pengumuman->isi_pengumuman = $request->isi;
            $pengumuman->lampiran = json_encode($data);
            $pengumuman->prodi_id = Auth::user()->prodi_id;
            $pengumuman->update();
        } else {
            $pengumuman->judul_pengumuman = $request->judul;
            $pengumuman->isi_pengumuman = $request->isi;
            $pengumuman->prodi_id = Auth::user()->prodi_id;
            $pengumuman->update();
        };
        return redirect()
            ->route('admin.pengumuman')
            ->with('success', 'Pengumuman telah diperbaharui');
    }

    public function show($id)
    {
        $pengumuman = Pengumuman::where('id', $id)->get();
        return view('admin.pengumuman.show', compact('pengumuman'));
    }

    public function destroy(Request $request)
    {
        $pengumuman = Pengumuman::find($request->input('id'));
        $pengumuman->delete();
    }


    public function massremove(Request $request)
    {
        $student_id_array = $request->input('id');
        $student = Pengumuman::whereIn('id', $student_id_array);
        $student->delete();
        back()->with('success', 'Pengumuman terpilih berhasil dihapus.');
    }

    public function mahasiswaShow()
    {
        $pengumuman = Pengumuman::where('prodi_id', Auth::user()->prodi_id)->get();
        return view('mahasiswa.pengumuman', compact('pengumuman'));
    }

    public function dosenShow()
    {
        $pengumuman = Pengumuman::where('prodi_id', Auth::user()->prodi_id)->get();
        $filePath = 'uploads/Assets/5_6177162152839742595.docx';
        $fileUrl = Storage::url($filePath);
        return view('mahasiswa.pengumuman', compact('pengumuman', 'fileUrl'));
    }
}
