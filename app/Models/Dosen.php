<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    protected $fillable = [
        'nip',
        'nama_dosen',
        'bidang_keahlian',
        'kuota_bimbingan',
        'no_wa',
        'email',
    ];

    /**
     * Format nomor WA ke format 628xxx untuk link wa.me
     */
    public function getWaNumberAttribute(): ?string
    {
        if (empty($this->no_wa)) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $this->no_wa);

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class);
    }
}