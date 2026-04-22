<?php

namespace App\Http\Controllers;

use App\Models\AnggotaRombel;
use App\Models\Mapel;
use App\Models\Rombel;
use App\Models\Sekolah;
use App\Models\Semester;
use App\Models\Skhu;
use App\Models\SkhuNilai;
use App\Models\TemplateSkhu;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SkhuController extends Controller
{
  // Tingkat akhir per jenjang
  private array $tingkatAkhir = [
    'SD'  => 6,
    'SMP' => 9,
    'SMA' => 12,
    'SMK' => 12,
  ];

  // ── Halaman utama SKHU ────────────────────────────────────────────────
  public function index()
  {
    $user      = Auth::user();
    $sekolah   = Sekolah::with(['detailTerbaru', 'asets'])
      ->findOrFail($user->ptk->sekolah_id);
    $semester  = Semester::find(session('semester_id'));

    if (!$semester) {
      return back()->with('error', 'Semester aktif tidak ditemukan.');
    }

    $jenjang      = strtoupper($sekolah->jenjang);
    $tingkatAkhir = $this->tingkatAkhir[$jenjang] ?? null;

    if (!$tingkatAkhir) {
      return back()->with('error', 'Jenjang sekolah tidak dikenali.');
    }

    // Ambil siswa kelas akhir dari rombel aktif semester ini
    $siswaAkhir = $this->getSiswaKelasAkhir($sekolah->id, $semester->id, $tingkatAkhir);

    // Template SKHU untuk jenjang + tahun pelajaran ini
    $template = TemplateSkhu::aktifUntuk($jenjang, $semester->tahun_pelajaran);

    // Mapel yang berlaku (pokok + tambahan sekolah ini)
    $mapels = Mapel::with('kelompokMapel')
      ->untukSekolah($jenjang, $semester->tahun_pelajaran, $sekolah->id)
      ->get()
      ->groupBy('kelompokMapel.nama');

    return view('content.skhu.index', compact(
      'sekolah',
      'semester',
      'siswaAkhir',
      'template',
      'mapels',
      'jenjang',
      'tingkatAkhir'
    ));
  }

  // ── Ambil data siswa kelas akhir ──────────────────────────────────────
  private function getSiswaKelasAkhir(int $sekolahId, int $semesterId, int $tingkatAkhir)
  {
    return AnggotaRombel::with([
      'siswa.registrasiTerbaru',
      'siswa.skhu' => function ($q) use ($semesterId) {
        $q->where('semester_id', $semesterId);
      },
      'rombel',
    ])
      ->whereNull('end_date')
      ->whereHas('rombel', function ($q) use ($sekolahId, $semesterId, $tingkatAkhir) {
        $q->where('sekolah_id', $sekolahId)
          ->where('semester_id', $semesterId)
          ->where('tingkat', $tingkatAkhir);
      })
      ->get()
      ->sortBy('siswa.nama_siswa');
  }

  // ── Form input/edit SKHU per siswa ────────────────────────────────────
  public function formSiswa(int $siswaId)
  {
    $user     = Auth::user();
    $sekolah  = Sekolah::with(['detailTerbaru', 'asets'])
      ->findOrFail($user->ptk->sekolah_id);
    $semester = Semester::findOrFail(session('semester_id'));
    $jenjang  = strtoupper($sekolah->jenjang);

    // Validasi siswa memang berada di kelas akhir sekolah ini
    $anggota = AnggotaRombel::with(['siswa.registrasiTerbaru', 'rombel'])
      ->whereNull('end_date')
      ->whereHas('rombel', function ($q) use ($sekolah, $semester, $jenjang) {
        $q->where('sekolah_id', $sekolah->id)
          ->where('semester_id', $semester->id)
          ->where('tingkat', $this->tingkatAkhir[$jenjang]);
      })
      ->where(function ($q) use ($siswaId) {
        $q->whereHas('siswa', fn($qs) => $qs->where('id', $siswaId));
      })
      ->firstOrFail();

    $siswa    = $anggota->siswa;
    $template = TemplateSkhu::aktifUntuk($jenjang, $semester->tahun_pelajaran);

    // Mapel dikelompokkan
    $mapels = Mapel::with('kelompokMapel')
      ->untukSekolah($jenjang, $semester->tahun_pelajaran, $sekolah->id)
      ->get()
      ->groupBy('kelompokMapel.nama');

    // SKHU yang sudah ada (jika edit)
    $skhu = Skhu::with('nilais.mapel')
      ->where('siswa_id', $siswaId)
      ->where('semester_id', $semester->id)
      ->first();

    // Map nilai yang sudah ada ke array [mapel_id => nilai]
    $nilaiExisting = $skhu
      ? $skhu->nilais->pluck('nilai', 'mapel_id')->toArray()
      : [];

    // dd([
    //   'jenjang'         => $jenjang,
    //   'tahun_pelajaran' => $semester->tahun_pelajaran,
    //   'sekolah_id'      => $sekolah->id,
    //   'mapels_count'    => $mapels->count(),
    //   'mapels_flat'     => Mapel::untukSekolah($jenjang, $semester->tahun_pelajaran, $sekolah->id)->get()->toArray(),
    // ]);

    return view('content.skhu.form-siswa', compact(
      'siswa',
      'skhu',
      'sekolah',
      'semester',
      'template',
      'mapels',
      'nilaiExisting',
      'anggota'
    ));
  }

  // ── Simpan / update SKHU ──────────────────────────────────────────────
  public function simpan(Request $request, int $siswaId)
  {
    $user     = Auth::user();
    $sekolah  = Sekolah::findOrFail($user->ptk->sekolah_id);
    $semester = Semester::findOrFail(session('semester_id'));
    $jenjang  = strtoupper($sekolah->jenjang);

    $request->validate([
      'template_skhu_id'      => 'required|exists:tabel_template_skhu,id',
      'nomor_surat'           => 'nullable|string|max:100',
      'nomor_ujian'           => 'nullable|string|max:100',
      'tanggal_mulai_ujian'   => 'nullable|date',
      'tanggal_selesai_ujian' => 'nullable|date|after_or_equal:tanggal_mulai_ujian',
      'tanggal_terbit'        => 'nullable|date',
      'nilai'                 => 'required|array',
      'nilai.*'               => 'required|numeric|min:0|max:100',
    ]);

    DB::beginTransaction();
    try {
      // Buat atau update SKHU header
      $skhu = Skhu::updateOrCreate(
        ['siswa_id' => $siswaId, 'semester_id' => $semester->id],
        [
          'sekolah_id'            => $sekolah->id,
          'template_skhu_id'      => $request->template_skhu_id,
          'nomor_surat'           => $request->nomor_surat,
          'nomor_ujian'           => $request->nomor_ujian,
          'tanggal_mulai_ujian'   => $request->tanggal_mulai_ujian,
          'tanggal_selesai_ujian' => $request->tanggal_selesai_ujian,
          'tanggal_terbit'        => $request->tanggal_terbit,
          'status'                => $request->has('finalisasi') ? 'final' : 'draft',
        ]
      );

      // Simpan nilai per mapel
      foreach ($request->nilai as $mapelId => $nilai) {
        SkhuNilai::updateOrCreate(
          ['skhu_id' => $skhu->id, 'mapel_id' => $mapelId],
          ['nilai' => $nilai ?? 0]
        );
      }

      DB::commit();

      return response()->json([
        'message' => 'SKHU berhasil disimpan.',
        'skhu_id' => $skhu->id,
        'status'  => $skhu->status,
      ]);
    } catch (\Exception $e) {
      DB::rollBack();
      return response()->json([
        'message' => 'Gagal menyimpan: ' . $e->getMessage()
      ], 500);
    }
  }

  // ── Generate PDF per siswa ────────────────────────────────────────────
  public function generatePdf(int $skhuId)
  {
    $user    = Auth::user();
    $sekolah = Sekolah::findOrFail($user->ptk->sekolah_id);

    $skhu = Skhu::with([
      'siswa.registrasiTerbaru',
      'sekolah.detailTerbaru',
      'sekolah.asets',
      'semester',
      'template',
      'nilais.mapel.kelompokMapel',
    ])
      ->where('sekolah_id', $sekolah->id) // proteksi sekolah
      ->findOrFail($skhuId);

    // Pastikan template ada
    if (!$skhu->template || !$skhu->template->templateAda()) {
      return response()->json([
        'message' => 'File template SKHU tidak ditemukan. Hubungi administrator.'
      ], 404);
    }

    // Update waktu generate
    $skhu->update(['generated_at' => now()]);

    // Render template blade menjadi HTML
    $html = view($skhu->template->view_name, ['skhu' => $skhu])->render();

    // Generate PDF
    $pdf = Pdf::loadHTML($html)
      ->setPaper('a4', 'portrait')
      ->setOptions([
        'isHtml5ParserEnabled' => true,
        'isRemoteEnabled'      => false, // nonaktif remote URL untuk keamanan
        'defaultFont'          => 'serif',
        'dpi'                  => 150,
      ]);

    $namaSiswa  = str_replace(' ', '_', strtoupper($skhu->siswa->nama_siswa));
    $namaFile   = "SKHU_{$namaSiswa}_{$skhu->tahun_pelajaran_clean}.pdf";

    return $pdf->download($namaFile);
  }

  // ── Download bulk semua siswa kelas akhir (ZIP) ───────────────────────
  public function generateBulk()
  {
    $user     = Auth::user();
    $sekolah  = Sekolah::with(['detailTerbaru', 'asets'])
      ->findOrFail($user->ptk->sekolah_id);
    $semester = Semester::findOrFail(session('semester_id'));
    $jenjang  = strtoupper($sekolah->jenjang);

    // Ambil semua SKHU yang sudah ada nilainya
    $skhus = Skhu::with([
      'siswa.registrasiTerbaru',
      'sekolah.detailTerbaru',
      'sekolah.asets',
      'semester',
      'template',
      'nilais.mapel.kelompokMapel',
    ])
      ->where('sekolah_id', $sekolah->id)
      ->where('semester_id', $semester->id)
      ->get();

    if ($skhus->isEmpty()) {
      return response()->json([
        'message' => 'Belum ada data SKHU yang bisa didownload.'
      ], 404);
    }

    // Buat file ZIP
    $zipNama = "SKHU_{$jenjang}_{$semester->tahun_pelajaran_clean}_" . date('Ymd') . '.zip';
    $zipPath = storage_path("app/temp/{$zipNama}");

    if (!file_exists(storage_path('app/temp'))) {
      mkdir(storage_path('app/temp'), 0755, true);
    }

    $zip = new \ZipArchive();
    $zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

    foreach ($skhus as $skhu) {
      if (!$skhu->template || !$skhu->template->templateAda()) continue;

      $skhu->update(['generated_at' => now()]);

      $html = view($skhu->template->view_name, ['skhu' => $skhu])->render();

      $pdf = Pdf::loadHTML($html)
        ->setPaper('a4', 'portrait')
        ->setOptions([
          'isHtml5ParserEnabled' => true,
          'isRemoteEnabled'      => false,
          'defaultFont'          => 'serif',
          'dpi'                  => 150,
        ]);

      $namaSiswa = str_replace(' ', '_', strtoupper($skhu->siswa->nama_siswa));
      $zip->addFromString(
        "SKHU_{$namaSiswa}.pdf",
        $pdf->output()
      );
    }

    $zip->close();

    return response()->download($zipPath, $zipNama)->deleteFileAfterSend(true);
  }

  // ── Tambah mapel muatan lokal ─────────────────────────────────────────
  public function tambahMapel(Request $request)
  {
    $user     = Auth::user();
    $sekolah  = Sekolah::findOrFail($user->ptk->sekolah_id);
    $semester = Semester::findOrFail(session('semester_id'));
    $jenjang  = strtoupper($sekolah->jenjang);

    $request->validate([
      'kelompok_mapel_id' => 'required|exists:tabel_kelompok_mapel,id',
      'nama_mapel'        => 'required|string|max:100',
      'nama_mapel_sub'    => 'nullable|string|max:100',
    ]);

    // Hitung urutan terakhir
    $urutanTerakhir = Mapel::where('jenjang', $jenjang)
      ->where('tahun_pelajaran', $semester->tahun_pelajaran)
      ->max('urutan') ?? 0;

    $mapel = Mapel::create([
      'kelompok_mapel_id' => $request->kelompok_mapel_id,
      'nama_mapel'        => $request->nama_mapel,
      'nama_mapel_sub'    => $request->nama_mapel_sub,
      'jenjang'           => $jenjang,
      'tahun_pelajaran'   => $semester->tahun_pelajaran,
      'jenis'             => 'tambahan',
      'sekolah_id'        => $sekolah->id,
      'urutan'            => $urutanTerakhir + 1,
    ]);

    return response()->json([
      'message' => 'Mata pelajaran berhasil ditambahkan.',
      'mapel'   => $mapel->load('kelompokMapel'),
    ]);
  }

  // ── Hapus mapel tambahan ──────────────────────────────────────────────
  public function hapusMapel(int $mapelId)
  {
    $user   = Auth::user();
    $sekolah = Sekolah::findOrFail($user->ptk->sekolah_id);

    $mapel = Mapel::where('id', $mapelId)
      ->where('sekolah_id', $sekolah->id) // hanya bisa hapus milik sekolahnya sendiri
      ->where('jenis', 'tambahan')         // tidak bisa hapus mapel pokok
      ->firstOrFail();

    $mapel->delete();

    return response()->json(['message' => 'Mata pelajaran berhasil dihapus.']);
  }
}
