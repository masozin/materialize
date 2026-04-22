<?php

namespace App\Http\Controllers;

use App\Models\Ptk;
use App\Models\Rombel;
use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class RombelController extends Controller
{
  public function index()
  {
    $ptks     = Ptk::all();
    $sekolahs = [];
    $sekolah  = null;

    if (Auth::user()->hasRole('Admin')) {
      $sekolahs = Sekolah::with('detailTerbaru')->get();
    } else {
      $sekolah = Sekolah::first();
    }

    return view('content.rombel.index', compact('ptks', 'sekolahs', 'sekolah'));
  }

  // Mengambil data untuk DataTable
  public function tabel()
  {
    $semesterId = session('semester_id');
    $rombel = Rombel::with(['ptk', 'semester', 'sekolah.detailTerbaru'])
      ->where('semester_id', $semesterId) // ← tambahkan ini
      ->get();

    return response()->json([
      'data' => $rombel->map(function ($r) {
        $namaSekolah = $r->sekolah->detailTerbaru->nama_sekolah
          ?? 'Sekolah ' . ($r->sekolah->npsn ?? '-');

        // Cek apakah rombel sudah punya anggota aktif
        // Dipakai frontend untuk disable/enable tombol edit tingkat
        $jumlahAnggota = $r->anggotaRombel()->whereNull('end_date')->count();

        return [
          'id'           => $r->id,
          'nama_rombel'  => $r->nama_rombel,
          'tingkat'      => $r->tingkat,
          'npsn'         => $r->sekolah->npsn ?? '-',
          'jenjang'      => $r->sekolah->jenjang ?? '-',
          'wali_kelas'   => $r->ptk->nama_ptk ?? '-',
          'semester'     => $r->semester->nama_semester ?? '-',
          'sekolah'      => $namaSekolah,
          'ptk_id'       => $r->ptk_id,
          'sekolah_id'   => $r->sekolah_id,

          // Apakah tingkat boleh diedit (tidak boleh jika sudah ada anggota)
          'is_locked'    => $jumlahAnggota > 0,

          'can_edit'     => Auth::user()->can('update', $r),
          'can_delete'   => Auth::user()->hasRole(['Admin', 'Operator Sekolah']),
        ];
      })
    ]);
  }

  // Menyimpan Rombel Baru
  public function store(Request $request)
  {
    $user      = Auth::user();
    $isAdmin   = $user->hasRole('Admin');
    $sekolahId = $isAdmin ? $request->sekolah_id : $user->ptk->sekolah_id;
    $semesterId = session('semester_id');

    $validated = $request->validate([
      'nama_rombel' => 'required|string|max:50',
      'tingkat'     => 'required|integer',
      'ptk_id'      => 'required|exists:tabel_ptk,id',
      'sekolah_id'  => $isAdmin ? 'required|exists:tabel_sekolah,id' : 'nullable',
    ]);

    // Cek duplikasi: nama rombel yang sama di sekolah & semester yang sama
    $sudahAda = Rombel::where('nama_rombel', $validated['nama_rombel'])
      ->where('sekolah_id', $sekolahId)
      ->where('semester_id', $semesterId)
      ->exists();

    if ($sudahAda) {
      return response()->json([
        'message' => 'Rombel dengan nama ini sudah ada di semester yang sama.',
        'errors'  => ['nama_rombel' => ['Nama rombel sudah digunakan di semester ini.']]
      ], 422);
    }

    $validated['sekolah_id']  = $sekolahId;
    $validated['semester_id'] = $semesterId;

    Rombel::create($validated);

    return response()->json(['message' => 'Rombel berhasil dibuat']);
  }

  public function update(Request $request, $id)
  {
    $rombel = Rombel::findOrFail($id);

    Gate::authorize('update', $rombel);

    // Cek apakah rombel sudah punya anggota aktif
    $sudahAdaAnggota = $rombel->anggotaRombel()->whereNull('end_date')->exists();

    // Validasi — tingkat hanya wajib & boleh diubah jika belum ada anggota
    $rules = [
      'nama_rombel' => 'required|string|max:50',
      'ptk_id'      => 'required|exists:tabel_ptk,id',
    ];

    if (!$sudahAdaAnggota) {
      $rules['tingkat'] = 'required|integer';
    }

    $validated = $request->validate($rules);

    // Proteksi: jika sudah ada anggota, paksa tingkat tetap sama
    // Ini mencegah manipulasi via request langsung
    if ($sudahAdaAnggota) {
      $validated['tingkat'] = $rombel->tingkat;
    }

    // Proteksi: semester_id dan sekolah_id tidak boleh diubah via update
    unset($validated['semester_id'], $validated['sekolah_id']);

    $rombel->update($validated);

    return response()->json([
      'message'   => 'Berhasil update data kelas',
      'is_locked' => $sudahAdaAnggota,
    ]);
  }

  // Menghapus Rombel
  public function destroy($id)
  {
    try {
      $rombel = Rombel::findOrFail($id);

      // Hanya Admin atau Operator yang boleh hapus
      if (!Auth::user()->hasRole(['Admin', 'Operator Sekolah'])) {
        return response()->json(['message' => 'Hanya Admin/Operator yang boleh menghapus'], 403);
      }

      // Cek apakah masih ada anggota aktif (end_date null)
      $jumlahSiswa = $rombel->anggotaRombel()->whereNull('end_date')->count();

      if ($jumlahSiswa) {
        return response()->json([
          'jumlah_siswa' => $jumlahSiswa,
          'nama_rombel' => $rombel->nama_rombel
        ], 422);
      }

      $rombel->delete();

      return response()->json(['message' => 'Rombel berhasil dihapus'], 200);
    } catch (\Exception $e) {
      return response()->json([
        'message' => 'Terjadi kesalahan saat menghapus data.',
        'error' => $e->getMessage()
      ], 500);
    }
  }
}
