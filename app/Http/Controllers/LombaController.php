<?php

namespace App\Http\Controllers;

use App\Models\Lomba;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LombaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lombas = Lomba::with('kategori')->latest()->get();
        return view('lomba.index', compact('lombas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('lomba.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lomba' => 'required',
            'penyelenggara' => 'required',
            'bidang' => 'nullable|string|max:255',
            'biaya' => 'nullable|string|max:255',
            'deskripsi' => 'nullable',
            'ketentuan' => 'nullable|string',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'nullable',
            'link_pendaftaran' => 'nullable|url',
            'kontak_cp' => 'nullable|string|max:100',
            'status' => 'required',
            'kategori_id' => 'nullable|exists:kategoris,id',
        ]);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('poster-lomba', 'public');
        }

        Lomba::create($validated);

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
        $lomba = Lomba::findOrFail($id);
        $kategoris = Kategori::all();

        return view('lomba.edit', compact('lomba', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_lomba' => 'required',
            'penyelenggara' => 'required',
            'bidang' => 'nullable|string|max:255',
            'biaya' => 'nullable|string|max:255',
            'deskripsi' => 'nullable',
            'ketentuan' => 'nullable|string',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'nullable',
            'link_pendaftaran' => 'nullable|url',
            'kontak_cp' => 'nullable|string|max:100',
            'status' => 'required',
            'kategori_id' => 'nullable|exists:kategoris,id',
        ]);

        $lomba = Lomba::findOrFail($id);

        if ($request->hasFile('poster')) {
            if ($lomba->poster) {
                Storage::disk('public')->delete($lomba->poster);
            }
            $validated['poster'] = $request->file('poster')->store('poster-lomba', 'public');
        }

        $lomba->update($validated);

        return redirect()->route('lomba.index')
            ->with('success', 'Data lomba berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lomba = Lomba::findOrFail($id);

        if ($lomba->poster) {
            Storage::disk('public')->delete($lomba->poster);
        }

        $lomba->delete();

        return redirect()->route('lomba.index')
            ->with('success', 'Data lomba berhasil dihapus!');
    }
}