<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\RegistrasiSiswa;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class SiswaImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
  public function headingRow(): int
  {
    return 1;
  }

  protected int   $sekolahId;
  protected array $errors   = [];
  protected int   $berhasil = 0;

  public function __construct(int $sekolahId)
  {
    $this->sekolahId = $sekolahId;
  }

  public function collection(Collection $rows)
  {
    // ── Deteksi baris keterangan ─────────────────────────────────────────
    // Baris keterangan adalah baris pertama setelah heading yang berisi
    // teks panduan (bukan data nyata). Deteksi dari kolom nama_siswa.
    $firstRow     = $rows->first();
    $isKeterangan = $firstRow && (
      str_contains(strtolower((string)($firstRow->get('nama_siswa') ?? '')), 'nama') ||
      str_contains(strtolower((string)($firstRow->get('nisn') ?? '')), 'digit') ||
      str_contains(strtolower((string)($firstRow->get('nama_siswa') ?? '')), 'lengkap')
    );

    // Jika ada baris keterangan → skip, jika tidak → proses semua
    $dataRows = $isKeterangan ? $rows->skip(1)->values() : $rows->values();

    // Nomor baris awal di Excel (untuk laporan error)
    // heading=1, keterangan=2 (jika ada), data mulai dari 3 atau 2
    $offsetBaris = $isKeterangan ? 3 : 2;

    // Kumpulkan NISN & NIS yang sudah dipakai di baris sebelumnya
    // untuk deteksi duplikat antar baris dalam satu file
    $nisnDiFile = [];
    $nisDiFile  = [];

    // ── Tahap 1: Validasi SEMUA baris, tidak berhenti saat error ────────
    foreach ($dataRows as $index => $row) {
      $noBaris  = $offsetBaris + $index;
      $rowArray = $row->toArray();

      $rowErrors = $this->validateRow($rowArray, $noBaris, $nisnDiFile, $nisDiFile);

      // Catat NISN & NIS baris ini untuk cek duplikat baris berikutnya
      // (tetap catat meski ada error agar duplikat antar baris terdeteksi)
      $nisn = trim((string)($rowArray['nisn'] ?? ''));
      $nis  = trim((string)($rowArray['nis']  ?? ''));
      if ($nisn) $nisnDiFile[] = $nisn;
      if ($nis)  $nisDiFile[]  = $nis;

      foreach ($rowErrors as $error) {
        $this->errors[] = $error;
      }
    }

    // ── Jika ada error → batalkan semua, jangan insert apapun ───────────
    if (!empty($this->errors)) {
      return;
    }

    // ── Tahap 2: Semua valid → insert dalam satu transaction ─────────────
    DB::beginTransaction();
    try {
      foreach ($dataRows as $row) {
        $this->insertRow($row->toArray());
      }
      DB::commit();
      $this->berhasil = $dataRows->count();
    } catch (\Exception $e) {
      DB::rollBack();
      $this->errors[] = $this->err(
        '-',
        'Sistem',
        '-',
        'Terjadi kesalahan sistem: ' . $e->getMessage()
      );
    }
  }

  // ── Validasi satu baris ──────────────────────────────────────────────────
  private function validateRow(
    array $row,
    int $noBaris,
    array $nisnDiFile,
    array $nisDiFile
  ): array {
    $errors = [];

    // Helper: ambil nilai bersih dari kolom
    $val = fn($key) => trim((string)($row[$key] ?? ''));

    // ── Cek kolom wajib — SEMUA dicek, tidak berhenti di yang pertama ───
    $wajib = [
      'nama_siswa'        => 'Nama Siswa',
      'nisn'              => 'NISN',
      'jenis_kelamin'     => 'Jenis Kelamin',
      'tempat_lahir'      => 'Tempat Lahir',
      'tgl_lahir'         => 'Tanggal Lahir',
      'agama'             => 'Agama',
      'nama_ayah'         => 'Nama Ayah',
      'nama_ibu'          => 'Nama Ibu',
      'nis'               => 'NIS',
      'jenis_pendaftaran' => 'Jenis Pendaftaran',
      'tingkat'           => 'Tingkat',
      'tanggal_diterima'  => 'Tanggal Diterima',
    ];

    foreach ($wajib as $key => $label) {
      if (empty($val($key))) {
        $errors[] = $this->err($noBaris, $label, '-', "{$label} wajib diisi.");
      }
    }

    // ── Validasi format — tetap jalan meski ada kolom wajib yang kosong ─

    // NISN: 10 digit angka
    $nisn = $val('nisn');
    if ($nisn) {
      if (!preg_match('/^\d{10}$/', $nisn)) {
        $errors[] = $this->err(
          $noBaris,
          'NISN',
          $nisn,
          'NISN harus tepat 10 digit angka.'
        );
      } elseif (Siswa::where('nisn', $nisn)->exists()) {
        $errors[] = $this->err(
          $noBaris,
          'NISN',
          $nisn,
          'NISN sudah terdaftar di database.'
        );
      } elseif (in_array($nisn, $nisnDiFile)) {
        $errors[] = $this->err(
          $noBaris,
          'NISN',
          $nisn,
          'NISN duplikat dalam file Excel.'
        );
      }
    }

    // NIK: 16 digit jika diisi
    $nik = $val('nik');
    if ($nik && !preg_match('/^\d{16}$/', $nik)) {
      $errors[] = $this->err($noBaris, 'NIK', $nik, 'NIK harus 16 digit angka.');
    }

    // Jenis kelamin
    $jk = strtoupper($val('jenis_kelamin'));
    if ($jk && !in_array($jk, ['L', 'P'])) {
      $errors[] = $this->err(
        $noBaris,
        'Jenis Kelamin',
        $jk,
        'Jenis kelamin harus L atau P.'
      );
    }

    // Agama — case insensitive
    $agama      = $val('agama');
    $agamaValid = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Khonghucu'];
    $agamaNorm  = ucfirst(strtolower($agama));
    if ($agama && !in_array($agamaNorm, $agamaValid)) {
      $errors[] = $this->err(
        $noBaris,
        'Agama',
        $agama,
        'Agama tidak valid. Pilihan: ' . implode(', ', $agamaValid)
      );
    }

    // Tanggal lahir
    $tglLahir = $val('tgl_lahir');
    if ($tglLahir && !$this->isValidDate($row['tgl_lahir'])) {
      $errors[] = $this->err(
        $noBaris,
        'Tanggal Lahir',
        $tglLahir,
        'Format tidak valid. Gunakan YYYY-MM-DD. Contoh: 2015-01-15'
      );
    }

    // Jenis pendaftaran — case insensitive
    // 'baru', 'BARU', 'Baru' semuanya diterima
    $jenPend     = $val('jenis_pendaftaran');
    $jenPendNorm = ucfirst(strtolower($jenPend));
    if ($jenPend && !in_array($jenPendNorm, ['Baru', 'Pindahan'])) {
      $errors[] = $this->err(
        $noBaris,
        'Jenis Pendaftaran',
        $jenPend,
        'Harus Baru atau Pindahan (tidak case sensitive).'
      );
    }

    // Tingkat
    $tingkat = $val('tingkat');
    if ($tingkat !== '' && ((int)$tingkat < 1 || (int)$tingkat > 12)) {
      $errors[] = $this->err(
        $noBaris,
        'Tingkat',
        $tingkat,
        'Tingkat harus antara 1-12.'
      );
    }

    // Tanggal diterima
    $tglDiterima = $val('tanggal_diterima');
    if ($tglDiterima && !$this->isValidDate($row['tanggal_diterima'])) {
      $errors[] = $this->err(
        $noBaris,
        'Tanggal Diterima',
        $tglDiterima,
        'Format tidak valid. Gunakan YYYY-MM-DD. Contoh: 2024-07-15'
      );
    }

    // NIS unik per sekolah
    $nis = $val('nis');
    if ($nis) {
      if (RegistrasiSiswa::where('nis', $nis)
        ->where('sekolah_id', $this->sekolahId)->exists()
      ) {
        $errors[] = $this->err(
          $noBaris,
          'NIS',
          $nis,
          'NIS sudah terdaftar di sekolah ini.'
        );
      } elseif (in_array($nis, $nisDiFile)) {
        $errors[] = $this->err(
          $noBaris,
          'NIS',
          $nis,
          'NIS duplikat dalam file Excel.'
        );
      }
    }

    return $errors;
  }

  // ── Insert satu baris ────────────────────────────────────────────────────
  private function insertRow(array $row): void
  {
    $val = fn($key) => trim((string)($row[$key] ?? '')) ?: null;

    // Wali: jika kosong ikut ayah
    $namaWali      = $val('nama_wali')      ?? $val('nama_ayah');
    $nikWali       = $val('nik_wali')       ?? $val('nik_ayah');
    $tahunWali     = $val('tahun_wali')     ?? $val('tahun_ayah');
    $pekerjaanWali = $val('pekerjaan_wali') ?? $val('pekerjaan_ayah');
    $noHpWali      = $val('no_hp_wali')     ?? $val('no_hp_ayah');

    // Normalize ke Title Case sebelum disimpan
    $agama            = ucfirst(strtolower($val('agama') ?? ''));
    $jenisPendaftaran = ucfirst(strtolower($val('jenis_pendaftaran') ?? ''));

    $siswa = Siswa::create([
      'nama_siswa'     => $val('nama_siswa'),
      'nisn'           => $val('nisn'),
      'nik'            => $val('nik'),
      'jenis_kelamin'  => strtoupper($val('jenis_kelamin') ?? ''),
      'tempat_lahir'   => $val('tempat_lahir'),
      'tgl_lahir'      => $this->parseDate($row['tgl_lahir'] ?? ''),
      'agama'          => $agama,
      'alamat'         => $val('alamat'),
      // Jika disabilitas kosong → default 'Tidak ada'
      'disabilitas'    => $val('disabilitas') ?? 'Tidak ada',
      'nama_ayah'      => $val('nama_ayah'),
      'nik_ayah'       => $val('nik_ayah'),
      'tahun_ayah'     => $val('tahun_ayah'),
      'pekerjaan_ayah' => $val('pekerjaan_ayah'),
      'nama_ibu'       => $val('nama_ibu'),
      'nik_ibu'        => $val('nik_ibu'),
      'tahun_ibu'      => $val('tahun_ibu'),
      'pekerjaan_ibu'  => $val('pekerjaan_ibu'),
      'no_hp'          => $val('no_hp_ayah'),
      'nama_wali'      => $namaWali,
      'nik_wali'       => $nikWali,
      'tahun_wali'     => $tahunWali,
      'pekerjaan_wali' => $pekerjaanWali,
      'no_hp_wali'     => $noHpWali,
      'status'         => 'aktif',
    ]);

    RegistrasiSiswa::create([
      'siswa_id'          => $siswa->id,
      'sekolah_id'        => $this->sekolahId,
      'nis'               => $val('nis'),
      'jenis_pendaftaran' => $jenisPendaftaran,
      'tingkat'           => (int)($row['tingkat'] ?? 0),
      'tanggal_diterima'  => $this->parseDate($row['tanggal_diterima'] ?? ''),
      'status'            => 'aktif',
    ]);
  }

  // ── Helper ───────────────────────────────────────────────────────────────
  private function err(int|string $baris, string $kolom, string $nilai, string $pesan): array
  {
    return compact('baris', 'kolom', 'nilai', 'pesan');
  }

  private function isValidDate($value): bool
  {
    if (empty($value)) return false;
    if (is_numeric($value)) return true; // Excel serial date — valid
    $d = \DateTime::createFromFormat('Y-m-d', $value);
    return $d && $d->format('Y-m-d') === $value;
  }

  private function parseDate($value): ?string
  {
    if (empty($value)) return null;
    if (is_numeric($value)) {
      return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)
        ->format('Y-m-d');
    }
    return $value;
  }

  public function getErrors(): array
  {
    return $this->errors;
  }
  public function getBerhasil(): int
  {
    return $this->berhasil;
  }
  public function hasErrors(): bool
  {
    return !empty($this->errors);
  }
}
