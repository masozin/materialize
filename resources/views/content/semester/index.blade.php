@extends('layouts/layoutMaster')

@section('title', 'Data semester')

@section('vendor-style')
  @vite(['resources/assets/vendor/libs/animate-css/animate.scss', 'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss', 'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.scss', 'resources/assets/vendor/libs/select2/select2.scss', 'resources/assets/vendor/libs/@form-validation/form-validation.scss'])
@endsection

@section('vendor-script')
  @vite(['resources/assets/vendor/libs/cleave-zen/cleave-zen.js', 'resources/assets/vendor/libs/sweetalert2/sweetalert2.js', 'resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js', 'resources/assets/vendor/libs/select2/select2.js', 'resources/assets/vendor/libs/@form-validation/popular.js', 'resources/assets/vendor/libs/@form-validation/bootstrap5.js', 'resources/assets/vendor/libs/@form-validation/auto-focus.js'])
@endsection

@section('page-script')
  @vite(['resources/js/pages/data-semester.js'])
@endsection

@section('page-style')
  <style>
    /* Mengatur wrapper agar fleksibel */
    .dt-layout-row {
      display: flex !important;
      flex-wrap: wrap;
      align-items: center;
    }

    /* Pada layar kecil (di bawah 768px) */
    @media (max-width: 767.98px) {

      /* Memaksa kontainer layout tetap satu baris */
      .dt-layout-start,
      .dt-layout-end {
        width: auto !important; /* Biarkan lebar mengikuti konten */
        flex: 0 0 auto !important;
        margin-bottom: 0 !important; /* Hilangkan margin bawah agar tidak renggang */
      }

      /* Memperkecil dropdown jumlah baris agar tidak makan tempat */
      .dt-length select {
        padding-right: 1.5rem !important;
        font-size: 0.8rem;
      }

      /* Mengatur tombol agar tidak terlalu lebar */
      .tambah-semester {
        padding: 0.5rem 0.8rem !important;
        font-size: 0.8rem;
      }
    }
  </style>
@endsection

@section('content')
  <div class="card">
    <div class="card-header border-bottom d-flex justify-content-between align-items-center">
      <h5 class="card-title mb-0">Data semester</h5>
    </div>
    <div class="card-datatable text-nowrap">
      <table class="datatables-basic table table-bordered hover" id="tabel_semester"
        data-role-admin="{{ auth()->user()->hasRole('admin') ? 'true' : 'false' }}">
        <thead>
          <tr>
            <th>ID Semester</th>
            <th>Nama Semester</th>
            <th>Tahun Pelajaran</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>

  <div class="offcanvas
        offcanvas-end" tabindex="-1" id="offcanvas_semester"
    aria-labelledby="offcanvas-semester-label">
    <div class="offcanvas-header border-bottom">
      <h5 id="offcanvas_label" class="offcanvas-title">Tambah Semester Baru</h5>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body mx-0 flex-grow-0 h-100">
      <form class="add-new-semester pt-0" id="form_semester">
        <input type="hidden" name="id" id="semester_id">

        <div class="form-floating form-floating-outline mb-5">
          <input type="text" class="form-control" id="tahun_pelajaran" name="tahun_pelajaran" maxlength="9"
            placeholder="contoh: 2025/2026" />
          <label for="tahun_pelajaran">Tahun Pelajaran</label>
        </div>

        <div class="form-floating form-floating-outline mb-5">
          <select class="form-select" id="select_semester" name="semester">
            <option value="">Pilih Semester</option>
            <option value="Ganjil" data-code="1">Ganjil</option>
            <option value="Genap" data-code="2">Genap</option>
          </select>
          <label for="select_semester">Semester</label>
        </div>

        <div class="form-floating form-floating-outline mb-5">
          <input type="text" class="form-control" id="id_semester" name="id_semester" readonly tabindex="-1" />
          <label for="id_semester">Id Semester</label>
        </div>

        <div class="form-floating form-floating-outline mb-5">
          <input type="text" class="form-control" id="nama_semester" name="nama_semester" readonly tabindex="-1" />
          <label for="nama_semester">Nama Semester</label>
        </div>

        <div class="col-sm-6 mb-8">
          <label class="switch">
            <input type="checkbox" class="switch-input" id="is_active" name="is_active" value="1" />
            <span class="switch-toggle-slider">
              <span class="switch-on">
                <i class="icon-base ri ri-check-line"></i>
              </span>
              <span class="switch-off">
                <i class="icon-base ri ri-close-line"></i>
              </span>
            </span>
            <span class="switch-label" id="is_active_lable">Active</span>
          </label>
        </div>

        <button type="submit" id="submit" class="btn btn-primary me-sm-3 me-1 data-submit">Simpan</button>
        <button type="reset" class="btn btn-outline-danger" data-bs-dismiss="offcanvas">Batal</button>
      </form>
    </div>
  </div>
@endsection
