<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'pengajuan_id',
    'tahapan_lomba',
    'peringkat_juara',
    'nomor_sertifikat',
    'file_sertifikat',
    'status_verifikasi',
])]
class Prestasi extends Model
{
    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }
}