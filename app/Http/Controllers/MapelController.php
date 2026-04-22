<?php

namespace App\Http\Controllers;

use App\Models\KelompokMapel;
use App\Models\Mapel;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MapelController extends Controller
{
  // ── Index ─────────────────────────────────────────────────────────────────
  public function index(Request $request)
  {
    // Ambil semua tahun pelajaran yang ada di tabel mapel
    $tahunList = Mapel::select('tahun_pelajaran')
      ->distinct()
      ->orderByDesc('tahun_pelajaran')
      ->pluck('tahun_pelajaran');

    // Tambahkan tahun pelajaran dari semester jika belum ada
    $tahunDariSemester = Semester::select('tahun_pelajaran')
      ->distinct()
      ->pluck('tahun_pelajaran');

    $tahunList = $tahunList->merge($tahunDariSemester)->unique()->sort()->values();

    // Default: tahun pelajaran semester aktif
    $semesterAktif = Semester::where('is_active', 1)->first();
    $tahunDipilih  = $request->get('tahun_pelajaran', $semesterAktif?->tahun_pelajaran);
    $jenjangDipilih = $request->get('jenjang', 'SD');

    $jenjangList = ['SD', 'SMP', 'SMA', 'SMK'];

    // Ambil kelompok mapel untuk jenjang ini
    $kelompokList = KelompokMapel::where('jenjang', $jenjangDipilih)
      ->orderBy('urutan')
      ->get();

    // Ambil mapel pokok (sekolah_id NULL) untuk filter ini
    $mapels = Mapel::with('kelompokMapel')
      ->where('jenjang', $jenjangDipilih)
      ->where('tahun_pelajaran', $tahunDipilih)
      ->whereNull('sekolah_id')      // hanya mapel pokok
      ->where('jenis', 'pokok')
      ->orderBy('urutan')
      ->get();

    // Kelompokkan per kelompok mapel
    $mapelPerKelompok = $mapels->groupBy(fn($m) => $m->kelompokMapel->nama ?? 'Tidak Ada Kelompok');

    return view('content.master.mapel.index', compact(
      'tahunList',
      'tahunDipilih',
      'jenjangList',
      'jenjangDipilih',
      'kelompokList',
      'mapelPerKelompok',
      'mapels',
    ));
  }

  // ── Store ─────────────────────────────────────────────────────────────────
  public function store(Request $request)
  {
    $request->validate([
      'kelompok_mapel_id' => 'required|exists:tabel_kelompok_mapel,id',
      'nama_mapel'        => 'required|string|max:255',
      'nama_mapel_sub'    => 'nullable|string|max:255',
      'jenjang'           => 'required|in:SD,SMP,SMA,SMK',
      'tahun_pelajaran'   => 'required|string',
    ]);

    // Urutan: taruh di bawah mapel terakhir dalam kelompok ini
    $urutanMax = Mapel::where('kelompok_mapel_id', $request->kelompok_mapel_id)
      ->where('jenjang', $request->jenjang)
      ->where('tahun_pelajaran', $request->tahun_pelajaran)
      ->max('urutan') ?? 0;

    Mapel::create([
      'kelompok_mapel_id' => $request->kelompok_mapel_id,
      'nama_mapel'        => $request->nama_mapel,
      'nama_mapel_sub'    => $request->nama_mapel_sub,
      'jenjang'           => $request->jenjang,
      'tahun_pelajaran'   => $request->tahun_pelajaran,
      'jenis'             => 'pokok',
      'sekolah_id'        => null,
      'urutan'            => $urutanMax + 1,
    ]);

    return response()->json(['message' => 'Mata pelajaran berhasil ditambahkan.']);
  }

  // ── Update ────────────────────────────────────────────────────────────────
  public function update(Request $request, Mapel $mapel)
  {
    // Hanya mapel pokok yang bisa diedit dari sini
    if ($mapel->jenis !== 'pokok' || $mapel->sekolah_id !== null) {
      return response()->json(['message' => 'Hanya mapel pokok yang dapat diedit di sini.'], 403);
    }

    $request->validate([
      'kelompok_mapel_id' => 'required|exists:tabel_kelompok_mapel,id',
      'nama_mapel'        => 'required|string|max:255',
      'nama_mapel_sub'    => 'nullable|string|max:255',
    ]);

    $mapel->update([
      'kelompok_mapel_id' => $request->kelompok_mapel_id,
      'nama_mapel'        => $request->nama_mapel,
      'nama_mapel_sub'    => $request->nama_mapel_sub,
    ]);

    return response()->json(['message' => 'Mata pelajaran berhasil diperbarui.']);
  }

  // ── Destroy ───────────────────────────────────────────────────────────────
  public function destroy(Mapel $mapel)
  {
    if ($mapel->jenis !== 'pokok' || $mapel->sekolah_id !== null) {
      return response()->json(['message' => 'Hanya mapel pokok yang dapat dihapus di sini.'], 403);
    }

    // Cek apakah sudah dipakai di nilai SKHU
    if ($mapel->skhuNilai()->exists()) {
      return response()->json([
        'message' => 'Mata pelajaran tidak dapat dihapus karena sudah memiliki data nilai SKHU.',
      ], 422);
    }

    $mapel->delete();

    // Rapikan urutan setelah hapus
    $this->rapikanUrutan($mapel->kelompok_mapel_id, $mapel->jenjang, $mapel->tahun_pelajaran);

    return response()->json(['message' => 'Mata pelajaran berhasil dihapus.']);
  }

  // ── Urutan: naik ──────────────────────────────────────────────────────────
  public function urutanNaik(Mapel $mapel)
  {
    $mapelSebelum = Mapel::where('jenjang', $mapel->jenjang)
      ->where('tahun_pelajaran', $mapel->tahun_pelajaran)
      ->whereNull('sekolah_id')
      ->where('urutan', '<', $mapel->urutan)
      ->orderByDesc('urutan')
      ->first();

    if ($mapelSebelum) {
      DB::transaction(function () use ($mapel, $mapelSebelum) {
        $tmp = $mapel->urutan;
        $mapel->update(['urutan' => $mapelSebelum->urutan]);
        $mapelSebelum->update(['urutan' => $tmp]);
      });
    }

    return response()->json(['message' => 'Urutan diperbarui.']);
  }

  // ── Urutan: turun ─────────────────────────────────────────────────────────
  public function urutanTurun(Mapel $mapel)
  {
    $mapelSesudah = Mapel::where('jenjang', $mapel->jenjang)
      ->where('tahun_pelajaran', $mapel->tahun_pelajaran)
      ->whereNull('sekolah_id')
      ->where('urutan', '>', $mapel->urutan)
      ->orderBy('urutan')
      ->first();

    if ($mapelSesudah) {
      DB::transaction(function () use ($mapel, $mapelSesudah) {
        $tmp = $mapel->urutan;
        $mapel->update(['urutan' => $mapelSesudah->urutan]);
        $mapelSesudah->update(['urutan' => $tmp]);
      });
    }

    return response()->json(['message' => 'Urutan diperbarui.']);
  }

  // ── Salin Tahun Pelajaran ─────────────────────────────────────────────────
  public function salinTahunPelajaran(Request $request)
  {
    $request->validate([
      'jenjang'             => 'required|in:SD,SMP,SMA,SMK',
      'dari_tahun'          => 'required|string',
      'ke_tahun'            => 'required|string|different:dari_tahun',
    ]);

    $jenjang   = $request->jenjang;
    $dariTahun = $request->dari_tahun;
    $keTahun   = $request->ke_tahun;

    // Cek apakah sudah ada mapel di tahun tujuan
    $sudahAda = Mapel::where('jenjang', $jenjang)
      ->where('tahun_pelajaran', $keTahun)
      ->whereNull('sekolah_id')
      ->where('jenis', 'pokok')
      ->exists();

    if ($sudahAda) {
      return response()->json([
        'message' => "Tahun pelajaran {$keTahun} untuk jenjang {$jenjang} sudah memiliki data mapel. Hapus dulu sebelum menyalin.",
      ], 422);
    }

    $mapelSumber = Mapel::where('jenjang', $jenjang)
      ->where('tahun_pelajaran', $dariTahun)
      ->whereNull('sekolah_id')
      ->where('jenis', 'pokok')
      ->orderBy('urutan')
      ->get();

    if ($mapelSumber->isEmpty()) {
      return response()->json([
        'message' => "Tidak ada mapel pokok untuk jenjang {$jenjang} tahun pelajaran {$dariTahun}.",
      ], 422);
    }

    DB::beginTransaction();
    try {
      foreach ($mapelSumber as $mapel) {
        Mapel::create([
          'kelompok_mapel_id' => $mapel->kelompok_mapel_id,
          'nama_mapel'        => $mapel->nama_mapel,
          'nama_mapel_sub'    => $mapel->nama_mapel_sub,
          'jenjang'           => $jenjang,
          'tahun_pelajaran'   => $keTahun,
          'jenis'             => 'pokok',
          'sekolah_id'        => null,
          'urutan'            => $mapel->urutan,
        ]);
      }
      DB::commit();
    } catch (\Exception $e) {
      DB::rollBack();
      return response()->json(['message' => 'Gagal menyalin: ' . $e->getMessage()], 500);
    }

    $jumlah = $mapelSumber->count();

    return response()->json([
      'message' => "{$jumlah} mata pelajaran berhasil disalin ke tahun pelajaran {$keTahun}.",
    ]);
  }

  // ── Helper: rapikan urutan setelah hapus ──────────────────────────────────
  private function rapikanUrutan(int $kelompokId, string $jenjang, string $tahun): void
  {
    $mapels = Mapel::where('kelompok_mapel_id', $kelompokId)
      ->where('jenjang', $jenjang)
      ->where('tahun_pelajaran', $tahun)
      ->orderBy('urutan')
      ->get();

    foreach ($mapels as $i => $m) {
      $m->update(['urutan' => $i + 1]);
    }
  }
}
