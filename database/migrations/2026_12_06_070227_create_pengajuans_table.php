<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Mahasiswa yang mengajukan
            $table->foreignId('dosen_id')->constrained('dosens')->onDelete('cascade'); // Dosen pembimbing tujuan
            $table->foreignId('lomba_id')->constrained('lombas')->onDelete('cascade'); // Lomba yang diikuti
            $table->string('nama_tim');
            $table->string('anggota_tim')->nullable();
            $table->string('judul_karya');
            $table->string('status_acc')->default('menunggu'); // menunggu, disetujui, ditolak
            $table->text('catatan_dosen')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};
