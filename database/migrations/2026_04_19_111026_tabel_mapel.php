<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::create('tabel_mapel', function (Blueprint $table) {
      $table->id();
      $table->foreignId('kelompok_mapel_id')
        ->constrained('tabel_kelompok_mapel')
        ->cascadeOnDelete();
      $table->string('nama_mapel');
      $table->string('nama_mapel_sub')->nullable();    // contoh: 'a. Budaya Komering'
      $table->enum('jenjang', ['SD', 'SMP', 'SMA', 'SMK']);
      $table->string('tahun_pelajaran');               // '2024/2025'
      $table->enum('jenis', ['pokok', 'tambahan'])
        ->default('pokok');
      // NULL = berlaku semua sekolah (pokok)
      // diisi = hanya sekolah tertentu (tambahan/muatan lokal)
      $table->foreignId('sekolah_id')
        ->nullable()
        ->constrained('tabel_sekolah')
        ->nullOnDelete();
      $table->unsignedTinyInteger('urutan')->default(1);
      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('tabel_mapel');
  }
};
