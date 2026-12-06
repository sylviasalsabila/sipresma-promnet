<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Lomba;

class Kategori extends Model
{
    protected $fillable = [
        'nama_kategori',
        'deskripsi'
    ];

    public function lombas()
    {
        return $this->hasMany(Lomba::class);
    }
}