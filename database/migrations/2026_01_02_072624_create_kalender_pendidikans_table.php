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
    Schema::create('kalender_pendidikans', function (Blueprint $table) {
      $table->id();
      $table->foreignId('semseter_id')->constrained('tabel_semester')->cascadeOnDelete();
      $table->string('kegiatan'); //[minggu, kbm, asesmen, orientasi siswa, libnas, libur ahir semseter, lainnya] untuk pengelompokan dan pewarnaan
      $table->boolean('is_absensi')->default(true);
      $table->boolean('is_libur')->default(false);
      $table->date('tanggal')->unique();
      $table->string('keterangan')->nullable();
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('kalender_pendidikans');
  }
};
