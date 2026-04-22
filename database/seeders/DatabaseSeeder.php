<?php

namespace Database\Seeders;

use App\Models\Ptk;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Rombel;
use App\Models\Sekolah;
use App\Models\Semester;
use App\Models\AnggotaRombel;
use App\Models\RegistrasiSiswa;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   */
  public function run(): void
  {
    $roleAdmin = Role::firstOrCreate(['name' => 'Admin']);

    $admin = User::factory()->create([
      'name' => 'Administrator',
      'user_name' => "admin",
      'email' => 'admin@example.com',
      'password' => Hash::make('password'), // Pastikan password diketahui
    ]);
    $admin->assignRole($roleAdmin);

    // User::factory(10)->create();

    // $sekolah = Sekolah::factory()->create();
    // $ptk = Ptk::factory(10)->create();

    // $dataSemester = [
    //   ['id' => '24251', 'nama' => '2024/2025 Ganjil', 'thn' => '2024/2025', 'active' => false],
    //   ['id' => '24252', 'nama' => '2024/2025 Genap', 'thn' => '2024/2025', 'active' => true],
    // ];

    // foreach ($dataSemester as $ds) {
    //   $semester = Semester::create([
    //     'id_semester' => $ds['id'],
    //     'nama_semester' => $ds['nama'],
    //     'tahun_pelajaran' => $ds['thn'],
    //     'is_active' => $ds['active']
    //   ]);

    //   // 3. Buat Rombel dan hubungkan dengan Guru sebagai Wali Kelas
    //   foreach (['1.A', '1.B', '2'] as $index => $namaKelas) {
    //     $tingkat = intval(substr($namaKelas, 0, 1));

    //     $rombel = Rombel::create([
    //       'nama_rombel' => $namaKelas,
    //       'semester_id' => $semester->id,
    //       'sekolah_id'  => $sekolah->id,
    //       'tingkat'     => $tingkat,
    //       'ptk_id'      => $ptk[$index]->id, // Ambil ID dari koleksi guru yang sudah dibuat
    //     ]);

    //     // 4. Buat 10 Siswa
    //     $siswas = Siswa::factory(10)->create();

    //     // 5. Isi Tabel anggota rombel
    //     foreach ($siswas as $idx => $siswa) {
    //       AnggotaRombel::create([
    //         'siswa_id'    => $siswa->id,
    //         'rombel_id'   => $rombel->id,
    //         'semester_id' => $semester->id,
    //         'start_date'  => now()
    //       ]);

    //       RegistrasiSiswa::create([
    //         'siswa_id'        => $siswa->id,
    //         'sekolah_id'      => $sekolah->id,
    //         'nis'             => ($index * 10) + $idx + 1,
    //         'tanggal_diterima' => now()
    //       ]);
    //     }
    //   }
    // };

    $this->call(IndoRegionProvinceSeeder::class);
    $this->call(IndoRegionRegencySeeder::class);
    $this->call(IndoRegionDistrictSeeder::class);
    $this->call(IndoRegionVillageSeeder::class);
  }
}
