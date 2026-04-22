<?php

namespace Database\Seeders;

use App\Models\Fitur;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FiturSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    Fitur::insert([
      ['kode' => 'nilai',    'nama' => 'Manajemen Nilai',    'deskripsi' => 'Input dan laporan nilai siswa'],
      ['kode' => 'absensi',  'nama' => 'Absensi Digital',    'deskripsi' => 'Absensi harian siswa'],
      ['kode' => 'rapor',    'nama' => 'Cetak Rapor',        'deskripsi' => 'Generate rapor otomatis'],
      ['kode' => 'keuangan', 'nama' => 'Manajemen Keuangan', 'deskripsi' => 'SPP dan pembayaran'],
    ]);
  }
}
