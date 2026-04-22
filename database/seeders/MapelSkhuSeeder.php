<?php

namespace Database\Seeders;

use App\Models\KelompokMapel;
use App\Models\Mapel;
use Illuminate\Database\Seeder;

class MapelSkhuSeeder extends Seeder
{
  // Tahun pelajaran default untuk seeder pertama
  // Jalankan ulang seeder dengan tahun berbeda untuk tahun berikutnya
  const TAHUN = '2024/2025';

  public function run(): void
  {
    $this->seedSD();
    $this->seedSMP();
    $this->seedSMA();
  }

  // ── SD (Kurikulum Merdeka) ────────────────────────────────────────────
  private function seedSD(): void
  {
    // Kelompok Mapel SD
    $kelompokA = KelompokMapel::create([
      'nama'    => 'Kelompok A',
      'jenjang' => 'SD',
      'urutan'  => 1,
    ]);

    $muatanLokal = KelompokMapel::create([
      'nama'    => 'Muatan Lokal',
      'jenjang' => 'SD',
      'urutan'  => 2,
    ]);

    // Mapel Pokok SD — Kurikulum Merdeka
    $mapelSD = [
      ['kelompok' => $kelompokA, 'nama' => 'Pendidikan Agama dan Budi Pekerti',                'urutan' => 1],
      ['kelompok' => $kelompokA, 'nama' => 'Pendidikan Pancasila dan Kewarganegaraan',          'urutan' => 2],
      ['kelompok' => $kelompokA, 'nama' => 'Bahasa Indonesia',                                  'urutan' => 3],
      ['kelompok' => $kelompokA, 'nama' => 'Matematika',                                        'urutan' => 4],
      ['kelompok' => $kelompokA, 'nama' => 'Ilmu Pengetahuan Alam dan Sosial',                  'urutan' => 5],
      ['kelompok' => $kelompokA, 'nama' => 'Pendidikan Jasmani, Olahraga dan Kesehatan',        'urutan' => 6],
      ['kelompok' => $kelompokA, 'nama' => 'Seni dan Budaya',                                   'urutan' => 7],
      ['kelompok' => $kelompokA, 'nama' => 'Bahasa Inggris',                                    'urutan' => 8],
      // Muatan Lokal diisi oleh operator per sekolah (jenis = 'tambahan')
      // Contoh: Budaya Komering, Bahasa Daerah, dll
    ];

    foreach ($mapelSD as $m) {
      Mapel::create([
        'kelompok_mapel_id' => $m['kelompok']->id,
        'nama_mapel'        => $m['nama'],
        'jenjang'           => 'SD',
        'tahun_pelajaran'   => self::TAHUN,
        'jenis'             => 'pokok',
        'sekolah_id'        => null,
        'urutan'            => $m['urutan'],
      ]);
    }
  }

  // ── SMP (Kurikulum Merdeka) ───────────────────────────────────────────
  private function seedSMP(): void
  {
    $kelompokA = KelompokMapel::create([
      'nama'    => 'Kelompok A',
      'jenjang' => 'SMP',
      'urutan'  => 1,
    ]);

    $kelompokB = KelompokMapel::create([
      'nama'    => 'Kelompok B',
      'jenjang' => 'SMP',
      'urutan'  => 2,
    ]);

    $muatanLokal = KelompokMapel::create([
      'nama'    => 'Muatan Lokal',
      'jenjang' => 'SMP',
      'urutan'  => 3,
    ]);

    $mapelSMP = [
      // Kelompok A — Mapel Umum
      ['kelompok' => $kelompokA, 'nama' => 'Pendidikan Agama dan Budi Pekerti',                'urutan' => 1],
      ['kelompok' => $kelompokA, 'nama' => 'Pendidikan Pancasila',                             'urutan' => 2],
      ['kelompok' => $kelompokA, 'nama' => 'Bahasa Indonesia',                                  'urutan' => 3],
      ['kelompok' => $kelompokA, 'nama' => 'Matematika',                                        'urutan' => 4],
      ['kelompok' => $kelompokA, 'nama' => 'Ilmu Pengetahuan Alam',                             'urutan' => 5],
      ['kelompok' => $kelompokA, 'nama' => 'Ilmu Pengetahuan Sosial',                           'urutan' => 6],
      ['kelompok' => $kelompokA, 'nama' => 'Bahasa Inggris',                                    'urutan' => 7],

      // Kelompok B — Mapel Peminatan/Pengembangan
      ['kelompok' => $kelompokB, 'nama' => 'Seni Budaya',                                       'urutan' => 8],
      ['kelompok' => $kelompokB, 'nama' => 'Pendidikan Jasmani, Olahraga dan Kesehatan',        'urutan' => 9],
      ['kelompok' => $kelompokB, 'nama' => 'Informatika',                                       'urutan' => 10],
      ['kelompok' => $kelompokB, 'nama' => 'Prakarya',                                          'urutan' => 11],
    ];

    foreach ($mapelSMP as $m) {
      Mapel::create([
        'kelompok_mapel_id' => $m['kelompok']->id,
        'nama_mapel'        => $m['nama'],
        'jenjang'           => 'SMP',
        'tahun_pelajaran'   => self::TAHUN,
        'jenis'             => 'pokok',
        'sekolah_id'        => null,
        'urutan'            => $m['urutan'],
      ]);
    }
  }

  // ── SMA (Kurikulum Merdeka) ───────────────────────────────────────────
  private function seedSMA(): void
  {
    $kelompokA = KelompokMapel::create([
      'nama'    => 'Kelompok A (Umum)',
      'jenjang' => 'SMA',
      'urutan'  => 1,
    ]);

    $kelompokB = KelompokMapel::create([
      'nama'    => 'Kelompok B (Umum)',
      'jenjang' => 'SMA',
      'urutan'  => 2,
    ]);

    $kelompokC = KelompokMapel::create([
      'nama'    => 'Kelompok C (Peminatan)',
      'jenjang' => 'SMA',
      'urutan'  => 3,
    ]);

    $muatanLokal = KelompokMapel::create([
      'nama'    => 'Muatan Lokal',
      'jenjang' => 'SMA',
      'urutan'  => 4,
    ]);

    $mapelSMA = [
      // Kelompok A
      ['kelompok' => $kelompokA, 'nama' => 'Pendidikan Agama dan Budi Pekerti',                'urutan' => 1],
      ['kelompok' => $kelompokA, 'nama' => 'Pendidikan Pancasila',                             'urutan' => 2],
      ['kelompok' => $kelompokA, 'nama' => 'Bahasa Indonesia',                                  'urutan' => 3],
      ['kelompok' => $kelompokA, 'nama' => 'Matematika',                                        'urutan' => 4],
      ['kelompok' => $kelompokA, 'nama' => 'Sejarah Indonesia',                                 'urutan' => 5],
      ['kelompok' => $kelompokA, 'nama' => 'Bahasa Inggris',                                    'urutan' => 6],

      // Kelompok B
      ['kelompok' => $kelompokB, 'nama' => 'Seni Budaya',                                       'urutan' => 7],
      ['kelompok' => $kelompokB, 'nama' => 'Pendidikan Jasmani, Olahraga dan Kesehatan',        'urutan' => 8],
      ['kelompok' => $kelompokB, 'nama' => 'Prakarya dan Kewirausahaan',                        'urutan' => 9],

      // Kelompok C — Peminatan (operator bisa tambah sesuai jurusan)
      // MIPA
      ['kelompok' => $kelompokC, 'nama' => 'Matematika Peminatan',                              'urutan' => 10],
      ['kelompok' => $kelompokC, 'nama' => 'Biologi',                                           'urutan' => 11],
      ['kelompok' => $kelompokC, 'nama' => 'Fisika',                                            'urutan' => 12],
      ['kelompok' => $kelompokC, 'nama' => 'Kimia',                                             'urutan' => 13],
    ];

    foreach ($mapelSMA as $m) {
      Mapel::create([
        'kelompok_mapel_id' => $m['kelompok']->id,
        'nama_mapel'        => $m['nama'],
        'jenjang'           => 'SMA',
        'tahun_pelajaran'   => self::TAHUN,
        'jenis'             => 'pokok',
        'sekolah_id'        => null,
        'urutan'            => $m['urutan'],
      ]);
    }
  }
}
