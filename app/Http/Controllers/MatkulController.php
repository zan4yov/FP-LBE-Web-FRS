<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MatkulController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $matkul = Matkul::latest()->paginate(5);
        return view('matkul.index', compact('matkul'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('matkul.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_matkul' => 'required|string|unique:matkul,kode_matkul',
            'nama_matkul' => 'required|string',
            'sks' => 'required|integer',
        ]);

        Matkul::create($validated);
        return redirect()->route('matkul.index')->with('success', 'Mata kuliah berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $matkul = Matkul::with(['mahasiswa', 'dosen'])->findOrFail($id);
        return view('matkul.show', compact('matkul'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $matkul = Matkul::findOrFail($id);
        return view('matkul.edit', compact('matkul'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $matkul = Matkul::findOrFail($id);

        $validated = $request->validate([
            'kode_matkul' => 'required|string|unique:matkul,kode_matkul,' . $id,
            'nama_matkul' => 'required|string',
            'sks' => 'required|integer',
        ]);

        $matkul->update($validated);
        return redirect()->route('matkul.index')->with('success', 'Mata kuliah berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $matkul = Matkul::findOrFail($id);
        $matkul->delete();
        return redirect()->route('matkul.index')->with('success', 'Mata kuliah berhasil dihapus');
    }
}
