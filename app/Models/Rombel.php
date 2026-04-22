<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Scopes\SekolahScope;

class Rombel extends Model
{
  use HasFactory;

  protected $table = 'tabel_rombel';
  protected $fillable = ['nama_rombel', 'tingkat', 'semester_id', 'ptk_id', 'sekolah_id'];

  public function semester(): BelongsTo
  {
    return $this->belongsTo(Semester::class);
  }

  public function ptk(): BelongsTo
  {
    return $this->belongsTo(Ptk::class);
  }

  public function anggotaRombel(): HasMany
  {
    return $this->hasMany(AnggotaRombel::class, 'rombel_id');
  }

  public function daftarSiswa()
  {
    return $this->belongsToMany(Siswa::class, 'tabel_anggota_rombel', 'rombel_id', 'siswa_id');
  }

  public function sekolah(): BelongsTo
  {
    return $this->belongsTo(Sekolah::class);
  }

  protected static function booted()
  {
    static::addGlobalScope(new SekolahScope);
  }
}
