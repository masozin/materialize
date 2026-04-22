<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::create('tabel_kelompok_mapel', function (Blueprint $table) {
      $table->id();
      $table->string('nama');                          // 'Kelompok A', 'Muatan Lokal'
      $table->enum('jenjang', ['SD', 'SMP', 'SMA', 'SMK']);
      $table->unsignedTinyInteger('urutan')->default(1); // untuk sorting
      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('tabel_kelompok_mapel');
  }
};
