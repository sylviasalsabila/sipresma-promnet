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
        Schema::create('prestasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuans')->onDelete('cascade');
            $table->string('tahapan_lomba')->default('Penyisihan'); // Pendaftaran, Penyisihan, Final, Selesai
            $table->string('peringkat_juara')->nullable(); // Misal: Juara 1, Finalis, Harapan 2
            $table->string('nomor_sertifikat')->nullable();
            $table->string('file_sertifikat')->nullable();
            $table->string('status_verifikasi')->default('pending'); // pending, valid, ditolak
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestasis');
    }
};
