<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kategori;

class Lomba extends Model
{
    protected $fillable = [
        'kategori_id',
        'bidang',
        'nama_lomba',
        'penyelenggara',
        'biaya',
        'deskripsi',
        'ketentuan',
        'poster',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi',
        'link_pendaftaran',
        'kontak_cp',
        'status',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class);
    }

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }
}