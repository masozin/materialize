@extends('layouts/layoutMaster')

@section('title', 'Data Rombel')

@section('vendor-style')
  @vite(['resources/assets/vendor/libs/animate-css/animate.scss', 'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss', 'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.scss', 'resources/assets/vendor/libs/select2/select2.scss', 'resources/assets/vendor/libs/@form-validation/form-validation.scss'])
@endsection

@section('vendor-script')
  @vite(['resources/assets/vendor/libs/cleave-zen/cleave-zen.js', 'resources/assets/vendor/libs/sweetalert2/sweetalert2.js', 'resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js', 'resources/assets/vendor/libs/select2/select2.js', 'resources/assets/vendor/libs/@form-validation/popular.js', 'resources/assets/vendor/libs/@form-validation/bootstrap5.js', 'resources/assets/vendor/libs/@form-validation/auto-focus.js'])
@endsection

@section('page-script')
  @vite(['resources/js/pages/data-rombel.js'])
@endsection

@section('content')
  <div class="card">
    <div class="card-header border-bottom d-flex justify-content-between align-items-center">
      <h5 class="card-title mb-0">Data Rombel</h5>
      @can('create', App\Models\Rombel::class)
        <button id="tambah_rombel" class="btn btn-primary btn-tambah" data-bs-toggle="offcanvas"
          data-bs-target="#offcanvas_rombel">
          <i class="ri-add-line me-1"></i> Tambah Rombel
        </button>
      @endcan
    </div>
    <div class="card-datatable text-nowrap">
      <table class="datatables-basic table table-bordered hover" id="tabel_rombel"
        data-role-admin="{{ auth()->user()->hasRole('Admin') ? 'true' : 'false' }}">
        <thead>
          <tr>
            <th>#</th>
            <th>Nama Rombel</th>
            <th>Tingkat</th>
            <th>Wali Kelas</th>
            <th>Semester</th>
            <th>Sekolah</th>
            <th>Action</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>

  <div class="offcanvas
        offcanvas-end" tabindex="-1" id="offcanvas_rombel"
    aria-labelledby="offcanvas-rombel-label">
    <div class="offcanvas-header border-bottom">
      <h5 id="judul_form" class="offcanvas-title">Tambah Robel Baru</h5>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body mx-0 flex-grow-0 h-100">
      <form class="add-new-rombel pt-0" id="form_rombel">
        <input type="hidden" name="id" id="rombel_id">

        @hasrole('Admin')
          <div class="form-floating form-floating-outline mb-5">
            <select id="sekolah_id" name="sekolah_id" class="select2 form-select">
              <option value="">pilih sekolah</option>
              @foreach ($sekolahs as $sekolah)
                <option value="{{ $sekolah->id }}" data-jenjang="{{ strtolower($sekolah->jenjang) }}">
                  {{ $sekolah->detailPerSemester->nama_sekolah ?? 'Nama tidak diatur' }}
                  ({{ $sekolah->npsn }})
                </option>
              @endforeach
            </select>
            <label for="sekolah_id">Sekolah</label>
          </div>
        @else
          <input type="hidden" id="sekolah_id" name="sekolah_id" value="{{ $sekolah->id }}">
          <input type="hidden" id="jenjang_sekolah" value="{{ strtolower($sekolah->jenjang) }}">
        @endhasrole

        <div class="form-floating form-floating-outline mb-5">
          <input type="text" class="form-control" id="nama_rombel" name="nama_rombel" placeholder="Nama Lengkap" />
          <label for="nama_rombel">Nama Rombel</label>
        </div>

        <div class="form-floating form-floating-outline mb-5">
          <select id="tingkat" name="tingkat" class="form-select">
            <option value="">Pilih sekolah terlebih dahulu</option>
          </select>
          <label for="tingkat">Tingkat</label>
        </div>

        <div class="form-floating form-floating-outline mb-5">
          <select id="wali_kelas" name="ptk_id" class="form-select">
            <option value="">pilih wali kelas</option>
            @foreach ($ptks as $ptk)
              <option value="{{ $ptk->id }}" data-sekolah="{{ $ptk->sekolah_id }}">{{ $ptk->nama_ptk }}</option>
            @endforeach
          </select>
          <label for="wali_kelas">Wali kelas</label>
        </div>

        <button type="submit" id="submit" class="btn btn-primary me-sm-3 me-1 data-submit">Simpan</button>
        <button type="reset" class="btn btn-outline-danger" data-bs-dismiss="offcanvas">Batal</button>
      </form>
    </div>
  </div>

  <div class="modal fade" id="modal-anggota-rombel" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="modal-title" id="judul-modal-anggota">Data Siswa Kelas .... </h5>
            <button class="btn btn-primary btn-tambah" id="btn-buka-tambah-anggota">Tambah Anggota</button>
          </div>
          <div class="table-responsive">
            <table class="table table-bordered table-hover" id="tabel_anggota_rombel">
              <thead>
                <tr>
                  <th>#</th>
                  <th>NIS/NISN</th>
                  <th>Nama Siswa</th>
                  <th>JK</th>
                  <th>Action</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modal-tambah-anggota" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="judul-modal">Pilih Siswa untuk Dimasukkan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="table-responsive">
            <table class="table table-bordered table-hover" id="tabel_siswa_tersedia">
              <thead>
                <tr>
                  <th width="10"><input type="checkbox" class="form-check-input" id="check-all"></th>
                  <th>NIS/NISN</th>
                  <th>Nama Siswa</th>
                  <th>Tingkat</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-target="#modal-anggota-rombel"
            data-bs-toggle="modal">Kembali</button>
          <button type="button" class="btn btn-primary" id="btn-simpan-anggota">Simpan Terpilih</button>
        </div>
      </div>
    </div>
  </div>
@endsection
