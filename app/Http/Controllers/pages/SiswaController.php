<?php

namespace App\Http\Controllers\pages;

use App\Models\Ptk;
use App\Models\Siswa;
use App\Models\Rombel;
use App\Models\Sekolah;
use App\Models\Semester;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\AnggotaRombel;
use App\Models\RegistrasiSiswa;
use Illuminate\Validation\Rule;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Imports\SiswaImport;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
  public function index()
  {
    $sekolahs = Sekolah::with('detailTerbaru')->get();
    return view('content.siswa.index', compact('sekolahs'));
  }

  public function tabel(Request $request): JsonResponse
  {
    $user = Auth::user();
    try {
      $semesterId     = session('semester_id');

      $query = Siswa::query()->whereHas('registrasiSiswa');

      // ── Filter Guru Kelas ─────────────────────────────────────────────
      if ($request->filled('rombel_id')) {
        $rombelId = $request->integer('rombel_id');

        if (Auth::user()->hasRole('Guru Kelas')) {
          $rombelMilikGuru = \App\Models\Rombel::where('id', $rombelId)
            ->where('ptk_id', Auth::user()->ptk->id)
            ->exists();

          if (!$rombelMilikGuru) {
            return response()->json(['error' => 'Akses ditolak.'], 403);
          }
        }

        $query->whereHas('anggotaRombel', function ($q) use ($rombelId) {
          $q->where('rombel_id', $rombelId)->whereNull('end_date');
        });
      } else {
        // ── Filter semester untuk Operator/Admin ──────────────────────
        // Hanya tampilkan siswa yang terdaftar di semester yang dipilih
        // Siswa tanpa rombel di semester ini tetap tampil (whereDoesntHave dikecualikan)
        $query->where(function ($q) use ($semesterId) {

          // Siswa yang punya anggota rombel di semester ini
          $q->whereHas('anggotaRombel', function ($qa) use ($semesterId) {
            $qa->where('semester_id', $semesterId);
          })
            // ATAU siswa yang registrasinya aktif di tahun pelajaran ini
            // tapi belum masuk rombel (Tanpa Rombel)
            ->orWhereHas('registrasiSiswa', function ($qr) {
              $qr->where('status', 'aktif');
              // SekolahScope sudah memfilter sekolah otomatis
            });
        });
      }

      // ── Filter Sekolah (hanya Admin yang bisa filter per sekolah) ─────
      if ($user->hasRole('Admin') && $request->filled('sekolah_id')) {
        $query->whereHas('registrasiSiswa', function ($q) use ($request) {
          $q->where('sekolah_id', $request->integer('sekolah_id'));
        });
      }

      $totalData = $query->count();

      // Eager loading
      $query->with([
        'registrasiSiswa' => function ($q) {
          $q->latest()->with('sekolah.detailTerbaru');
        },
        'anggotaRombel' => function ($q) use ($semesterId) {
          // Filter anggota rombel hanya di semester yang dipilih
          $q->where('semester_id', $semesterId)
            ->whereNull('end_date')
            ->latest('id')
            ->with('rombel');
        }
      ]);

      // Search
      if ($request->filled('search.value')) {
        $search = $request->input('search.value');
        $query->where(function ($q) use ($search) {
          $q->where('nama_siswa', 'LIKE', "%{$search}%")
            ->orWhere('nisn', 'LIKE', "%{$search}%")
            ->orWhere('nik', 'LIKE', "%{$search}%");
        });
      }

      $totalFiltered = $query->count();

      // Pagination & Ordering
      $columns    = [1 => 'nama_siswa', 2 => 'nisn', 3 => 'jenis_kelamin', 4 => 'status'];
      $limit      = $request->input('length', 10);
      $start      = $request->input('start', 0);
      $orderIndex = $request->input('order.0.column');
      $order      = $columns[$orderIndex] ?? 'nama_siswa';
      $dir        = $request->input('order.0.dir', 'asc');

      $siswaRecords = $query->offset($start)->limit($limit)->orderBy($order, $dir)->get();

      $data  = [];
      $index = $start;

      foreach ($siswaRecords as $item) {
        $registrasi    = $item->registrasiSiswa->first();
        $anggotaRombel = $item->anggotaRombel->first();

        // Gunakan detailTerbaru yang sudah ada di model Sekolah
        $namaSekolah = $registrasi?->sekolah?->detailTerbaru?->nama_sekolah
          ?? '<span class="badge bg-label-secondary">Detail Belum Terisi</span>';

        $data[] = [
          'fake_id'      => ++$index,
          'id'           => $item->id,
          'nama_siswa'   => $item->nama_siswa,
          'nisn'         => $item->nisn,
          'nama_sekolah' => $namaSekolah,
          'nama_rombel'  => $anggotaRombel?->rombel?->nama_rombel
            ?? '<span class="badge bg-label-warning">Tanpa Rombel</span>',
          'jenis_kelamin' => $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
          'status'        => $item->status,
        ];
      }

      return response()->json([
        'draw'            => intval($request->input('draw')),
        'recordsTotal'    => intval($totalData),
        'recordsFiltered' => intval($totalFiltered),
        'data'            => $data,
      ]);
    } catch (\Exception $e) {
      return response()->json(['error' => $e->getMessage()], 500);
    }
  }

  /**
   * Simpan data Siswa.
   */
  public function store(Request $request)
  {

    $sekolahId = Auth::user()->hasRole('admin')
      ? $request->sekolah_id
      : Auth::user()->ptk->sekolah_id;

    $request->validate([
      // Validasi Tabel Siswa
      'nama_siswa'     => 'required|string|max:255',
      'nisn'           => 'required|digits:10|unique:tabel_siswa,nisn',
      'jenis_kelamin'  => 'required|in:L,P',
      'tempat_lahir'   => 'required|string|max:255',
      'tgl_lahir'      => 'required|date',
      'nik'            => 'nullable|digits:16|unique:tabel_siswa,nik',
      'agama'          => 'required|string',
      'alamat'         => 'nullable|string',

      // Validasi Tabel Registrasi
      'sekolah_id'        => Auth::user()->hasRole('admin') ? 'required|exists:tabel_sekolah,id' : 'nullable',
      'nis' => [
        'required',
        'string',
        Rule::unique('tabel_registrasi_siswa', 'nis')->where('sekolah_id', $sekolahId)
      ],
      'jenis_pendaftaran' => 'required|in:Baru,Pindahan',
      'tingkat'           => 'required|integer',
      'tanggal_diterima'  => 'required|date',
      'status_registrasi' => 'nullable|in:aktif,mutasi,lulus,meninggal',
    ]);

    $wali_status = $request->wali_status;
    $nama_wali = $request->nama_wali;
    $pekerjaan_wali = $request->pekerjaan_wali;

    if ($wali_status === 'ayah') {
      $nama_wali = $request->nama_ayah;
      $nik_wali = $request->nama_ayah;
      $tahun_wali = $request->tahun_ayah;
      $pekerjaan_wali = $request->pekerjaan_ayah;
      $no_hp_wali = $request->no_hp;
    } elseif ($wali_status === 'ibu') {
      $nama_wali = $request->nama_ibu;
      $nik_wali = $request->nama_ibu;
      $tahun_wali = $request->tahun_ibu;
      $pekerjaan_wali = $request->pekerjaan_ibu;
      $no_hp_wali = $request->no_hp;
    }

    // Simpan ke database menggunakan variabel $nama_wali & $pekerjaan_wali

    // 2. Memulai Database Transaction
    DB::beginTransaction();

    try {
      // A. Simpan ke Tabel Siswa
      $siswa = Siswa::create([
        'nama_siswa'     => $request->nama_siswa,
        'nisn'           => $request->nisn,
        'jenis_kelamin'  => $request->jenis_kelamin,
        'tempat_lahir'   => $request->tempat_lahir,
        'tgl_lahir'      => $request->tgl_lahir,
        'nik'            => $request->nik,
        'agama'          => $request->agama,
        'alamat'         => $request->alamat,
        'nama_ayah'      => $request->nama_ayah,
        'tahun_ayah'     => $request->tahun_ayah,
        'nik_ayah'       => $request->nik_ayah,
        'pekerjaan_ayah' => $request->pekerjaan_ayah,
        'nama_ibu'       => $request->nama_ibu,
        'tahun_ibu'      => $request->tahun_ibu,
        'nik_ibu'        => $request->nik_ibu,
        'pekerjaan_ibu'  => $request->pekerjaan_ibu,
        'no_hp'          => $request->no_hp,
        'nama_wali'       => $nama_wali,
        'tahun_wali'      => $tahun_wali,
        'nik_wali'        => $nik_wali,
        'pekerjaan_wali'  => $pekerjaan_wali,
        'no_hp_wali'      => $no_hp_wali,
        'status'         => 'aktif',
      ]);

      // B. Simpan ke Tabel Registrasi Siswa
      // Kita menggunakan ID dari siswa yang baru saja dibuat ($siswa->id)
      RegistrasiSiswa::create([
        'siswa_id'          => $siswa->id, // Foreign Key dari tabel siswa
        'sekolah_id'        => $sekolahId,
        'nis'               => $request->nis,
        'jenis_pendaftaran' => $request->jenis_pendaftaran,
        'tingkat'           => $request->tingkat,
        'tanggal_diterima'  => $request->tanggal_diterima,
        'status'            => 'aktif',
      ]);

      // Jika semua berhasil, Commit transaksi
      DB::commit();

      return response()->json([
        'status'  => 'success',
        'message' => 'Data Siswa dan Registrasi berhasil disimpan.'
      ], 200);
    } catch (\Exception $e) {
      // Jika ada error, batalkan semua perubahan database
      DB::rollback();
      return response()->json([
        'status'  => 'error',
        'message' => 'Gagal menambahkan data.' . $e->getMessage(),
      ], 500);
    }
  }

  /**
   * Ambil data tunggal untuk modal Edit.
   */
  public function edit($id)
  {
    try {
      $siswa = Siswa::with('registrasiSiswa')->findOrFail($id);

      // Cek apakah siswa sudah terdaftar di rombel
      $isLocked = AnggotaRombel::where('siswa_id', $id)->exists();

      return response()->json([
        'status'    => 'success',
        'data'      => $siswa,
        'is_locked' => $isLocked // Kirim status kunci ke front-end
      ], 200);
    } catch (\Exception $e) {
      return response()->json([
        'status'  => 'error',
        'message' => 'Data tidak ditemukan.'
      ], 404);
    }
  }

  public function update(Request $request, $id)
  {
    // 1. Ambil data siswa & registrasi
    $siswa = Siswa::findOrFail($id);
    $registrasi = RegistrasiSiswa::where('siswa_id', $id)->firstOrFail();

    // 2. CEK KONDISI: Apakah siswa sudah terdaftar di tabel_anggota_rombel?
    $isLocked = AnggotaRombel::where('siswa_id', $id)->exists();

    // 3. Validasi
    $rules = [
      'nama_siswa'    => 'required|string|max:255',
      'nisn'          => 'required|digits:10|unique:tabel_siswa,nisn,' . $id,
      'jenis_kelamin' => 'required|in:L,P',
      'tempat_lahir'  => 'required|string|max:255',
      'tgl_lahir'     => 'required|date',
      'nik'           => 'nullable|digits:16|unique:tabel_siswa,nik,' . $id,
      'agama'         => 'required|string',
      'alamat'        => 'nullable|string',

      // Data Ortu
      'nama_ayah'     => 'required|string',
      'nama_ibu'      => 'required|string',

      // Data Registrasi
      'nis'               => 'required|string',
      'jenis_pendaftaran' => 'required|in:Baru,Pindahan',
      'tanggal_diterima'  => 'required|date',
    ];

    // Jika siswa BELUM masuk anggota rombel, tingkat wajib divalidasi
    if (!$isLocked) {
      $rules['tingkat'] = 'required|integer';
    }

    $request->validate($rules);

    $wali_status = $request->wali_status;
    $nama_wali = $request->nama_wali;
    $pekerjaan_wali = $request->pekerjaan_wali;

    if ($wali_status === 'ayah') {
      $nama_wali = $request->nama_ayah;
      $nik_wali = $request->nama_ayah;
      $tahun_wali = $request->tahun_ayah;
      $pekerjaan_wali = $request->pekerjaan_ayah;
      $no_hp_wali = $request->no_hp;
    } elseif ($wali_status === 'ibu') {
      $nama_wali = $request->nama_ibu;
      $nik_wali = $request->nama_ibu;
      $tahun_wali = $request->tahun_ibu;
      $pekerjaan_wali = $request->pekerjaan_ibu;
      $no_hp_wali = $request->no_hp;
    }


    DB::beginTransaction();
    try {
      // 4. Update Tabel Siswa
      $siswa->update([
        'nama_siswa'     => $request->nama_siswa,
        'nisn'           => $request->nisn,
        'jenis_kelamin'  => $request->jenis_kelamin,
        'tempat_lahir'   => $request->tempat_lahir,
        'tgl_lahir'      => $request->tgl_lahir,
        'nik'            => $request->nik,
        'agama'          => $request->agama,
        'alamat'         => $request->alamat,
        'nama_ayah'      => $request->nama_ayah,
        'tahun_ayah'     => $request->tahun_ayah,
        'nik_ayah'       => $request->nik_ayah,
        'pekerjaan_ayah' => $request->pekerjaan_ayah,
        'nama_ibu'       => $request->nama_ibu,
        'tahun_ibu'      => $request->tahun_ibu,
        'nik_ibu'        => $request->nik_ibu,
        'pekerjaan_ibu'  => $request->pekerjaan_ibu,
        'no_hp'          => $request->no_hp,
        'nama_wali'       => $nama_wali,
        'tahun_wali'      => $tahun_wali,
        'nik_wali'        => $nik_wali,
        'pekerjaan_wali'  => $pekerjaan_wali,
        'no_hp_wali'      => $no_hp_wali,
      ]);

      // 5. Update Tabel Registrasi
      $dataRegistrasi = [
        'nis'               => $request->nis,
        'jenis_pendaftaran' => $request->jenis_pendaftaran,
        'tanggal_diterima'  => $request->tanggal_diterima,
      ];

      // HANYA update tingkat jika BELUM ada di anggota rombel
      if (!$isLocked) {
        $dataRegistrasi['tingkat'] = $request->tingkat;
      }

      $registrasi->update($dataRegistrasi);

      DB::commit();

      return response()->json([
        'status'  => 'success',
        'message' => 'Data Siswa berhasil diperbarui.'
      ], 200);
    } catch (\Exception $e) {
      DB::rollback();
      return response()->json([
        'status'  => 'error',
        'message' => 'Gagal memperbarui data: ' . $e->getMessage(),
      ], 500);
    }
  }

  public function registrasi(Request $request, $id)
  {
    $request->validate([
      'status'         => 'required|in:aktif,mutasi,lulus,keluar,meninggal',
      'tanggal_keluar' => 'required_if:status,mutasi,lulus,keluar,meninggal|nullable|date',
    ]);

    try {
      $registrasi = RegistrasiSiswa::where('siswa_id', $id)->firstOrFail();

      $registrasi->update([
        'status'         => $request->status,
        // Jika kembali ke 'aktif', tanggal_keluar dikosongkan lagi
        'tanggal_keluar' => ($request->status == 'aktif') ? null : $request->tanggal_keluar,
      ]);

      return response()->json([
        'status'  => 'success',
        'message' => 'Status siswa berhasil diperbarui menjadi ' . ucfirst($request->status)
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'status'  => 'error',
        'message' => 'Gagal mengubah status: ' . $e->getMessage()
      ], 500);
    }
  }

  // =========================================================================
  // DOWNLOAD TEMPLATE EXCEL
  // =========================================================================
  public function downloadTemplate()
  {
    $path = public_path('templates/template-import-siswa.xlsx');

    if (!file_exists($path)) {
      return response()->json(['message' => 'Template tidak ditemukan.'], 404);
    }

    return response()->download($path, 'template-import-siswa.xlsx');
  }

  // =========================================================================
  // IMPORT SISWA DARI EXCEL
  // =========================================================================
  public function import(Request $request)
  {
    $user    = Auth::user();
    $isAdmin = $user->hasRole('Admin');

    // Validasi request
    $request->validate([
      'file_excel' => 'required|file|mimes:xlsx,xls|max:5120', // max 5MB
      'sekolah_id' => $isAdmin ? 'required|exists:tabel_sekolah,id' : 'nullable',
    ]);

    // Tentukan sekolah_id
    $sekolahId = $isAdmin
      ? $request->integer('sekolah_id')
      : $user->ptk->sekolah_id;

    if (!$sekolahId) {
      return response()->json([
        'message' => 'Sekolah tidak ditemukan.',
      ], 422);
    }

    try {
      $import = new SiswaImport($sekolahId);
      Excel::import($import, $request->file('file_excel'));

      // Jika ada error validasi — batalkan semua, kirim report
      if ($import->hasErrors()) {
        return response()->json([
          'status'  => 'error',
          'message' => 'Import dibatalkan. Terdapat ' . count($import->getErrors()) . ' kesalahan.',
          'errors'  => $import->getErrors(),
          'total_error' => count($import->getErrors()),
        ], 422);
      }

      return response()->json([
        'status'   => 'success',
        'message'  => 'Berhasil mengimport ' . $import->getBerhasil() . ' data siswa.',
        'berhasil' => $import->getBerhasil(),
      ]);
    } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
      return response()->json([
        'status'  => 'error',
        'message' => 'File Excel tidak valid.',
        'errors'  => [['baris' => '-', 'kolom' => 'File', 'nilai' => '-', 'pesan' => $e->getMessage()]],
      ], 422);
    } catch (\Exception $e) {
      return response()->json([
        'status'  => 'error',
        'message' => 'Gagal memproses file: ' . $e->getMessage(),
      ], 500);
    }
  }
}
