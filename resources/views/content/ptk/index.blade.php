@extends('layouts/layoutMaster')

@section('title', 'Data PTK')

@section('vendor-style')
  @vite(['resources/assets/vendor/libs/animate-css/animate.scss', 'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss', 'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.scss', 'resources/assets/vendor/libs/select2/select2.scss', 'resources/assets/vendor/libs/@form-validation/form-validation.scss'])
@endsection

@section('vendor-script')
  @vite(['resources/assets/vendor/libs/cleave-zen/cleave-zen.js', 'resources/assets/vendor/libs/sweetalert2/sweetalert2.js', 'resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js', 'resources/assets/vendor/libs/select2/select2.js', 'resources/assets/vendor/libs/@form-validation/popular.js', 'resources/assets/vendor/libs/@form-validation/bootstrap5.js', 'resources/assets/vendor/libs/@form-validation/auto-focus.js'])
@endsection

@section('page-script')
  @vite(['resources/js/pages/data-ptk.js'])
@endsection

@section('content')
  <div class="card">
    <div class="card-header border-bottom d-flex justify-content-between align-items-center">
      <h5 class="card-title mb-0">Manajemen Data PTK</h5>
      <button id="tambah-ptk" class="btn btn-primary btn-tambah" data-bs-toggle="offcanvas" data-bs-target="#offcanvasPtk">
        <i class="ri-add-line me-1"></i> Tambah PTK
      </button>
    </div>
    <div class="card-datatable text-nowrap">
      <table class="datatables-basic table table-bordered hover" id="tabel-ptk"
        data-role-admin="{{ auth()->user()->hasRole('Admin') ? 'true' : 'false' }}">
        <thead>
          <tr>
            <th>#</th>
            <th>Nama / NIP</th>
            <th>JK</th>
            <th>Jabatan</th>
            @hasrole('Admin')
              <th>Sekolah</th>
            @endhasrole
            <th>Action</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>

  <div class="offcanvas
        offcanvas-end" tabindex="-1" id="offcanvasPtk" aria-labelledby="offcanvasPtkLabel">
    <div class="offcanvas-header border-bottom">
      <h5 id="offcanvas-label" class="offcanvas-title">Tambah PTK Baru</h5>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body mx-0 flex-grow-0 h-100">
      <form class="add-new-ptk pt-0" id="form-ptk">
        <input type="hidden" name="id" id="ptk-id">

        <div class="form-floating form-floating-outline mb-5">
          <input type="text" class="form-control" id="nama_ptk" name="nama_ptk" placeholder="Nama Lengkap" />
          <label for="nama_ptk">Nama Lengkap</label>
        </div>

        <div class="form-floating form-floating-outline mb-5">
          <input type="text" class="form-control" id="nip" name="nip" placeholder="NIP (18 Digit)"
            maxlength="18" />
          <label for="nip">NIP (Opsional)</label>
        </div>

        <div class="form-floating form-floating-outline mb-5">
          <select id="jenis_kelamin" name="jenis_kelamin" class="form-select">
            <option value="">Pilih Jenis Kelamin</option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
          </select>
          <label for="jenis_kelamin">Jenis Kelamin</label>
        </div>

        <div class="form-floating form-floating-outline mb-5">
          <select id="jabatan" name="jabatan" class="form-select">
            <option value="">pilih jabatan</option>
            <option value="Kepala Sekolah">Kepala Sekolah</option>
            <option value="Operator Sekolah">Operator Sekolah</option>
            <option value="Guru Kelas">Guru</option>
            <option value="Operator Sekolah">Tata Usaha</option>
            <option value="Operator Sekolah">Pustakawan</option>
          </select>
          <label for="jabatan">Jabatan</label>
        </div>

        <div class="form-floating form-floating-outline mb-5">
          <select id="jenis_kepegawaian" name="jenis_kepegawaian" class="form-select">
            <option value="">pilih jenis kepegawaian</option>
            <option value="PNS">PNS</option>
            <option value="PPPK">PPPK</option>
            <option value="Honorer">Honorer</option>

          </select>
          <label for="jenis_kepegawaian">Jenis kepegawaian</label>
        </div>

        @hasrole('Admin')
          <div class="form-floating form-floating-outline mb-5">
            <select id="sekolah_id" name="sekolah_id" class="select2 form-select">
              <option value="">pilih sekolah</option>
              @foreach ($dataSekolah as $sekolah)
                <option value="{{ $sekolah->id }}">{{ $sekolah->detailPerSemester->nama_sekolah ?? 'Nama tidak diatur' }}
                  ({{ $sekolah->npsn }})
                </option>
              @endforeach
            </select>
            <label for="sekolah_id">Sekolah</label>
          </div>
        @endhasrole

        <button type="submit" id="submit" class="btn btn-primary me-sm-3 me-1 data-submit">Simpan</button>
        <button type="reset" class="btn btn-outline-danger" data-bs-dismiss="offcanvas">Batal</button>
      </form>
    </div>
  </div>
@endsection
