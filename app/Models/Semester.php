<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Semester extends Model
{
  use HasFactory, SoftDeletes;

  protected $table = 'tabel_semester';
  protected $fillable = ['id_semester', 'nama_semester', 'tahun_pelajaran', 'is_active'];

  public function rombel(): HasMany
  {
    return $this->hasMany(Rombel::class, 'semester_id');
  }

  public function detailSekolah(): HasMany
  {
    return $this->hasMany(DetailSekolah::class, 'semester_id');
  }

  public function riwayatSiswa(): HasMany
  {
    return $this->hasMany(AnggotaRombel::class, 'semester_id');
  }

  public function kalenderPendidikan(): HasMany
  {
    return $this->hasMany(KalenderPendidikan::class, 'semester_id');
  }
}
