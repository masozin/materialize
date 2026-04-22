<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mapel extends Model
{
  use HasFactory;

  protected $table    = 'tabel_mapel';
  protected $fillable = [
    'kelompok_mapel_id',
    'nama_mapel',
    'nama_mapel_sub',
    'jenjang',
    'tahun_pelajaran',
    'jenis',
    'sekolah_id',
    'urutan',
  ];

  public function kelompokMapel(): BelongsTo
  {
    return $this->belongsTo(KelompokMapel::class, 'kelompok_mapel_id');
  }

  public function sekolah(): BelongsTo
  {
    return $this->belongsTo(Sekolah::class);
  }

  public function skhuNilai(): HasMany
  {
    return $this->hasMany(SkhuNilai::class, 'mapel_id');
  }

  // Scope: mapel pokok (berlaku semua sekolah)
  public function scopePokok($query)
  {
    return $query->where('jenis', 'pokok');
  }

  // Scope: mapel tambahan milik sekolah tertentu
  public function scopeTambahan($query, int $sekolahId)
  {
    return $query->where('jenis', 'tambahan')
      ->where('sekolah_id', $sekolahId);
  }

  // Scope: semua mapel untuk jenjang + tahun pelajaran + sekolah tertentu
  public function scopeUntukSekolah($query, string $jenjang, string $tahunPelajaran, int $sekolahId)
  {
    return $query->where('jenjang', $jenjang)
      ->where('tahun_pelajaran', $tahunPelajaran)
      ->where(function ($q) use ($sekolahId) {
        $q->whereNull('sekolah_id')          // mapel pokok
          ->orWhere('sekolah_id', $sekolahId); // mapel tambahan sekolah ini
      })
      ->orderBy('urutan');
  }
}
