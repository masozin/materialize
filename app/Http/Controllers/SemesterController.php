<?php

namespace App\Http\Controllers;

use App\Models\Semester;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use function PHPUnit\Framework\returnArgument;

class SemesterController extends Controller
{
  public function index()
  {
    return view('content.semester.index');
  }

  public function table()
  {
    $semester = Semester::orderBy('id_semester', 'desc')->get();
    // Dibungkus 'data' agar sesuai dengan konfigurasi DataTables sebelumnya
    return response()->json($semester);
  }

  public function store(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'id_semester'     => 'required|unique:tabel_semester,id_semester',
      'nama_semester'   => 'required|string|max:255',
      'tahun_pelajaran' => 'required',
      'is_active'       => 'boolean',
    ]);

    if ($validator->fails()) {
      return response()->json(['errors' => $validator->errors()], 422);
    }

    try {
      DB::beginTransaction();

      // Opsional: Jika semester baru aktif, set yang lain jadi non-aktif
      if ($request->is_active == 1) {
        Semester::where('is_active', 1)->update(['is_active' => 0]);
      }

      Semester::create($request->only(['id_semester', 'nama_semester', 'tahun_pelajaran', 'is_active' => $request->input('is_active', 0)]));

      DB::commit();
      return response()->json(['message' => 'Data semester berhasil ditambahkan!'], 201);
    } catch (\Exception $e) {
      DB::rollBack();
      return response()->json(['message' => 'Gagal simpan data.', 'error' => $e->getMessage()], 500);
    }
  }

  public function update(Request $request, $id)
  {
    $semester = Semester::findOrFail($id);

    $validator = Validator::make($request->all(), [
      'id_semester'     => 'required|unique:tabel_semester,id_semester,' . $id,
      'nama_semester'   => 'required|string|max:255',
      'tahun_pelajaran' => 'required',
      'is_active'       => 'required|boolean',
    ]);

    if ($validator->fails()) {
      return response()->json(['errors' => $validator->errors()], 422);
    }

    try {
      DB::beginTransaction();

      // Jika update ini mengaktifkan semester, matikan semester lainnya
      if ($request->is_active == 1) {
        Semester::where('id', '!=', $id)->where('is_active', 1)->update(['is_active' => 0]);
      }

      $semester->update($request->only(['id_semester', 'nama_semester', 'tahun_pelajaran', 'is_active']));

      DB::commit();
      return response()->json(['message' => 'Data semester berhasil diperbarui!']);
    } catch (\Exception $e) {
      DB::rollBack();
      return response()->json(['message' => 'Gagal memperbarui data.', 'error' => $e->getMessage()], 500);
    }
  }
}
