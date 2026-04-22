<?php

namespace App\Http\Controllers;

use App\Models\AsetSekolah;
use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AsetSekolahController extends Controller
{
  // Daftar tipe aset yang dikelola
  private array $tipeAset = [
    AsetSekolah::TIPE_TTD_KS        => [
      'label'      => 'Tanda Tangan Kepala Sekolah',
      'keterangan' => 'Format PNG/JPG, background transparan lebih baik',
      'icon'       => 'icon-base ri ri-quill-pen-line',
    ],
    AsetSekolah::TIPE_STEMPEL       => [
      'label'      => 'Stempel Sekolah',
      'keterangan' => 'Format PNG, background transparan',
      'icon'       => 'icon-base ri ri-shield-check-line',
    ],
    AsetSekolah::TIPE_LOGO_SEKOLAH  => [
      'label'      => 'Logo Sekolah',
      'keterangan' => 'Format PNG/JPG',
      'icon'       => 'icon-base ri ri-building-line',
    ],
    AsetSekolah::TIPE_LOGO_KABUPATEN => [
      'label'      => 'Logo Kabupaten/Kota',
      'keterangan' => 'Format PNG/JPG, dipakai di header dokumen',
      'icon'       => 'icon-base ri ri-government-line',
    ],
  ];

  // ── Halaman utama aset sekolah ────────────────────────────────────────
  public function index()
  {
    $user      = Auth::user();
    $sekolahId = $user->ptk->sekolah_id;
    $sekolah   = Sekolah::with(['asets', 'detailTerbaru'])->findOrFail($sekolahId);

    // Map aset yang sudah ada ke array tipe
    $asets = [];
    foreach ($this->tipeAset as $tipe => $info) {
      $asetAda = $sekolah->asets->where('tipe', $tipe)->first();
      $asets[$tipe] = array_merge($info, [
        'tipe'      => $tipe,
        'aset'      => $asetAda,
        'url'       => $asetAda ? Storage::url($asetAda->path_file) : null,
      ]);
    }

    return view('content.aset-sekolah.index', compact('sekolah', 'asets'));
  }

  // ── Upload / update aset ──────────────────────────────────────────────
  public function upload(Request $request)
  {
    $request->validate([
      'tipe'  => 'required|in:' . implode(',', array_keys($this->tipeAset)),
      'file'  => 'required|file|mimes:png,jpg,jpeg|max:2048', // max 2MB
    ]);

    $user      = Auth::user();
    $sekolahId = $user->ptk->sekolah_id;
    $tipe      = $request->tipe;

    // Hapus file lama jika ada
    $asetLama = AsetSekolah::where('sekolah_id', $sekolahId)
      ->where('tipe', $tipe)
      ->first();

    if ($asetLama) {
      Storage::disk('public')->delete($asetLama->path_file);
    }

    // Simpan file baru
    $path = $request->file('file')->store(
      "aset-sekolah/{$sekolahId}/{$tipe}",
      'public'
    );

    // Upsert record
    AsetSekolah::updateOrCreate(
      ['sekolah_id' => $sekolahId, 'tipe' => $tipe],
      ['path_file'  => $path, 'keterangan' => $this->tipeAset[$tipe]['label']]
    );

    return response()->json([
      'message' => $this->tipeAset[$tipe]['label'] . ' berhasil diupload.',
      'url'     => Storage::url($path),
    ]);
  }

  // ── Hapus aset ────────────────────────────────────────────────────────
  public function hapus(Request $request)
  {
    $request->validate([
      'tipe' => 'required|in:' . implode(',', array_keys($this->tipeAset)),
    ]);

    $user      = Auth::user();
    $sekolahId = $user->ptk->sekolah_id;

    $aset = AsetSekolah::where('sekolah_id', $sekolahId)
      ->where('tipe', $request->tipe)
      ->firstOrFail();

    Storage::disk('public')->delete($aset->path_file);
    $aset->delete();

    return response()->json(['message' => 'Aset berhasil dihapus.']);
  }
}
