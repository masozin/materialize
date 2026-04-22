<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Models\Village;

class WilayahController extends Controller
{
  public function getProvinsi()
  {
    // Mengambil kabupaten berdasarkan id provinsi
    $data = Province::all();
    return response()->json($data);
  }

  public function getKabupaten($province_id)
  {
    // Mengambil kabupaten berdasarkan id provinsi
    $data = Regency::where('province_id', $province_id)->get();
    return response()->json($data);
  }

  public function getKecamatan($regency_id)
  {
    // Mengambil kecamatan berdasarkan id kabupaten
    $data = District::where('regency_id', $regency_id)->get();
    return response()->json($data);
  }

  public function getDesa($district_id)
  {
    // Mengambil desa berdasarkan id kecamatan
    $data = Village::where('district_id', $district_id)->get();
    return response()->json($data);
  }
}
