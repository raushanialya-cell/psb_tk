<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->string('no_pendaftaran')->unique();

            $table->foreignId('calon_siswa_id')
                  ->constrained('calon_siswa')
                  ->restrictOnDelete();

            $table->foreignId('periode_id')
                  ->constrained('periode')
                  ->restrictOnDelete();

            $table->date('tanggal_daftar');
            $table->enum('kelompok', ['A', 'B']);

            $table->enum('status', [
                'Menunggu',
                'Terverifikasi',
                'Diterima',
                'Tidak Diterima'
            ])->default('Menunggu');

            $table->text('catatan')->nullable();

            $table->unique([
                'calon_siswa_id',
                'periode_id'
            ]);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};