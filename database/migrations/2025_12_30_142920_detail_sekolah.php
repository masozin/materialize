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
    Schema::create('tabel_detail_sekolah', function (Blueprint $table) {
      $table->id();
      $table->foreignId('sekolah_id')->constrained('tabel_sekolah')->onDelete('cascade');
      $table->foreignId('semester_id')->constrained('tabel_semester')->onDelete('cascade');
      $table->string('nama_sekolah');
      $table->char('province_id', 2)->nullable();
      $table->char('regency_id', 4)->nullable();
      $table->char('district_id', 7)->nullable();
      $table->char('village_id', 10)->nullable();
      $table->text('alamat_sekolah')->nullable();
      $table->string('kepala_sekolah')->nullable();
      $table->char('nip', 18)->nullable();
      $table->timestamps();

      $table->foreign('province_id')->references('id')->on('ref_provinces')->onDelete('restrict');
      $table->foreign('regency_id')->references('id')->on('ref_regencies')->onDelete('restrict');
      $table->foreign('district_id')->references('id')->on('ref_districts')->onDelete('restrict');
      $table->foreign('village_id')->references('id')->on('ref_villages')->onDelete('restrict');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('tabel_detail_sekolah');
  }
};
