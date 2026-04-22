<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::create('tabel_template_skhu', function (Blueprint $table) {
      $table->id();
      $table->enum('jenjang', ['SD', 'SMP', 'SMA', 'SMK']);
      $table->string('tahun_pelajaran');               // '2024/2025'
      // Path relatif dari resources/skhu-templates/
      // Contoh: 'sd/2024-2025' → resources/skhu-templates/sd/2024-2025.blade.php
      $table->string('nama_file');
      $table->string('keterangan')->nullable();
      $table->boolean('is_active')->default(true);
      $table->timestamps();

      $table->unique(['jenjang', 'tahun_pelajaran']);
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('tabel_template_skhu');
  }
};
