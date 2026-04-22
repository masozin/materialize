<?php

namespace App\Http\Controllers\pages;

use App\Models\Ptk;
use App\Models\Siswa;
use App\Models\Rombel;
use App\Models\Sekolah;
use Illuminate\Http\Request;
use App\Models\RegistrasiSiswa;
use Illuminate\Contracts\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
  public function index(): View
  {
    $user = Auth::user();

    // 1. LOGIKA SUPER ADMIN
    if ($user->hasRole('super_admin')) {
      $totalSiswa = RegistrasiSiswa::count();
      $totalPtk   = Ptk::count();

      // Perbaikan: tambahkan () pada get() dan perbaiki typo field
      $dataSekolah = Sekolah::withCount(['registrasiSiswa as jumlah_siswa'])->get();

      // Perbaikan: sesuaikan nama variabel 'totalSiswa' (tadi typo 'totaslSiswa')
      return view('content.pages.dashboard', compact('totalSiswa', 'totalPtk', 'dataSekolah', 'user'));
    }

    // 2. LOGIKA GURU / ADMIN SEKOLAH
    $ptk = Ptk::where('user_id', $user->id)->first();

    // Validasi jika data PTK tidak ditemukan agar tidak error "on null"
    if (!$ptk) {
      abort(403, 'Data PTK Anda tidak ditemukan. Hubungi Super Admin.');
    }

    // Perbaikan typo: sekolah_id (tadi 'sekoalah_id')
    $sekolahId = $ptk->sekolah_id;

    $totalSiswa = RegistrasiSiswa::where('sekolah_id', $sekolahId)->count();
    $totalPtk   = Ptk::where('sekolah_id', $sekolahId)->count(); // Tambahkan count()

    // Perbaikan: tambahkan () pada get()
    $daftarSiswa = RegistrasiSiswa::with('siswa')->where('sekolah_id', $sekolahId)->get();

    // Hitung gender berdasarkan siswa di sekolah tersebut saja
    $lakiLaki = Siswa::whereHas('registrasiSiswa', function ($q) use ($sekolahId) {
      $q->where('sekolah_id', $sekolahId);
    })->where('jenis_kelamin', 'L')->count();

    $perempuan = Siswa::whereHas('registrasiSiswa', function ($q) use ($sekolahId) {
      $q->where('sekolah_id', $sekolahId);
    })->where('jenis_kelamin', 'P')->count();

    $rombels = Rombel::where('sekolah_id', $sekolahId)->get();

    return view('content.pages.dashboard', [
      'totalSiswa' => $totalSiswa,
      'totalPtk'   => $totalPtk,
      'lakiLaki'   => $lakiLaki,
      'perempuan'  => $perempuan,
      'rombels'    => $rombels,
      'user'       => $user
    ]);
  }
}
