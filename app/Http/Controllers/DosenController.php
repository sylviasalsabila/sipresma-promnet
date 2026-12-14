<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::latest()->get();

        $pengajuanDisetujui = Pengajuan::whereIn(
            DB::raw('LOWER(TRIM(COALESCE(status_acc, "")))'),
            ['disetujui', 'diterima', 'aktif', 'approved', 'menunggu_selesai']
        )->get();

        $userIdsByName = User::pluck('id', 'name');

        foreach ($dosens as $dosen) {
            $matchedUserId = $userIdsByName[$dosen->nama_dosen] ?? null;

            $terpakai = $pengajuanDisetujui->filter(function ($item) use ($dosen, $matchedUserId) {
                $dosenId = (string) $item->dosen_id;
                if ($dosenId === (string) $dosen->id) {
                    return true;
                }
                if ($matchedUserId !== null && $dosenId === (string) $matchedUserId) {
                    return true;
                }
                return false;
            })->count();

            $kuotaDasar = (int) ($dosen->kuota_bimbingan ?? 0);
            $dosen->sisa_kuota = max(0, $kuotaDasar - $terpakai);
            $dosen->tim_terpakai = $terpakai;
        }

        return view('dosen_data.index', compact('dosens'));
    }

    public function create()
    {
        return view('dosen_data.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|string|max:50|unique:dosens,nip',
            'nama_dosen' => 'required|string|max:255',
            'bidang_keahlian' => 'required|string|max:255',
            'kuota_bimbingan' => 'required|integer|min:1',
            'no_wa' => 'nullable|string|max:25',
            'email' => 'nullable|email|max:255',
        ], [
            'nip.required' => 'NIP / NIDN wajib diisi.',
            'nip.unique' => 'NIP / NIDN tersebut sudah terdaftar.',
            'nama_dosen.required' => 'Nama dosen wajib diisi.',
            'bidang_keahlian.required' => 'Bidang keahlian wajib diisi.',
            'kuota_bimbingan.required' => 'Kuota bimbingan wajib diisi.',
            'email.email' => 'Format email dosen tidak valid.',
        ]);

        Dosen::create($validated);

        return redirect()
            ->route('dosen-data.index')
            ->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function edit(Dosen $dosen_datum)
    {
        return view('dosen_data.edit', ['dosen' => $dosen_datum]);
    }

    public function update(Request $request, Dosen $dosen_datum)
    {
        $validated = $request->validate([
            'nip' => 'required|string|max:50|unique:dosens,nip,' . $dosen_datum->id,
            'nama_dosen' => 'required|string|max:255',
            'bidang_keahlian' => 'required|string|max:255',
            'kuota_bimbingan' => 'required|integer|min:1',
            'no_wa' => 'nullable|string|max:25',
            'email' => 'nullable|email|max:255',
        ], [
            'nip.required' => 'NIP / NIDN wajib diisi.',
            'nip.unique' => 'NIP / NIDN tersebut sudah digunakan dosen lain.',
            'nama_dosen.required' => 'Nama dosen wajib diisi.',
            'bidang_keahlian.required' => 'Bidang keahlian wajib diisi.',
            'kuota_bimbingan.required' => 'Kuota bimbingan wajib diisi.',
            'email.email' => 'Format email dosen tidak valid.',
        ]);

        $dosen_datum->update($validated);

        return redirect()
            ->route('dosen-data.index')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen_datum)
    {
        $dosen_datum->delete();

        return redirect()
            ->route('dosen-data.index')
            ->with('success', 'Data dosen berhasil dihapus.');
    }
}