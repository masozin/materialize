<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KelompokMapel extends Model
{
  use HasFactory;

  protected $table    = 'tabel_kelompok_mapel';
  protected $fillable = ['nama', 'jenjang', 'urutan'];

  public function mapels(): HasMany
  {
    return $this->hasMany(Mapel::class, 'kelompok_mapel_id')
      ->orderBy('urutan');
  }
}
