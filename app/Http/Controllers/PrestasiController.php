<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrestasiController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'mahasiswa') {
            $prestasis = Prestasi::with(['pengajuan.lomba', 'pengajuan.user'])
                ->whereHas('pengajuan', fn($q) => $q->where('user_id', Auth::id()))
                ->latest()
                ->get();
        } else {
            $prestasis = Prestasi::with(['pengajuan.lomba', 'pengajuan.user'])
                ->latest()
                ->get();
        }

        return view('prestasi.index', compact('prestasis'));
    }

    public function create()
    {
        // Ambil pengajuan milik mahasiswa yang sudah di-ACC dosen
        $pengajuans = Pengajuan::with('lomba')
            ->where('user_id', Auth::id())
            ->where('status_acc', 'disetujui')
            ->get();

        return view('prestasi.create', compact('pengajuans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pengajuan_id' => 'required|exists:pengajuans,id',
            'tahapan_lomba' => 'required|string',
            'peringkat_juara' => 'nullable|string|max:255',
            'nomor_sertifikat' => 'nullable|string|max:255',
            'file_sertifikat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('file_sertifikat')) {
            $validated['file_sertifikat'] = $request->file('file_sertifikat')->store('sertifikat', 'public');
        }

        $validated['status_verifikasi'] = 'pending';

        Prestasi::create($validated);

        return redirect()->route('prestasi.index')->with('success', 'Data progres & sertifikat prestasi berhasil disimpan.');
    }

    public function edit(Prestasi $prestasi)
    {
        return view('prestasi.edit', compact('prestasi'));
    }

    public function update(Request $request, Prestasi $prestasi)
    {
        // Jika Admin yang memverifikasi sertifikat
        if (Auth::user()->role === 'admin') {
            $validated = $request->validate([
                'status_verifikasi' => 'required|in:pending,valid,ditolak',
            ]);

            $prestasi->update($validated);
            return redirect()->route('prestasi.index')->with('success', 'Status verifikasi sertifikat berhasil diperbarui.');
        }

        // Jika Mahasiswa yang memperbarui progres / unggah ulang sertifikat
        $validated = $request->validate([
            'tahapan_lomba' => 'required|string',
            'peringkat_juara' => 'nullable|string|max:255',
            'nomor_sertifikat' => 'nullable|string|max:255',
            'file_sertifikat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('file_sertifikat')) {
            $validated['file_sertifikat'] = $request->file('file_sertifikat')->store('sertifikat', 'public');
        }

        $prestasi->update($validated);

        return redirect()->route('prestasi.index')->with('success', 'Progres lomba berhasil diperbarui.');
    }

    public function destroy(Prestasi $prestasi)
    {
        $prestasi->delete();
        return redirect()->route('prestasi.index')->with('success', 'Data prestasi berhasil dihapus.');
    }
}