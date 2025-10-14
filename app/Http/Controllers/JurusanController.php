<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

use App\Models\Jurusan;

class JurusanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $jurusan = Jurusan::latest()->paginate(5);
        return view('jurusan.index', compact('jurusan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('jurusan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->inputValidation($request);
        Jurusan::create($request->all());
        return redirect()
            ->route('jurusan.index')
            ->with('success', 'Jurusan telah dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Jurusan $jurusan): View
    {
        return view('jurusan.show', compact('jurusan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jurusan $jurusan): View
    {
        return view('jurusan.edit', compact('jurusan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jurusan $jurusan): RedirectResponse
    {
        $this->inputValidation($request);

        $jurusan->update($request->all());

        return redirect()
            ->route('jurusan.index')
            ->with('success', 'Jurusan telah diperbaharui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jurusan $jurusan): RedirectResponse
    {
        
        $jurusan->delete();
        return redirect()
            ->route('jurusan.index')
            ->with('success', 'Jurusan telah dihapus');
    }

    private function inputValidation(Request $request) : void {
        $request->validate([
            'nama_jurusan' => 'required',
        ]);
    }
}
