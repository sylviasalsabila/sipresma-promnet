<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LombaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lombas = \App\Models\Lomba::all();
        return view('lomba.index', compact('lombas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = \App\Models\Kategori::all();

        return view('lomba.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lomba' => 'required',
            'penyelenggara' => 'required',
            'deskripsi' => 'nullable',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'nullable',
            'link_pendaftaran' => 'nullable|url',
            'status' => 'required',
            'kategori_id' => 'nullable|exists:kategoris,id'
        ]);

        \App\Models\Lomba::create($request->all());

        return redirect()->route('lomba.index')
            ->with('success', 'Data lomba berhasil ditambahkan!');
        }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $lomba = \App\Models\Lomba::findOrFail($id);
        $kategoris = \App\Models\Kategori::all();

        return view('lomba.edit', compact('lomba', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_lomba' => 'required',
            'penyelenggara' => 'required',
            'deskripsi' => 'nullable',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'nullable',
            'link_pendaftaran' => 'nullable|url',
            'status' => 'required',
            'kategori_id' => 'nullable|exists:kategoris,id'
        ]);

        $lomba = \App\Models\Lomba::findOrFail($id);

        $lomba->update($request->all());

        return redirect()->route('lomba.index')
            ->with('success', 'Data lomba berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lomba = \App\Models\Lomba::findOrFail($id);

        $lomba->delete();

        return redirect()->route('lomba.index')
            ->with('success', 'Data lomba berhasil dihapus!');
    }
}
