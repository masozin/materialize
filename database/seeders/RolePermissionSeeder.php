<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use function Laravel\Prompts\form;

class RolePermissionSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

    $menu = ['user', 'ptk', 'rombel', 'siswa', 'anggota-rombel'];
    $aksi = ['index', 'view', 'create', 'edit', 'delete'];

    foreach ($menu as $m) {
      foreach ($aksi as $a) {
        Permission::firstOrCreate(['name' => "{$m}-{$a}"]);
      }
    }

    $extraPermissions = [
      'manage-semester',
      'manage-kalender-pendidikan',
      'manage-sekolah',
      'manage-detail-sekolah',
      'manage-rombel',
      'manage-ptk',
      'manage-registrasi-siswa'
    ];

    foreach ($extraPermissions as $permission) {
      Permission::firstOrCreate(["name" => $permission]);
    }

    $roleAdmin = Role::firstOrCreate(['name' => 'admin']);
    $roleOperator = Role::firstOrCreate(['name' => 'operator']);
    $roleWalas = Role::firstOrCreate(['name' => 'walas']);
    $roleGuru = Role::firstOrCreate(['name' => 'guru']);

    $roleAdmin->givePermissionTo(Permission::all());
    $roleOperator->givePermissionTo([
      'user-index',
      'user-view',
      'user-create',
      'user-edit',
      'user-delete',
      'siswa-index',
      'siswa-view',
      'siswa-create',
      'siswa-edit',
      'siswa-delete',
      'anggota-rombel-index',
      'anggota-rombel-view',
      'anggota-rombel-create',
      'anggota-rombel-edit',
      'anggota-rombel-delete',
      'manage-rombel',
      'manage-ptk',
      'manage-detail-sekolah',
      'manage-registrasi-siswa'
    ]);
    $roleWalas->givePermissionTo([
      'user-edit',
      'anggota-rombel-index',
      'siswa-view',
      'siswa-edit',
      'ptk-view'
    ]);
    $roleGuru->givePermissionTo([
      'user-edit',
      'anggota-rombel-index',
      'siswa-view',
      'ptk-view'
    ]);
  }
}
