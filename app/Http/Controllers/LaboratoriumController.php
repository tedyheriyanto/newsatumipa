<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\Laboratorium;
use App\Models\Prodi;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LaboratoriumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() : View
    {
        $laboratorium = Laboratorium::latest()->paginate(5);
        return view('laboratorium.index', compact('laboratorium'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() : View
    {
        $prodi = Prodi::all();
        $dosen = Dosen::orderBy('nama_dosen','asc')->get();
        return view('laboratorium.create',compact('prodi','dosen'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) : RedirectResponse
    {
        $this->inputValidation($request);
        Laboratorium::create($request->all());
        return redirect()
            ->route('laboratorium.index')
            ->with('success', 'laboratorium telah dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Laboratorium $laboratorium) : View
    {
        return view('laboratorium.show', compact('laboratorium'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Laboratorium $laboratorium) : View
    {
        $prodi = Prodi::all();
        $kalab = Dosen::all();
        return view('laboratorium.edit', compact('laboratorium','prodi','kalab'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Laboratorium $laboratorium): RedirectResponse
    {
        $this->inputValidation($request);

        $laboratorium->update($request->all());

        return redirect()
            ->route('laboratorium.show',[$laboratorium])
            ->with('success', 'Program Studi telah diperbaharui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Laboratorium $laboratorium): RedirectResponse
    {
        $laboratorium->delete();
        return redirect()
            ->route('laboratorium.index')
            ->with('success', 'laboratorium telah dihapus');
    }

    private function inputValidation(Request $request) : void {
        $request->validate([
            'nama_lab' => 'required',
        ]);
    }
}
