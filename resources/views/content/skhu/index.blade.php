@extends('layouts/layoutMaster')

@section('title', 'SKHU - ' . $jenjang)

@section('vendor-style')
  @vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.scss', 'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss'])
@endsection

@section('vendor-script')
  @vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.js', 'resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js'])
@endsection

@section('content')

  {{-- Info header --}}
  <div class="row mb-4 g-4">
    <div class="col-12 col-md-8">
      <div class="card h-100">
        <div class="card-body d-flex align-items-center gap-4 py-4">
          <div class="avatar avatar-xl">
            <span class="avatar-initial rounded-circle bg-label-primary">
              <i class="icon-base ri ri-file-text-line ri-28px"></i>
            </span>
          </div>
          <div>
            <h4 class="mb-1">SKHU — {{ $sekolah->detailTerbaru->nama_sekolah ?? '-' }}</h4>
            <div class="d-flex gap-4 flex-wrap">
              <span class="text-muted"><i class="icon-base ri ri-stack-line me-1"></i>Kelas {{ $tingkatAkhir }}
                ({{ $jenjang }})</span>
              <span class="text-muted"><i
                  class="icon-base ri ri-calendar-line me-1"></i>{{ $semester->tahun_pelajaran }}</span>
              <span class="text-muted"><i class="icon-base ri ri-group-line me-1"></i>{{ $siswaAkhir->count() }}
                Siswa</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="card h-100">
        <div class="card-body py-4">
          <h6 class="mb-3">Status Template</h6>
          @if ($template && $template->templateAda())
            <div class="d-flex align-items-center gap-2 text-success mb-2">
              <i class="icon-base ri ri-checkbox-circle-line"></i>
              <span>Template tersedia</span>
            </div>
            <small class="text-muted">{{ $template->keterangan }}</small>
          @else
            <div class="d-flex align-items-center gap-2 text-danger mb-2">
              <i class="icon-base ri ri-error-warning-line"></i>
              <span>Template belum tersedia</span>
            </div>
            <small class="text-muted">Hubungi administrator untuk membuat template.</small>
          @endif
        </div>
      </div>
    </div>
  </div>

  {{-- Toolbar --}}
  <div class="card mb-4">
    <div class="card-body py-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div class="d-flex gap-2 flex-wrap">
        {{-- Tambah Mapel Muatan Lokal --}}
        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modal-tambah-mapel">
          <i class="ri-add-line me-1"></i>Tambah Mapel Muatan Lokal
        </button>
      </div>
      <div class="d-flex gap-2">
        {{-- Download Bulk --}}
        <button class="btn btn-success btn-sm" id="btn-download-bulk">
          <i class="ri-download-2-line me-1"></i>Download Semua PDF
        </button>
      </div>
    </div>
  </div>

  {{-- Tabel Siswa --}}
  <div class="card">
    <div class="card-header border-bottom">
      <h5 class="card-title mb-0">Daftar Siswa Kelas {{ $tingkatAkhir }}</h5>
    </div>
    <div class="card-datatable text-nowrap">
      <table class="table table-bordered table-hover" id="tabel-skhu">
        <thead>
          <tr>
            <th>#</th>
            <th>Nama Siswa</th>
            <th>NISN / NIS</th>
            <th>Rombel</th>
            <th>Status SKHU</th>
            <th>Nomor Surat</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($siswaAkhir as $i => $anggota)
            @php
              $siswa = $anggota->siswa;
              $skhu = $siswa->skhu->first();
            @endphp
            <tr>
              <td>{{ $i + 1 }}</td>
              <td>{{ $siswa->nama_siswa }}</td>
              <td>{{ $siswa->nisn }} / {{ $siswa->registrasiTerbaru->nis ?? '-' }}</td>
              <td>{{ $anggota->rombel->nama_rombel ?? '-' }}</td>
              <td>
                @if ($skhu)
                  @if ($skhu->status === 'final')
                    <span class="badge bg-success">Final</span>
                  @else
                    <span class="badge bg-warning">Draft</span>
                  @endif
                @else
                  <span class="badge bg-label-secondary">Belum diisi</span>
                @endif
              </td>
              <td>{{ $skhu?->nomor_surat ?? '-' }}</td>
              <td>
                <div class="d-flex gap-2">
                  {{-- Input / Edit Nilai --}}
                  <a href="{{ url('/skhu/siswa/' . $siswa->id) }}"
                    class="btn btn-sm btn-icon btn-text-primary rounded-pill"
                    title="{{ $skhu ? 'Edit SKHU' : 'Input SKHU' }}">
                    <i class="icon-base ri ri-edit-line icon-18px"></i>
                  </a>

                  {{-- Download PDF (hanya jika sudah ada data) --}}
                  @if ($skhu)
                    <button class="btn btn-sm btn-icon btn-text-success rounded-pill btn-download-pdf"
                      data-skhu-id="{{ $skhu->id }}" data-nama="{{ $siswa->nama_siswa }}" title="Download PDF">
                      <i class="icon-base ri ri-file-pdf-line icon-18px"></i>
                    </button>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  {{-- Modal Tambah Mapel Muatan Lokal --}}
  <div class="modal fade" id="modal-tambah-mapel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Mata Pelajaran Muatan Lokal</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="form-tambah-mapel">
            <div class="mb-4">
              <label class="form-label">Kelompok Mapel</label>
              <select name="kelompok_mapel_id" class="form-select" required>
                <option value="">-- Pilih Kelompok --</option>
                @foreach ($mapels as $namaKelompok => $items)
                  @php $kelompokId = $items->first()->kelompok_mapel_id; @endphp
                  <option value="{{ $kelompokId }}">{{ $namaKelompok }}</option>
                @endforeach
              </select>
            </div>
            <div class="mb-4">
              <label class="form-label">Nama Mata Pelajaran</label>
              <input type="text" name="nama_mapel" class="form-control" placeholder="contoh: Muatan Lokal" required>
            </div>
            <div class="mb-4">
              <label class="form-label">Sub Nama <small class="text-muted">(opsional)</small></label>
              <input type="text" name="nama_mapel_sub" class="form-control" placeholder="contoh: a. Budaya Komering">
              <small class="text-muted">Dipakai jika mapel punya sub-item seperti di contoh SKHU.</small>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-primary" id="btn-simpan-mapel">Simpan</button>
        </div>
      </div>
    </div>
  </div>

@endsection

@section('page-script')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const csrf = document.querySelector('meta[name="csrf-token"]').content;

      // ── Init DataTable ────────────────────────────────────────────────────
      new DataTable('#tabel-skhu', {
        order: [
          [1, 'asc']
        ],
        layout: {
          topStart: {
            features: [{
                pageLength: {
                  menu: [10, 25, 50],
                  text: '_MENU_'
                }
              },
              {
                search: {
                  placeholder: 'Cari siswa...'
                }
              }
            ]
          },
          topEnd: {

          },
          bottomStart: {
            rowClass: 'row mx-3 justify-content-between',
            features: [{
              info: {
                text: '_END_ dari _TOTAL_ siswa'
              }
            }]
          },
          bottomEnd: 'paging'
        }
      });

      // ── Download PDF per siswa ────────────────────────────────────────────
      document.querySelectorAll('.btn-download-pdf').forEach(btn => {
        btn.addEventListener('click', function() {
          const skhuId = this.dataset.skhuId;
          const nama = this.dataset.nama;
          window.open(`/skhu/pdf/${skhuId}`, '_blank');
        });
      });

      // ── Download Bulk ─────────────────────────────────────────────────────
      document.getElementById('btn-download-bulk')?.addEventListener('click', async function() {
        const konfirm = await Swal.fire({
          icon: 'question',
          title: 'Download Semua SKHU?',
          text: 'Semua SKHU yang sudah memiliki data nilai akan didownload dalam format ZIP.',
          showCancelButton: true,
          confirmButtonText: 'Ya, Download',
          cancelButtonText: 'Batal',
          customClass: {
            confirmButton: 'btn btn-success me-3',
            cancelButton: 'btn btn-outline-secondary'
          },
          buttonsStyling: false,
        });

        if (!konfirm.isConfirmed) return;

        this.disabled = true;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memproses...';

        // Buka di tab baru agar tidak memblokir halaman
        window.open('/skhu/download-bulk', '_blank');

        setTimeout(() => {
          this.disabled = false;
          this.innerHTML = '<i class="ri-download-2-line me-1"></i>Download Semua PDF';
        }, 3000);
      });

      // ── Tambah Mapel Muatan Lokal ─────────────────────────────────────────
      document.getElementById('btn-simpan-mapel')?.addEventListener('click', async function() {
        const form = document.getElementById('form-tambah-mapel');
        const formData = new FormData(form);

        try {
          const res = await fetch('/skhu/mapel/tambah', {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': csrf,
              'Accept': 'application/json'
            },
            body: formData,
          });
          const data = await res.json();

          if (res.ok) {
            Swal.fire({
              icon: 'success',
              title: 'Berhasil',
              text: data.message,
              timer: 2000
            });
            bootstrap.Modal.getInstance(document.getElementById('modal-tambah-mapel')).hide();
            setTimeout(() => location.reload(), 2100);
          } else {
            throw new Error(data.message ?? 'Gagal menyimpan');
          }
        } catch (err) {
          Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: err.message
          });
        }
      });
    });
  </script>
@endsection
