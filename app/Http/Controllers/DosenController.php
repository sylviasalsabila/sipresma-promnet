<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::latest()->get();
        return view('dosen_data.index', compact('dosens'));
    }

    public function create()
    {
        return view('dosen_data.create');
    }

    public function store(Request $request)
    {
        $validated =$request->validate([
            'nip' => 'required|unique:dosens,nip',
            'nama_dosen' => 'required|string|max:255',
            'bidang_keahlian' => 'required|string|max:255',
            'kuota_bimbingan' => 'required|integer|min:1',
        ]);

        Dosen::create($validated);

        return redirect()->route('dosen-data.index')->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function edit(Dosen $dosen_datum)
    {
        return view('dosen_data.edit', ['dosen' => $dosen_datum]);
    }

    public function update(Request $request, Dosen$dosen_datum)
    {
        $validated =$request->validate([
            'nip' => 'required|unique:dosens,nip,' . $dosen_datum->id,
            'nama_dosen' => 'required|string|max:255',
            'bidang_keahlian' => 'required|string|max:255',
            'kuota_bimbingan' => 'required|integer|min:1',
        ]);

        $dosen_datum->update($validated);

        return redirect()->route('dosen-data.index')->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen_datum)
    {
        $dosen_datum->delete();
        return redirect()->route('dosen-data.index')->with('success', 'Data dosen berhasil dihapus.');
    }
}