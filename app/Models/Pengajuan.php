<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'dosen_id',
    'lomba_id',
    'nama_tim',
    'anggota_tim',
    'judul_karya',
    'status_acc',
    'catatan_dosen',
])]
class Pengajuan extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    public function lomba()
    {
        return $this->belongsTo(Lomba::class);
    }

    public function prestasis()
    {
        return $this->hasMany(Prestasi::class);
    }
}