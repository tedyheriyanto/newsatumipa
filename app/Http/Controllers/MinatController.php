<?php

namespace App\Http\Controllers;

use App\Models\Minat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class MinatController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $data = Minat::select('*')
                ->where('prodi_id', Auth::user()->prodi_id)->get();;
            return datatables()->of($data)
                ->addIndexColumn()
                ->editColumn('action', function ($daftar) {
                    return '<a href="' . route('minat.edit', $daftar->id) . '" class="btn btn-xs btn-warning">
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
                    Hapus</a>';
                })
                ->escapeColumns(['action'])
                ->make(true);
        }
        return view('admin.minat.index');
    }

    public function create(): View
    {
        return view('admin.minat.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'minat' => 'required',
        ]);
        Minat::create([
            'minat' => $request->minat,
            'prodi_id' => Auth::user()->prodi_id,

        ]);
        return redirect()
            ->route('minat.index')
            ->with('success', 'Bidang Minat telah ditambahkan.');
    }

    public function show()
    {
    }

    public function edit($id)
    {
        $minat = Minat::where('id', $id)->get();
        return view('admin.minat.edit', compact('minat'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'minat' => 'required',
        ]);
        $minat = Minat::find($id);
        $minat->update($request->all());
        return redirect()
            ->route('minat.index')
            ->with('success', 'Bidang Minat telah diperbarui');
    }

    public function destroy(Request $request)
    {
        $minat = Minat::find($request->input('id'));
        $minat->delete();
    }
}
