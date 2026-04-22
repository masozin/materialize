@extends('layouts/layoutMaster')

@section('title', 'sekolah')

<!-- Vendor Styles -->
@section('vendor-style')
  @vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.scss', 'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.scss', 'resources/assets/vendor/libs/flatpickr/flatpickr.scss', 'resources/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.scss', 'resources/assets/vendor/libs/@form-validation/form-validation.scss', 'resources/assets/vendor/libs/select2/select2.scss'])
@endsection

<!-- Vendor Scripts -->
@section('vendor-script')
  @vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.js', 'resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js', 'resources/assets/vendor/libs/moment/moment.js', 'resources/assets/vendor/libs/flatpickr/flatpickr.js', 'resources/assets/vendor/libs/@form-validation/popular.js', 'resources/assets/vendor/libs/@form-validation/bootstrap5.js', 'resources/assets/vendor/libs/@form-validation/auto-focus.js', 'resources/assets/vendor/libs/select2/select2.js'])
@endsection

<!-- Page Scripts -->
@section('page-script')
  @vite(['resources/js/pages/data-sekolah.js'])
@endsection

@section('page-style')
  <style>
    .ts-dropdown {
      z-index: 2000 !important;
    }
  </style>
@endsection

@section('content')
  <!-- DataTable with Buttons -->
  <div class="card">
    <div class="card-header border-bottom">
      <div class="row">
        <div class="col-6">
          <h5 class="card-title mb-0">Data Sekolah</h5>
        </div>
        <div class="col-6 justify-right">
          <button class="button button-primary"></button>
        </div>
      </div>
    </div>
    <div class="card-datatable text-nowrap">
      <table class="datatables-basic table table-bordered" id="tabel-sekolah">
        <thead>
          <tr>
            <th>#</th>
            {{-- <th>id</th> --}}
            <th>Sekolah</th>
            <th>Jenjang</th>
            <th>Alamat</th>
            <th>Kepala Sekolah</th>
            <th>Semester</th>
            <th>Action</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
  <hr class="my-12" />

  <div class="modal fade" id="modal-form-sekolah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-simple">
      <div class="modal-content">
        <div class="modal-body p-0">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="text-center mb-6">
            <h4 class="mb-4" id="judul_form">Tambah Data Sekolah</h4>
          </div>
          <form id="form-sekolah" class="row g-5">
            <div class="col-12 col-md-6 form-control-validation">
              <div class="form-floating form-floating-outline">
                <input type="text" inputmode="numeric" pattern="[0-9]*" id="npsn" name="npsn"
                  class="form-control" placeholder="12345678" maxlength="8" />
                <label for="npsn">NPSN</label>
              </div>
            </div>
            <div class="col-12 col-md-6 form-control-validation">
              <div class="form-floating form-floating-outline">
                <select id="jenjang" name="jenjang" class="form-select select2">
                  <option value="">Pilih Jenjang</option>
                  <option value="SD">SD</option>
                  <option value="SMP">SMP</option>
                  <option value="SMA">SMA</option>
                  <option value="SMK">SMK</option>
                </select>
                <label for="jenjang">Jenjang</label>
              </div>
            </div>
            <div class="col-12 form-control-validation">
              <div class="form-floating form-floating-outline">
                <input type="text" id="nama_sekolah" name="nama_sekolah" class="form-control"
                  placeholder="SDN 01 Totorejo" />
                <label for="nama_sekolah">Nama Sekolah</label>
              </div>
            </div>

            <div class="fi-hr"></div>

            <div class="col-12 col-md-6">
              <div class="form-floating form-floating-outline">
                <select id="province" name="province" class="select2 form-select">
                  <option value="">Pilih Provinsi</option>
                  @foreach ($provinces as $prov)
                    <option value="{{ $prov->id }}">{{ $prov->name }}</option>
                  @endforeach
                </select>
                <label for="province">Provinsi</label>
              </div>
            </div>
            <div class="col-12 col-md-6">
              <div class="form-floating form-floating-outline">
                <select id="regency" name="regency" class="select2 form-select">
                  <option value="">Pilih Kabupaten</option>
                </select>
                <label for="regency">Kabupaten</label>
              </div>
            </div>
            <div class="col-12 col-md-6">
              <div class="form-floating form-floating-outline">
                <select id="district" name="district" class="select2 form-select">
                  <option value="">Pilih Kecamatan</option>
                </select>
                <label for="district">Kecamatan</label>
              </div>
            </div>
            <div class="col-12 col-md-6">
              <div class="form-floating form-floating-outline">
                <select id="village" name="village" class="select2 form-select">
                  <option value="">Pilih Desa/Kelurahan</option>
                </select>
                <label for="village">Desa/Kelurahan</label>
              </div>
            </div>
            <div class="col-12 form-control-validation">
              <div class="form-floating form-floating-outline">
                <input type="text" id="alamat_sekolah" name="alamat_sekolah" class="form-control"
                  placeholder="Jl. Raya No. 123" />
                <label for="alamat_sekolah">Alamat</label>
              </div>
            </div>

            <div class="fi-hr"></div>

            <div class="col-12 col-md-6 form-control-validation">
              <div class="form-floating form-floating-outline">
                <input type="text" id="kepala_sekolah" name="kepala_sekolah" class="form-control"
                  placeholder="Nama Kepala Sekolah" />
                <label for="kepala_sekolah">Kepala Sekolah</label>
              </div>
            </div>
            <div class="col-12 col-md-6 form-control-validation">
              <div class="form-floating form-floating-outline">
                <input type="text" id="nip" name="nip" class="form-control" placeholder="NIP" />
                <label for="nip">NIP</label>
              </div>
            </div>

            <div class="col-12 text-center gap-4">
              <button type="submit" id="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
              <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
          </form>

          <div class="card mt-4 d-none" id="card-fitur-sekolah">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h5 class="mb-0">Fitur Aktif</h5>
              <small class="text-muted">Perubahan langsung tersimpan</small>
            </div>
            <div class="card-body">
              @foreach ($fiturs as $fitur)
                <div class="form-check form-switch mb-3">
                  <input class="form-check-input toggle-fitur" type="checkbox" id="fitur-{{ $fitur->kode }}"
                    data-sekolah="" data-fitur="{{ $fitur->id }}">
                  <label class="form-check-label" for="fitur-{{ $fitur->kode }}">
                    <strong>{{ $fitur->nama }}</strong>
                    <small class="text-muted d-block">{{ $fitur->deskripsi }}</small>
                  </label>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{--
    =========================================================================
    MODAL KELOLA FITUR SEKOLAH
    Letakkan di dalam @section('content') di index.blade.php sekolah,
    setelah modal form sekolah yang sudah ada
    =========================================================================
--}}

  <div class="modal fade" id="modal-kelola-fitur" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
      <div class="modal-content">
        <div class="modal-header border-bottom">
          <div>
            <h5 class="modal-title mb-0">Kelola Fitur</h5>
            <small class="text-muted" id="nama-sekolah-fitur">-</small>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body py-4">

          {{-- Loading state --}}
          <div id="fitur-loading" class="text-center py-4 d-none">
            <div class="spinner-border text-primary" role="status"></div>
            <div class="mt-2 text-muted small">Memuat fitur...</div>
          </div>

          {{-- Daftar fitur --}}
          <div id="fitur-list">
            @foreach ($fiturs as $fitur)
              <div
                class="d-flex align-items-start justify-content-between py-3
                            {{ !$loop->last ? 'border-bottom' : '' }}">
                <div class="me-3">
                  <div class="fw-semibold">{{ $fitur->nama }}</div>
                  <small class="text-muted">{{ $fitur->deskripsi }}</small>
                </div>
                <div class="form-check form-switch mt-1 flex-shrink-0">
                  <input class="form-check-input toggle-fitur" type="checkbox" role="switch"
                    id="fitur-toggle-{{ $fitur->kode }}" data-sekolah="" data-fitur="{{ $fitur->id }}"
                    data-kode="{{ $fitur->kode }}">
                </div>
              </div>
            @endforeach
          </div>

          {{-- Jika tidak ada fitur --}}
          @if ($fiturs->isEmpty())
            <div class="text-center py-4 text-muted">
              <i class="ri-settings-line ri-48px mb-2 d-block"></i>
              Belum ada fitur yang tersedia.
            </div>
          @endif
        </div>

        <div class="modal-footer border-top">
          <small class="text-muted me-auto">
            <i class="ri-information-line me-1"></i>
            Perubahan langsung tersimpan
          </small>
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

@endsection
