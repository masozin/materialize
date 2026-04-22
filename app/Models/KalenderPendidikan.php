<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KalenderPendidikan extends Model
{
  protected $fillable = [
    'semester_id',
    'kegiatan',
    'is_absensi',
    'is_libur',
    'tanggal',
    'keterangan',
  ];

  public function semester()
  {
    return $this->belongsTo(Semester::class, 'semester_id');
  }
}
