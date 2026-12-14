<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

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
        // Ambil pengajuan milik mahasiswa yang sudah di-ACC dosen (termasuk yang sedang/sudah selesai bimbingan)
        $pengajuans = Pengajuan::with('lomba')
            ->where('user_id', Auth::id())
            ->whereIn('status_acc', ['disetujui', 'menunggu_selesai', 'selesai'])
            ->latest()
            ->get();

        return view('prestasi.create', compact('pengajuans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pengajuan_id' => [
                'required',
                Rule::exists('pengajuans', 'id')->where(function ($query) {
                    $query->where('user_id', Auth::id())
                        ->whereIn('status_acc', ['disetujui', 'menunggu_selesai', 'selesai']);
                }),
            ],
            'tahapan_lomba' => 'required|string|max:255',
            'peringkat_juara' => 'nullable|string|max:255',
            'nomor_sertifikat' => 'nullable|string|max:255',
            'file_sertifikat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'pengajuan_id.exists' => 'Pilih tim bimbingan milikmu yang sudah disetujui (ACC) dosen.',
            'file_sertifikat.max' => 'Ukuran file sertifikat maksimal 5 MB.',
        ]);

        if ($request->hasFile('file_sertifikat')) {
            $validated['file_sertifikat'] = $request->file('file_sertifikat')->store('sertifikat', 'public');
        }

        $punyaSertifikat = !empty($validated['file_sertifikat']) || !empty(trim((string) ($validated['nomor_sertifikat'] ?? '')));
        $validated['status_verifikasi'] = $punyaSertifikat ? 'pending' : 'tanpa_sertifikat';

        Prestasi::create($validated);

        return redirect()->route('prestasi.index')->with('success', 'Data progres & sertifikat prestasi berhasil disimpan.');
    }

    public function edit(Prestasi $prestasi)
    {
        $prestasi->loadMissing('pengajuan');

        if (Auth::user()->role === 'mahasiswa' && ($prestasi->pengajuan->user_id ?? null) !== Auth::id()) {
            abort(403);
        }

        $punyaSertifikat = !empty($prestasi->file_sertifikat) || !empty(trim((string) $prestasi->nomor_sertifikat));

        if (Auth::user()->role === 'admin' && !$punyaSertifikat) {
            return redirect()->route('prestasi.index')
                ->with('error', 'Data ini hanya catatan progres lomba tanpa sertifikat, sehingga tidak memerlukan verifikasi admin.');
        }

        return view('prestasi.edit', compact('prestasi'));
    }

    public function update(Request $request, Prestasi $prestasi)
    {
        $prestasi->loadMissing('pengajuan');
        $punyaSertifikatSekarang = !empty($prestasi->file_sertifikat) || !empty(trim((string) $prestasi->nomor_sertifikat));

        // Jika Admin yang memverifikasi sertifikat (hanya jika ada sertifikat)
        if (Auth::user()->role === 'admin') {
            if (!$punyaSertifikatSekarang) {
                return redirect()->route('prestasi.index')
                    ->with('error', 'Progres tanpa sertifikat tidak memerlukan verifikasi admin.');
            }

            $validated = $request->validate([
                'status_verifikasi' => 'required|in:pending,valid,ditolak',
            ]);

            $prestasi->update($validated);
            return redirect()->route('prestasi.index')->with('success', 'Status verifikasi sertifikat berhasil diperbarui.');
        }

        if (($prestasi->pengajuan->user_id ?? null) !== Auth::id()) {
            abort(403);
        }

        // Jika Mahasiswa yang memperbarui progres / unggah ulang sertifikat
        $validated = $request->validate([
            'tahapan_lomba' => 'required|string|max:255',
            'peringkat_juara' => 'nullable|string|max:255',
            'nomor_sertifikat' => 'nullable|string|max:255',
            'file_sertifikat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'file_sertifikat.max' => 'Ukuran file sertifikat maksimal 5 MB.',
        ]);

        if ($request->hasFile('file_sertifikat')) {
            if (!empty($prestasi->file_sertifikat)) {
                Storage::disk('public')->delete($prestasi->file_sertifikat);
            }
            $validated['file_sertifikat'] = $request->file('file_sertifikat')->store('sertifikat', 'public');
        }

        $fileAkhir = $validated['file_sertifikat'] ?? $prestasi->file_sertifikat;
        $nomorAkhir = trim((string) ($validated['nomor_sertifikat'] ?? $prestasi->nomor_sertifikat));
        $punyaSertifikatAkhir = !empty($fileAkhir) || !empty($nomorAkhir);

        if (!$punyaSertifikatAkhir) {
            $validated['status_verifikasi'] = 'tanpa_sertifikat';
        } elseif (!in_array($prestasi->status_verifikasi, ['pending', 'valid', 'ditolak'], true)) {
            $validated['status_verifikasi'] = 'pending';
        }

        $prestasi->update($validated);

        return redirect()->route('prestasi.index')->with('success', 'Progres lomba berhasil diperbarui.');
    }

    public function destroy(Prestasi $prestasi)
    {
        $prestasi->loadMissing('pengajuan');

        if (Auth::user()->role === 'mahasiswa' && ($prestasi->pengajuan->user_id ?? null) !== Auth::id()) {
            abort(403);
        }

        if (!empty($prestasi->file_sertifikat)) {
            Storage::disk('public')->delete($prestasi->file_sertifikat);
        }

        $prestasi->delete();
        return redirect()->route('prestasi.index')->with('success', 'Data prestasi berhasil dihapus.');
    }
}