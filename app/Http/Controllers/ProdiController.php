<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Prodi;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() : View
    {
        $prodi = Prodi::latest()->paginate(5);
        return view('prodi.index', compact('prodi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() : View
    {
        $jurusan = Jurusan::all();
        return view('prodi.create',compact('jurusan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) : RedirectResponse
    {
        $this->inputValidation($request);
        Prodi::create($request->all());
        return redirect()
            ->route('prodi.index')
            ->with('success', 'Prodi telah dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Prodi $prodi) : View
    {
        return view('prodi.show', compact('prodi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prodi $prodi) : View
    {
        $jurusan = Jurusan::all();
        return view('prodi.edit', compact('prodi','jurusan'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prodi $prodi): RedirectResponse
    {
        $this->inputValidation($request);

        $prodi->update($request->all());

        return redirect()
            ->route('prodi.index')
            ->with('success', 'Program Studi telah diperbaharui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prodi $prodi): RedirectResponse
    {
        $prodi->delete();
        return redirect()
            ->route('prodi.index')
            ->with('success', 'Prodi telah dihapus');
    }

    private function inputValidation(Request $request) : void {
        $request->validate([
            'nama_prodi' => 'required',
        ]);
    }
}
