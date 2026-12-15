<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\Dosen;
use App\Models\Lomba;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
        $lombas = Lomba::with('kategori')->where('status', 'aktif')->get();
        return view('pengajuan.create', compact('dosens', 'lombas'));
    }

    public function validasi(Pengajuan $pengajuan)
    {
        $pengajuan->load(['user', 'dosen', 'lomba']);

        return view('pengajuan.validasi', compact('pengajuan'));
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
        if (Auth::user()->role === 'mahasiswa' && $pengajuan->user_id !== Auth::id()) {
            abort(403);
        }

        $dosens = Dosen::all();
        $lombas = Lomba::with('kategori')->get();
        return view('pengajuan.edit', compact('pengajuan', 'dosens', 'lombas'));
    }

    public function update(Request $request, Pengajuan $pengajuan)
    {
        // 1. Jika Dosen atau Admin yang memperbarui (Validasi ACC / ACC Selesai Bimbingan)
        if (in_array(Auth::user()->role, ['dosen', 'admin'])) {
            $validated = $request->validate([
                'status_acc' => 'required|in:menunggu,disetujui,ditolak,menunggu_selesai,selesai',
                'catatan_dosen' => 'nullable|string',
            ]);

            $statusLama = strtolower((string) $pengajuan->status_acc);
            $statusBaru = strtolower((string) $validated['status_acc']);

            // Cegah ACC baru jika kuota aktif dosen sudah penuh
            if ($statusBaru === 'disetujui' && !in_array($statusLama, ['disetujui', 'menunggu_selesai'])) {
                $dosen = Dosen::find($pengajuan->dosen_id);
                if ($dosen) {
                    $matchedUserId = User::where('name', $dosen->nama_dosen)->value('id');
                    $terpakai = Pengajuan::whereIn(
                        DB::raw('LOWER(TRIM(COALESCE(status_acc, "")))'),
                        ['disetujui', 'diterima', 'aktif', 'approved', 'menunggu_selesai']
                    )->where(function ($q) use ($dosen, $matchedUserId) {
                        $q->where('dosen_id', $dosen->id);
                        if ($matchedUserId) {
                            $q->orWhere('dosen_id', $matchedUserId);
                        }
                    })->count();

                    $sisaKuota = max(0, (int) ($dosen->kuota_bimbingan ?? 0) - $terpakai);
                    if ($sisaKuota <= 0) {
                        return back()
                            ->withInput()
                            ->withErrors(['status_acc' => 'Kuota bimbingan aktif dosen ini sudah penuh. Selesaikan tim aktif terlebih dahulu jika ingin menyetujui pengajuan baru.']);
                    }
                }
            }

            $pengajuan->update($validated);

            $pesanSukses = $statusBaru === 'selesai'
                ? 'Bimbingan disetujui selesai dan kuota dosen otomatis tersedia kembali.'
                : 'Status validasi bimbingan berhasil diperbarui.';

            return redirect()->route('pengajuan.index')->with('success', $pesanSukses);
        }

        if ($pengajuan->user_id !== Auth::id()) {
            abort(403);
        }

        // 2. Jika Mahasiswa mengajukan "Selesai Bimbingan" (menunggu ACC dosen)
        if ($request->input('aksi_mahasiswa') === 'ajukan_selesai') {
            if (strtolower((string) $pengajuan->status_acc) !== 'disetujui') {
                return back()->withErrors([
                    'status_acc' => 'Hanya bimbingan yang sudah berstatus Disetujui (ACC) yang dapat diajukan selesai.',
                ]);
            }

            $pengajuan->update([
                'status_acc' => 'menunggu_selesai',
            ]);

            return redirect()
                ->route('pengajuan.index')
                ->with('success', 'Pengajuan selesai bimbingan telah dikirim. Menunggu konfirmasi (ACC) dosen pembimbing.');
        }

        // 3. Jika Mahasiswa mengedit data pengajuan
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
        if (Auth::user()->role === 'mahasiswa' && $pengajuan->user_id !== Auth::id()) {
            abort(403);
        }

        $pengajuan->delete();
        return redirect()->route('pengajuan.index')->with('success', 'Pengajuan bimbingan berhasil dihapus.');
    }
}