<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Skhu extends Model
{
  use HasFactory;

  protected $table    = 'tabel_skhu';
  protected $fillable = [
    'siswa_id',
    'sekolah_id',
    'semester_id',
    'template_skhu_id',
    'nomor_surat',
    'nomor_ujian',
    'tanggal_mulai_ujian',
    'tanggal_selesai_ujian',
    'tanggal_terbit',
    'status',
    'generated_at',
  ];

  protected $casts = [
    'tanggal_mulai_ujian'   => 'date',
    'tanggal_selesai_ujian' => 'date',
    'tanggal_terbit'        => 'date',
    'generated_at'          => 'datetime',
  ];

  // ── Relasi ────────────────────────────────────────────────────────────
  public function siswa(): BelongsTo
  {
    return $this->belongsTo(Siswa::class);
  }

  public function sekolah(): BelongsTo
  {
    return $this->belongsTo(Sekolah::class);
  }

  public function semester(): BelongsTo
  {
    return $this->belongsTo(Semester::class);
  }

  public function template(): BelongsTo
  {
    return $this->belongsTo(TemplateSkhu::class, 'template_skhu_id');
  }

  public function nilais(): HasMany
  {
    return $this->hasMany(SkhuNilai::class, 'skhu_id')
      ->with('mapel.kelompokMapel')
      ->join('tabel_mapel', 'tabel_skhu_nilai.mapel_id', '=', 'tabel_mapel.id')
      ->orderBy('tabel_mapel.urutan')
      ->select('tabel_skhu_nilai.*');
  }

  // ── Helper untuk Template ─────────────────────────────────────────────

  // Nilai dikelompokkan per kelompok mapel
  // Return: ['Kelompok A' => [SkhuNilai, ...], 'Muatan Lokal' => [...]]
  public function nilaiPerKelompok(): array
  {
    $result = [];
    foreach ($this->nilais as $nilai) {
      $namaKelompok = $nilai->mapel->kelompokMapel->nama;
      $result[$namaKelompok][] = $nilai;
    }
    return $result;
  }

  // Nilai rata-rata semua mapel
  public function nilaiRataRata(): float
  {
    $nilais = $this->nilais->pluck('nilai');
    if ($nilais->isEmpty()) return 0;
    return round($nilais->avg(), 2);
  }

  // Ambil aset sekolah berdasarkan tipe
  // Dipakai di template: $skhu->aset('ttd_ks')
  public function aset(string $tipe): ?string
  {
    $aset = $this->sekolah->asets->where('tipe', $tipe)->first();
    return $aset ? $aset->absolute_path : null;
  }

  // Shortcut data yang sering dipakai di template
  public function getTahunPelajaranAttribute(): string
  {
    return $this->semester->tahun_pelajaran ?? '';
  }

  public function getNamaSekolahAttribute(): string
  {
    return $this->sekolah->detailTerbaru->nama_sekolah ?? '';
  }

  public function getKepalaSekolahAttribute(): string
  {
    return $this->sekolah->detailTerbaru->kepala_sekolah ?? '';
  }

  public function getNipKsAttribute(): string
  {
    return $this->sekolah->detailTerbaru->nip ?? '';
  }

  public function getNisAttribute(): string
  {
    return $this->siswa->registrasiTerbaru->nis ?? '';
  }
}

// ─────────────────────────────────────────────────────────────────────────────

class SkhuNilai extends Model
{
  protected $table    = 'tabel_skhu_nilai';
  protected $fillable = ['skhu_id', 'mapel_id', 'nilai'];

  protected $casts = ['nilai' => 'float'];

  public function skhu(): BelongsTo
  {
    return $this->belongsTo(Skhu::class);
  }

  public function mapel(): BelongsTo
  {
    return $this->belongsTo(Mapel::class);
  }
  
  // Helper: bersihkan tahun pelajaran untuk nama file
  // '2024/2025' → '2024-2025'
  public function getTahunPelajaranCleanAttribute(): string
  {
    return str_replace('/', '-', $this->tahun_pelajaran);
  }
}
