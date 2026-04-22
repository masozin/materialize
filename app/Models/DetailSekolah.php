<?php

namespace App\Models;

use App\Models\Province;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetailSekolah extends Model
{
  use HasFactory;

  protected $table = 'tabel_detail_sekolah';

  protected $fillable = [
    'semester_id',
    'sekolah_id',
    'nama_sekolah',
    'province_id',
    'regency_id',
    'district_id',
    'village_id',
    'alamat_sekolah',
    'kepala_sekolah',
    'nip'
  ];

  public function sekolah(): BelongsTo
  {
    return $this->belongsTo(Sekolah::class, 'sekolah_id');
  }

  public function semester(): BelongsTo
  {
    return $this->belongsTo(Semester::class, 'semester_id');
  }

  public function province(): BelongsTo
  {
    return $this->belongsTo(Province::class, 'province_id');
  }
  public function regency(): BelongsTo
  {
    return $this->belongsTo(Regency::class, 'province_id');
  }
  public function district(): BelongsTo
  {
    return $this->belongsTo(District::class, 'province_id');
  }
  public function village(): BelongsTo
  {
    return $this->belongsTo(Village::class, 'province_id');
  }
}
