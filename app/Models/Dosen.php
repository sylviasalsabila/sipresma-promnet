<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nip', 'nama_dosen', 'bidang_keahlian', 'kuota_bimbingan'])]
class Dosen extends Model
{
    //
}