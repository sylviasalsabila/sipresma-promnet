<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\Dosen;
use App\Models\Lomba;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    public function index()
    {
        // Mahasiswa hanya melihat pengajuannya sendiri; Dosen & Admin melihat semua
        if (Auth::user()->role === 'mahasiswa') {
            $pengajuans = Pengajuan::with(['user', 'dosen', 'lomba'])
                ->where('user_id', Auth::id())
                ->latest()
                ->get();
        } else {
            $pengajuans = Pengajuan::with(['user', 'dosen', 'lomba'])
                ->latest()
                ->get();
        }

        return view('pengajuan.index', compact('pengajuans'));
    }

    public function create()
    {
        $dosens = Dosen::all();
        $lombas = Lomba::where('status', 'aktif')->get();
        return view('pengajuan.create', compact('dosens', 'lombas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'dosen_id' => 'required|exists:dosens,id',
            'lomba_id' => 'required|exists:lombas,id',
            'nama_tim' => 'required|string|max:255',
            'anggota_tim' => 'nullable|string|max:255',
            'judul_karya' => 'required|string|max:255',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status_acc'] = 'menunggu';

        Pengajuan::create($validated);

        return redirect()->route('pengajuan.index')->with('success', 'Pengajuan dosen pembimbing berhasil dikirim.');
    }

    public function edit(Pengajuan $pengajuan)
    {
        $dosens = Dosen::all();
        $lombas = Lomba::all();
        return view('pengajuan.edit', compact('pengajuan', 'dosens', 'lombas'));
    }

    public function update(Request $request, Pengajuan $pengajuan)
    {
        // Jika Dosen atau Admin yang memperbarui (Validasi ACC)
        if (in_array(Auth::user()->role, ['dosen', 'admin'])) {
            $validated = $request->validate([
                'status_acc' => 'required|in:menunggu,disetujui,ditolak',
                'catatan_dosen' => 'nullable|string',
            ]);

            $pengajuan->update($validated);
            return redirect()->route('pengajuan.index')->with('success', 'Status validasi bimbingan berhasil diperbarui.');
        }

        // Jika Mahasiswa yang mengedit data pengajuan
        $validated = $request->validate([
            'dosen_id' => 'required|exists:dosens,id',
            'lomba_id' => 'required|exists:lombas,id',
            'nama_tim' => 'required|string|max:255',
            'anggota_tim' => 'nullable|string|max:255',
            'judul_karya' => 'required|string|max:255',
        ]);

        $pengajuan->update($validated);

        return redirect()->route('pengajuan.index')->with('success', 'Data pengajuan berhasil diperbarui.');
    }

    public function destroy(Pengajuan $pengajuan)
    {
        $pengajuan->delete();
        return redirect()->route('pengajuan.index')->with('success', 'Pengajuan bimbingan berhasil dihapus.');
    }
}