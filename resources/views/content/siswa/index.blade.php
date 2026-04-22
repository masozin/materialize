@extends('layouts/layoutMaster')

@section('title', 'Manajemen Siswa')

@section('vendor-style')
  @vite(['resources/assets/vendor/libs/flatpickr/flatpickr.scss', 'resources/assets/vendor/libs/bs-stepper/bs-stepper.scss', 'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss', 'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.scss', 'resources/assets/vendor/libs/flatpickr/flatpickr.scss', 'resources/assets/vendor/libs/@form-validation/form-validation.scss', 'resources/assets/vendor/libs/select2/select2.scss'])
@endsection

@section('vendor-script')
  @vite(['resources/assets/vendor/libs/flatpickr/flatpickr.js', 'resources/assets/vendor/libs/bs-stepper/bs-stepper.js', 'resources/assets/vendor/libs/sweetalert2/sweetalert2.js', 'resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js', 'resources/assets/vendor/libs/moment/moment.js', 'resources/assets/vendor/libs/flatpickr/flatpickr.js', 'resources/assets/vendor/libs/@form-validation/popular.js', 'resources/assets/vendor/libs/@form-validation/bootstrap5.js', 'resources/assets/vendor/libs/@form-validation/auto-focus.js', 'resources/assets/vendor/libs/select2/select2.js'])
@endsection

@section('page-script')
  @vite(['resources/js/pages/data-siswa.js', 'resources/js/partials/form-siswa.js'])
@endsection

@section('content')
  <div class="card">
    <div class="card-header border-bottom d-flex justify-content-between align-items-center">
      <h5 class="card-title mb-0">
        {{-- Judul berbeda tergantung konteks --}}
        @if (isset($rombel))
          Data Siswa {{ $rombel->nama_rombel }}
        @else
          Data Siswa
        @endif
      </h5>
      {{-- Tombol tambah hanya muncul jika bukan halaman wali kelas --}}
      @unless (isset($rombel))
        <div class="d-flex justify-content-between">
          <button id="tambah-siswa" class="btn btn-primary btn-tambah me-2" data-bs-toggle="modal"
            data-bs-target="#modal-form-siswa">
            <i class="icon-base ri ri-add-line me-1"></i> <span class="d-none d-sm-inline-block">Tambah Siswa</span>
          </button>
          <button class="btn btn-success btn-tambah" data-bs-toggle="modal" data-bs-target="#modal-import-siswa">
            <i class="icon-base ri ri-file-excel-line me-1"></i> <span class="d-none d-sm-inline-block">Impor
              Siswa</span>
          </button>
        </div>
      @endunless
    </div>
    <div class="card-datatable text-nowrap">
      <table class="datatables-basic table table-bordered" id="tabel-siswa" data-rombel-id="{{ $rombel->id ?? '' }}">
        <thead>
          <tr>
            <th>#</th>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>NISN / NIS</th>
            <th>L/P</th>
            <th>Sekolah</th>
            <th>Rombel</th>
            <th>Aksi</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>

  <div class="modal fade" id="modal-form-siswa" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-simple">
      <div class="modal-content">
        <div class="modal-body p-0">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="text-center mb-6">
            <h4 class="mb-2" id="judul_form">Formulir Data Siswa</h4>
            <p>Lengkapi data siswa, orang tua, dan registrasi sekolah.</p>
          </div>

          <div class="col-12 mb-6">
            <div id="wizard-validation" class="bs-stepper mt-2">
              <div class="bs-stepper-header">
                <div class="step" data-target="#data-siswa">
                  <button type="button" class="step-trigger">
                    <span class="bs-stepper-circle"><i class="icon-base ri ri-check-line"></i></span>
                    <span class="bs-stepper-label">
                      <span class="bs-stepper-number">01</span>
                      <span class="d-flex flex-column ms-2 d-none d-sm-block">
                        <span class="bs-stepper-subtitle fs-6">Identitas Siswa</span>
                      </span>
                    </span>
                  </button>
                </div>
                <div class="line"></div>

                <div class="step" data-target="#data-orang-tua">
                  <button type="button" class="step-trigger">
                    <span class="bs-stepper-circle"><i class="icon-base ri ri-check-line"></i></span>
                    <span class="bs-stepper-label">
                      <span class="bs-stepper-number">02</span>
                      <span class="d-flex flex-column ms-2 d-none d-sm-block">
                        <span class="bs-stepper-subtitle fs-6">Orang Tua</span>
                      </span>
                    </span>
                  </button>
                </div>
                <div class="line"></div>

                <div class="step" data-target="#registrasi-siswa">
                  <button type="button" class="step-trigger">
                    <span class="bs-stepper-circle"><i class="icon-base ri ri-check-line"></i></span>
                    <span class="bs-stepper-label">
                      <span class="bs-stepper-number">03</span>
                      <span class="d-flex flex-column ms-2 d-none d-sm-block">
                        <span class="bs-stepper-subtitle fs-6">Registrasi</span>
                      </span>
                    </span>
                  </button>
                </div>
              </div>

              <div class="bs-stepper-content">
                <form id="form-tambah-siswa" data-siswa-store="{{ route('siswa.store') }}"
                  data-siswa-update="{{ route('siswa.update', ['id' => 'ID']) }}" onSubmit="return false">
                  @csrf
                  <input type="hidden" name="_method" />
                  <div id="data-siswa" class="content">
                    <div class="row g-4">
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="nama_siswa" id="nama_siswa" class="form-control"
                            placeholder="Nama Lengkap" />
                          <label for="nama_siswa">Nama Siswa</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="nik" id="nik" class="form-control" placeholder="16 Digit"
                            maxlength="16" />
                          <label for="nik">NIK</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <select name="jenis_kelamin" id="jenis_kelamin" class="form-select">
                            <option value="">Pilih</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                          </select>
                          <label for="jenis_kelamin">Jenis Kelamin</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <select name="agama" id="agama" class="form-select">
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                            <option value="Khonghucu">Khonghucu</option>
                          </select>
                          <label for="agama">Agama</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control"
                            placeholder="Kota Lahir" />
                          <label for="tempat_lahir">Tempat Lahir</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="tgl_lahir" id="tgl_lahir" class="form-control flatpickr-date"
                            placeholder="YYYY-MM-DD" />
                          <label for="tgl_lahir">Tanggal Lahir</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="alamat" id="alamat" class="form-control"
                            placeholder="jl.xxxx" />
                          <label for="alamat">Alamat</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="disabilitas" id="disabilitas" class="form-control"
                            placeholder="jl.xxxx" />
                          <label for="disabilitas">Disabilitas</label>
                        </div>
                      </div>

                      <div class="col-12 d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-secondary btn-prev" disabled>
                          <i class="icon-base ri ri-arrow-left-line me-1"></i> Previous
                        </button>
                        <button type="button" class="btn btn-primary btn-next">Next <i
                            class="icon-base ri ri-arrow-right-line ms-1"></i></button>
                      </div>
                    </div>
                  </div>

                  <div id="data-orang-tua" class="content">
                    <h6 class="fw-bold mb-4">1. Data Ayah </h6>
                    <div class="row g-4">
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline ">
                          <input type="text" name="nama_ayah" id="nama_ayah" class="form-control"
                            placeholder="Nama Ayah" />
                          <label for="nama_ayah">Nama Ayah</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="nik_ayah" id="nik_ayah" class="form-control" maxlength="16"
                            placeholder="1602xxxxxxx" />
                          <label for="nik_ayah">NIK Ayah</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="number" name="tahun_ayah" id="tahun_ayah" class="form-control"
                            placeholder="2025" />
                          <label for="tahun_ayah">Tahun Lahir</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="pekerjaan_ayah" id="pekerjaan_ayah" class="form-control"
                            placeholder="Pekerjaan Ayah" />
                          <label for="pekerjaan_ayah">Pekerjaan Ayah</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="no_hp" id="no_hp" class="form-control"
                            placeholder="08xxx" />
                          <label for="no_hp">No. Handphone</label>
                        </div>
                      </div>
                    </div>

                    <hr class="my-6 mx-n4" />
                    <h6 class="fw-bold mb-4">2. Data Ibu</h6>
                    <div class="row g-4">
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="nama_ibu" id="nama_ibu" class="form-control"
                            placeholder="Nama Ibu" />
                          <label for="nama_ibu">Nama Ibu</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="nik_ibu" id="nik_ibu" class="form-control" maxlength="16"
                            placeholder="1602xxxxxxx" />
                          <label for="nik_ibu">NIK Ibu</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="number" name="tahun_ibu" id="tahun_ibu" class="form-control"
                            placeholder="2025" />
                          <label for="tahun_ibu">Tahun Lahir</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="pekerjaan_ibu" id="pekerjaan_ibu" class="form-control"
                            placeholder="Pekerjaan Ibu" />
                          <label for="pekerjaan_ibu">Pekerjaan Ibu</label>
                        </div>
                      </div>
                    </div>

                    <hr class="my-6 mx-n4" />
                    <div class="col-md-12 mb-3">
                      <h6 class="fw-bold mb-4">2. Wali Siswa</h6>
                      <div class="d-sm-flex gap-3">
                        <div class="form-check">
                          <input name="wali_status" class="form-check-input" type="radio" value="ayah"
                            id="waliAyah" checked />
                          <label class="form-check-label" for="waliAyah">Sama dengan Ayah</label>
                        </div>
                        <div class="form-check">
                          <input name="wali_status" class="form-check-input" type="radio" value="ibu"
                            id="waliIbu" />
                          <label class="form-check-label" for="waliIbu">Sama dengan Ibu</label>
                        </div>
                        <div class="form-check">
                          <input name="wali_status" class="form-check-input" type="radio" value="lainnya"
                            id="waliLainnya" />
                          <label class="form-check-label" for="waliLainnya">Lainnya</label>
                        </div>
                      </div>
                    </div>

                    <div id="section-wali" class="row g-4 d-none">
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="nama_wali" id="nama_wali" class="form-control"
                            placeholder="Nama Wali" />
                          <label for="nama_wali">Nama Wali</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="nik_wali" id="nik_wali" class="form-control" maxlength="16"
                            placeholder="1602xxxxxxx" />
                          <label for="nik_wali">NIK Wali</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="number" name="tahun_wali" id="tahun_wali" class="form-control"
                            placeholder="2025" />
                          <label for="tahun_wali">Tahun Lahir</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="pekerjaan_wali" id="pekerjaan_wali" class="form-control"
                            placeholder="Pekerjaan Wali" />
                          <label for="pekerjaan_wali">Pekerjaan Wali</label>
                        </div>
                      </div>
                    </div>

                    <div class="col-12 d-flex justify-content-between mt-4">
                      <button type="button" class="btn btn-outline-secondary btn-prev">
                        <i class="icon-base ri ri-arrow-left-line me-1"></i> Previous
                      </button>
                      <button type="button" class="btn btn-primary btn-next">Next <i
                          class="icon-base ri ri-arrow-right-line ms-1"></i></button>
                    </div>
                  </div>

                  <div id="registrasi-siswa" class="content">
                    <div class="row g-4">
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="nisn" id="nisn" class="form-control"
                            placeholder="10 Digit" maxlength="10" />
                          <label for="nisn">NISN</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="nis" id="nis" class="form-control" />
                          <label for="nis">NIS (Nomor Induk Sekolah)</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <select name="jenis_pendaftaran" id="jenis_pendaftaran" class="form-select">
                            <option value="Baru">Baru</option>
                            <option value="Pindahan">Pindahan</option>
                          </select>
                          <label for="jenis_pendaftaran">Jenis Pendaftaran</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="number" name="tingkat" id="tingkat" class="form-control" max="12"
                            placeholder="contoh: 1, 7, 10" />
                          <label for="tingkat">Tingkat / Kelas</label>
                        </div>
                      </div>
                      <div class="col-sm-6 form-control-validation">
                        <div class="form-floating form-floating-outline">
                          <input type="text" name="tanggal_diterima" id="tanggal_diterima"
                            class="form-control flatpickr-date" />
                          <label for="tanggal_diterima">Tanggal Diterima</label>
                        </div>
                      </div>

                      @hasrole('Admin')
                        <div class="col-sm-6 form-control-validation input-sekolah">
                          <div class="form-floating form-floating-outline">
                            <select name="sekolah_id" id="sekolah_id" class="form-select select2">
                              <option value="">Pilih Sekolah</option>
                              @foreach ($sekolahs as $sekolah)
                                <option value="{{ $sekolah->id }}">{{ $sekolah->detailTerbaru->nama_sekolah }}</option>
                              @endforeach
                            </select>
                            <label for="sekolah_id">Sekolah</label>
                          </div>
                        </div>
                      @endhasrole

                      <div class="col-12 d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-outline-secondary btn-prev">
                          <i class="icon-base ri ri-arrow-left-line me-1"></i> Previous
                        </button>
                        <button type="submit" class="btn btn-primary btn-next">
                          <i class="icon-base ri ri-save-line me-1"></i> Simpan
                        </button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modal-status-siswa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Update Status Siswa</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="form-update-status">
          @csrf
          <input type="hidden" name="siswa_id_status" id="siswa_id_status">
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-12">
                <div class="form-floating form-floating-outline">
                  <select id="status_registrasi" name="status" class="form-select">
                    <option value="aktif">Aktif</option>
                    <option value="mutasi">Mutasi</option>
                    <option value="keluar">Keluar</option>
                    <option value="meninggal">Meninggal</option>
                  </select>
                  <label for="status_registrasi">Status Siswa</label>
                </div>
              </div>
              <div id="container-tgl-keluar" class="col-12 d-none">
                <div class="form-floating form-floating-outline">
                  <input type="text" name="tanggal_keluar" id="tanggal_keluar_status"
                    class="form-control flatpickr-date" placeholder="YYYY-MM-DD" />
                  <label for="tanggal_keluar_status">Tanggal Status</label>
                </div>
              </div>
              <div id="container-alasan" class="col-12 d-none">
                <div class="form-floating form-floating-outline">
                  <input type="text" name="alasan" id="alasan" class="form-control" placeholder="Alasan" />
                  <label for="alasan">Alasan</label>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Status</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modal-import-siswa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">
            <i class="ri-file-excel-line me-2 text-success"></i>Import Siswa dari Excel
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          {{-- Step 1: Download Template --}}
          <div class="alert alert-info d-flex align-items-start gap-3 mb-4">
            <i class="ri-information-line ri-24px mt-1 flex-shrink-0"></i>
            <div>
              <div class="fw-semibold mb-1">Langkah Pengisian</div>
              <ol class="mb-2 ps-3">
                <li>Download template Excel di bawah</li>
                <li>Isi data siswa sesuai format (lihat sheet <strong>Panduan</strong>)</li>
                <li>Hapus baris contoh (baris ke-3) sebelum upload</li>
                <li>Upload file yang sudah diisi</li>
              </ol>
              <a href="/siswa/download-template" class="btn btn-sm btn-success">
                <i class="ri-download-line me-1"></i> Download Template Excel
              </a>
            </div>
          </div>

          {{-- Form Upload --}}
          <form id="form-import-siswa" enctype="multipart/form-data">
            @csrf

            {{-- Pilih Sekolah (hanya untuk Admin) --}}
            @hasrole('Admin')
              <div class="mb-4">
                <div class="form-floating form-floating-outline">
                  <select name="sekolah_id" id="import-sekolah-id" class="form-select">
                    <option value="">-- Pilih Sekolah --</option>
                    @foreach ($sekolahs as $sekolah)
                      <option value="{{ $sekolah->id }}">
                        {{ $sekolah->detailTerbaru->nama_sekolah ?? 'Sekolah ' . $sekolah->npsn }}
                        ({{ $sekolah->npsn }})
                      </option>
                    @endforeach
                  </select>
                  <label for="import-sekolah-id">Sekolah</label>
                </div>
              </div>
            @endhasrole

            {{-- Upload File --}}
            <div class="mb-4">
              <label class="form-label fw-semibold">File Excel <span class="text-danger">*</span></label>
              <input type="file" name="file_excel" id="file-excel-input" class="form-control" accept=".xlsx,.xls">
              <div class="form-text text-muted">
                Format: .xlsx atau .xls | Maksimal: 5MB
              </div>
            </div>

            {{-- Progress Bar (tersembunyi, muncul saat upload) --}}
            <div id="import-progress" class="d-none mb-4">
              <div class="d-flex justify-content-between mb-1">
                <small class="text-muted">Memproses file...</small>
              </div>
              <div class="progress" style="height: 8px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary w-100"></div>
              </div>
            </div>
          </form>

          {{-- Error Report (tersembunyi, muncul jika ada error) --}}
          <div id="import-error-report" class="d-none">
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-3">
              <i class="ri-error-warning-line ri-20px flex-shrink-0"></i>
              <div>
                Import dibatalkan. Perbaiki semua kesalahan berikut lalu upload ulang.
                <span class="badge bg-danger ms-2" id="error-count-badge">0 error</span>
              </div>
            </div>

            <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
              <table class="table table-sm table-bordered table-hover">
                <thead class="table-danger sticky-top">
                  <tr>
                    <th width="70">Baris</th>
                    <th width="150">Kolom</th>
                    <th width="180">Nilai</th>
                    <th>Keterangan Error</th>
                  </tr>
                </thead>
                <tbody id="error-report-body">
                  {{-- Diisi oleh JS --}}
                </tbody>
              </table>
            </div>
          </div>

          {{-- Sukses (tersembunyi, muncul jika berhasil) --}}
          <div id="import-success-report" class="d-none">
            <div class="alert alert-success d-flex align-items-center gap-2">
              <i class="ri-checkbox-circle-line ri-20px flex-shrink-0"></i>
              <div id="import-success-message"></div>
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="button" class="btn btn-primary" id="btn-proses-import">
            <i class="ri-upload-line me-1"></i> Proses Import
          </button>
        </div>
      </div>
    </div>
  </div>
@endsection
