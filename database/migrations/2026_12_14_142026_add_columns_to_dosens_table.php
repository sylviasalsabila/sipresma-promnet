<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dosens', function (Blueprint $table) {
            $table->string('nip', 50)->unique()->after('id');
            $table->string('nama_dosen')->after('nip');
            $table->string('bidang_keahlian')->after('nama_dosen');
            $table->unsignedInteger('kuota_bimbingan')->default(5)->after('bidang_keahlian');
        });
    }

    public function down(): void
    {
        Schema::table('dosens', function (Blueprint $table) {
            $table->dropColumn(['nip', 'nama_dosen', 'bidang_keahlian', 'kuota_bimbingan']);
        });
    }
};