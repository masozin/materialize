<?php

use App\Http\Controllers\AnggotaRombelController;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;
use App\Http\Controllers\language\LanguageController;
use App\Http\Controllers\pages\HomePage;
use App\Http\Controllers\pages\MiscError;
use App\Http\Controllers\pages\Page2;
use App\Http\Controllers\pages\PtkController;
use App\Http\Controllers\pages\SekolahController;
use App\Http\Controllers\pages\SiswaController;
use App\Http\Controllers\pages\UserManagement;
use App\Http\Controllers\RombelController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\WaliKelasController;
use App\Http\Controllers\WilayahController;
use Illuminate\Support\Facades\Route;
use Laravel\Jetstream\Role;

//example
Route::get('/laravel/user-management', [UserManagement::class, 'UserManagement'])->name('laravel-example-user-management');
Route::resource('/user-list', UserManagement::class);

Route::get('/get-provinsi', [WilayahController::class, 'getProvinsi']);
Route::get('/get-kabupaten/{province_id}', [WilayahController::class, 'getKabupaten']);
Route::get('/get-kecamatan/{regency_id}', [WilayahController::class, 'getKecamatan']);
Route::get('/get-desa/{district_id}', [WilayahController::class, 'getDesa']);

// Main Page Route
Route::get('/', [HomePage::class, 'index'])->name('pages-home');
Route::get('/page-2', [Page2::class, 'index'])->name('pages-page-2');

// locale
Route::get('/lang/{locale}', [LanguageController::class, 'swap']);
Route::get('/pages/misc-error', [MiscError::class, 'index'])->name('pages-misc-error');

// authentication
Route::get('/auth/login-basic', [LoginBasic::class, 'index'])->name('auth-login-basic');
Route::get('/auth/register-basic', [RegisterBasic::class, 'index'])->name('auth-register-basic');

Route::middleware(['auth:sanctum'])->group(function () {
  Route::get('/page-sekolah', [SekolahController::class, 'index'])->name('page.sekolah');
  Route::get('/tabel-sekolah', [SekolahController::class, 'tabel'])->name('data.sekolah');
  Route::get('/sekolah/edit/{id}', [SekolahController::class, 'edit']);
  Route::get('/sekolah/update/{id}', [SekolahController::class, 'edit']);
  Route::post('/sekolah/store', [SekolahController::class, 'store']);
  Route::post('/sekolah/update/{id}', [SekolahController::class, 'update']);
  Route::delete('/sekolah/delete/{id}', [SekolahController::class, 'destroy']);
  Route::post('/sekolah/generateAkun/{id}', [SekolahController::class, 'generateAkun']);
  Route::get('/sekolah/fitur/{sekolah_id}', [SekolahController::class, 'getFitur']);
  Route::post('/admin/fitur/toggle', [SekolahController::class, 'toggleFitur']);
});

Route::middleware(['auth', 'role:Operator Sekolah|Admin|Guru Kelas', 'fitur:nilai'])->group(function () {
  Route::get('/ptk', [PtkController::class, 'index'])->name('page.ptk');
  Route::get('/ptk/data', [PtkController::class, 'data'])->name('ptk.data');
  Route::post('/ptk/store', [PtkController::class, 'store']);
  Route::get('/ptk/edit/{id}', [PtkController::class, 'edit']);
  Route::post('/ptk/update/{id}', [PtkController::class, 'update']);
  Route::delete('/ptk/delete/{id}', [PtkController::class, 'destroy']);
  Route::post('/ptk/generate-akun/{id}', [PtkController::class, 'generateAkun']);

  Route::get('/siswa', [SiswaController::class, 'index'])->name('page.siswa');
  Route::get('/siswa/tabel', [SiswaController::class, 'tabel']);
  Route::post('/siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
  Route::get('/siswa/edit/{id}', [SiswaController::class, 'edit']);
  Route::put('/siswa/update/{id}', [SiswaController::class, 'update'])->name('siswa.update');
  Route::put('/siswa/registrasi/{id}', [SiswaController::class, 'registrasi']);

  Route::get('/siswa/download-template', [SiswaController::class, 'downloadTemplate']);
  Route::post('/siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
});

Route::middleware(['auth', 'role:Operator Sekolah|Admin'])->group(function () {
  Route::get('/rombel', [RombelController::class, 'index'])->name('page.rombel');
  Route::get('/rombel/tabel', [RombelController::class, 'tabel']);
  Route::post('/rombel/store', [RombelController::class, 'store']);
  Route::post('/rombel/update/{id}', [RombelController::class, 'update']);
  Route::delete('/rombel/delete/{id}', [RombelController::class, 'destroy']);

  Route::get('/anggota-rombel/list/{id}', [AnggotaRombelController::class, 'anggotaRombel']);
  Route::get('/anggota-rombel/tersedia/{id}', [AnggotaRombelController::class, 'listSiswaTersedia']);
  Route::post('/anggota-rombel/store', [AnggotaRombelController::class, 'store']);
  Route::delete('/anggota-rombel/destroy/{id}', [AnggotaRombelController::class, 'destroy']); // ← tambahkan ini
  Route::get('/anggota-rombel/riwayat/{siswa_id}', [AnggotaRombelController::class, 'riwayatSiswa']);
});

Route::middleware(['auth', 'role:Guru Kelas'])->prefix('wali-kelas')->group(function () {
  Route::get('/{rombel_id}', [WaliKelasController::class, 'index'])->name('wali.kelas');
  Route::get('/{rombel_id}/siswa', [WaliKelasController::class, 'dataSiswa'])->name('wali.kelas.siswa');
  Route::get('/{rombel_id}/absensi', [WaliKelasController::class, 'absensi'])->name('wali.kelas.absensi');
});

Route::middleware(['auth', 'role:Operator Sekolah|Admin'])->group(function () {
  Route::post('/user/reset-password/{id}', [UserManagement::class, 'resetPassword']);
});

Route::middleware(['auth', 'role:Admin'])->group(function () {
  Route::get('/semester', [SemesterController::class, 'index'])->name('page.semester');
  Route::get('/semester/table', [SemesterController::class, 'table'])->name('semester.table');
  Route::post('/semester/store', [SemesterController::class, 'store']);
  Route::post('/semester/update/{id}', [SemesterController::class, 'update']);
  Route::delete('/semester/delete/{id}', [SemesterController::class, 'destroy']);
});

// Aset Sekolah — Operator Sekolah
Route::middleware(['auth', 'role:Operator Sekolah'])->group(function () {
  Route::get('/aset-sekolah', [App\Http\Controllers\AsetSekolahController::class, 'index'])
    ->name('page.aset-sekolah');
  Route::post('/aset-sekolah/upload', [App\Http\Controllers\AsetSekolahController::class, 'upload']);
  Route::post('/aset-sekolah/hapus', [App\Http\Controllers\AsetSekolahController::class, 'hapus']);
});

// SKHU — Operator Sekolah (dengan fitur 'skhu' jika pakai sistem fitur pro)
Route::middleware(['auth', 'role:Operator Sekolah'])->prefix('skhu')->group(function () {
  // Daftar siswa kelas akhir
  Route::get('/', [App\Http\Controllers\SkhuController::class, 'index'])
    ->name('page.skhu');

  // Form input nilai per siswa
  Route::get('/siswa/{siswa_id}', [App\Http\Controllers\SkhuController::class, 'formSiswa'])
    ->name('skhu.form-siswa');

  // Simpan nilai
  Route::post('/siswa/{siswa_id}/simpan', [App\Http\Controllers\SkhuController::class, 'simpan'])
    ->name('skhu.simpan');

  // Download PDF per siswa
  Route::get('/pdf/{skhu_id}', [App\Http\Controllers\SkhuController::class, 'generatePdf'])
    ->name('skhu.pdf');

  // Download semua (ZIP)
  Route::get('/download-bulk', [App\Http\Controllers\SkhuController::class, 'generateBulk'])
    ->name('skhu.bulk');

  // Mapel tambahan (muatan lokal)
  Route::post('/mapel/tambah', [App\Http\Controllers\SkhuController::class, 'tambahMapel']);
  Route::delete('/mapel/{mapel_id}', [App\Http\Controllers\SkhuController::class, 'hapusMapel']);
});

// API Publik — cek SKHU berdasarkan NISN (tidak perlu auth)
Route::get('/api/skhu/{nisn}', [App\Http\Controllers\SkhuController::class, 'apiPublik'])
  ->name('api.skhu');

Route::prefix('master')->name('master.')->middleware(['auth', 'role:Admin', 'semester.session'])->group(function () {

  // ── Data Master Mapel ─────────────────────────────────────────────────────
  Route::prefix('mapel')->name('mapel.')->controller(\App\Http\Controllers\MapelController::class)->group(function () {

    Route::get('/',                       'index')->name('index');
    Route::post('/',                      'store')->name('store');
    Route::put('/{mapel}',               'update')->name('update');
    Route::delete('/{mapel}',            'destroy')->name('destroy');
    Route::post('/{mapel}/urutan-naik',  'urutanNaik')->name('urutan-naik');
    Route::post('/{mapel}/urutan-turun', 'urutanTurun')->name('urutan-turun');
    Route::post('/salin',                'salinTahunPelajaran')->name('salin');
  });
});

Route::get('/debug-excel', function () {
  $path = public_path('templates/template-import-siswa.xlsx');

  $collection = \Maatwebsite\Excel\Facades\Excel::toCollection(
    new \App\Imports\SiswaImport(1),
    $path
  );

  $sheet  = $collection->first();
  $baris1 = $sheet->first();

  return response()->json([
    'baris1_raw'  => $baris1->toArray(),
    'baris1_keys' => $baris1->keys()->toArray(),
    'baris2_raw'  => $sheet->get(1)?->toArray(),
    'total_baris' => $sheet->count(),
  ]);
});
