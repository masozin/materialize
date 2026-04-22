<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Scopes\SekolahScope;

class Ptk extends Model
{
  use HasFactory, SoftDeletes;

  protected $table = 'tabel_ptk';
  protected $fillable = ['nama_ptk', 'nip', 'jenis_kelamin', 'jabatan', 'jenis_kepegawaian', 'user_id', 'sekolah_id'];

  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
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
