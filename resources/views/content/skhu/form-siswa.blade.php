@extends('layouts/layoutMaster')

@section('title', 'Input SKHU - ' . $siswa->nama_siswa)

@section('vendor-style')
  @vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.scss', 'resources/assets/vendor/libs/flatpickr/flatpickr.scss'])
@endsection

@section('vendor-script')
  @vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.js', 'resources/assets/vendor/libs/flatpickr/flatpickr.js'])
@endsection

@section('content')

  {{-- Breadcrumb / back --}}
  <div class="mb-4">
    <a href="{{ url('/skhu') }}" class="btn btn-sm btn-outline-secondary">
      <i class="icon-base ri ri-arrow-left-line me-1"></i>Kembali ke Daftar
    </a>
  </div>

  <div class="row g-4">

    {{-- Kolom kiri: Identitas Siswa + Header SKHU --}}
    <div class="col-12 col-lg-4">

      {{-- Identitas Siswa --}}
      <div class="card mb-4">
        <div class="card-header border-bottom">
          <h6 class="mb-0">Identitas Siswa</h6>
        </div>
        <div class="card-body">
          <table class="table table-sm table-borderless mb-0">
            <tr>
              <td class="text-muted" width="120">Nama</td>
              <td><strong>{{ $siswa->nama_siswa }}</strong></td>
            </tr>
            <tr>
              <td class="text-muted">NISN</td>
              <td>{{ $siswa->nisn }}</td>
            </tr>
            <tr>
              <td class="text-muted">NIS</td>
              <td>{{ $siswa->registrasiTerbaru->nis ?? '-' }}</td>
            </tr>
            <tr>
              <td class="text-muted">Tempat Lahir</td>
              <td>{{ $siswa->tempat_lahir }}</td>
            </tr>
            <tr>
              <td class="text-muted">Tanggal Lahir</td>
              <td>{{ $siswa->tgl_lahir->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
              <td class="text-muted">Nama Ayah</td>
              <td>{{ $siswa->nama_ayah }}</td>
            </tr>
          </table>
        </div>
      </div>

      {{-- Header SKHU --}}
      <div class="card">
        <div class="card-header border-bottom">
          <h6 class="mb-0">Data SKHU</h6>
        </div>
        <div class="card-body">
          <input type="hidden" name="template_skhu_id" id="template_skhu_id" value="{{ $template?->id }}">

          <div class="mb-4">
            <label class="form-label">Nomor Surat</label>
            <input type="text" id="nomor_surat" class="form-control form-control-sm"
              placeholder="420/029/SDN01.TTR/2025" value="{{ $skhu?->nomor_surat }}">
          </div>

          <div class="mb-4">
            <label class="form-label">Nomor Ujian Sekolah</label>
            <input type="text" id="nomor_ujian" class="form-control form-control-sm" placeholder="K-02-006-6-015"
              value="{{ $skhu?->nomor_ujian }}">
          </div>

          <div class="mb-4">
            <label class="form-label">Tanggal Mulai Ujian</label>
            <input type="text" id="tanggal_mulai_ujian" class="form-control form-control-sm flatpickr-date"
              value="{{ $skhu?->tanggal_mulai_ujian?->format('Y-m-d') }}">
          </div>

          <div class="mb-4">
            <label class="form-label">Tanggal Selesai Ujian</label>
            <input type="text" id="tanggal_selesai_ujian" class="form-control form-control-sm flatpickr-date"
              value="{{ $skhu?->tanggal_selesai_ujian?->format('Y-m-d') }}">
          </div>

          <div class="mb-4">
            <label class="form-label">Tanggal Terbit</label>
            <input type="text" id="tanggal_terbit" class="form-control form-control-sm flatpickr-date"
              value="{{ $skhu?->tanggal_terbit?->format('Y-m-d') }}">
          </div>

          @if ($skhu)
            <div class="alert alert-{{ $skhu->status === 'final' ? 'success' : 'warning' }} py-2 mb-0">
              <i class="ri-information-line me-1"></i>
              Status: <strong>{{ ucfirst($skhu->status) }}</strong>
              @if ($skhu->generated_at)
                <br><small>Terakhir di-generate: {{ $skhu->generated_at->diffForHumans() }}</small>
              @endif
            </div>
          @endif
        </div>
      </div>
    </div>

    {{-- Kolom kanan: Tabel Input Nilai --}}
    <div class="col-12 col-lg-8">
      <div class="card">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center">
          <h6 class="mb-0">Input Nilai Ujian Sekolah</h6>
          <small class="text-muted">
            Nilai rata-rata: <strong id="nilai-rata-rata">0.00</strong>
          </small>
        </div>
        <div class="card-body p-0">
          <table class="table table-bordered mb-0">
            <thead class="table-light">
              <tr>
                <th width="50" class="text-center">No</th>
                <th>Mata Pelajaran</th>
                <th width="140" class="text-center">Nilai (0-100)</th>
              </tr>
            </thead>
            <tbody>
              @php $no = 1; @endphp
              @foreach ($mapels as $namaKelompok => $items)
                <tr class="table-secondary">
                  <td colspan="3" class="fw-bold py-2 px-3">{{ $namaKelompok }}</td>
                </tr>
                @foreach ($items as $mapel)
                  <tr>
                    <td class="text-center">{{ $no++ }}</td>
                    <td>
                      {{ $mapel->nama_mapel }}
                      @if ($mapel->nama_mapel_sub)
                        <br><small class="text-muted ps-3">{{ $mapel->nama_mapel_sub }}</small>
                      @endif
                      @if ($mapel->jenis === 'tambahan')
                        <span class="badge bg-label-info ms-1" style="font-size:9px;">Muatan Lokal</span>
                      @endif
                    </td>
                    <td class="p-1">
                      <input type="number" class="form-control form-control-sm text-center input-nilai"
                        name="nilai[{{ $mapel->id }}]" id="nilai-{{ $mapel->id }}" min="0" max="100"
                        step="0.01" placeholder="0"
                        value="{{ number_format($nilaiExisting[$mapel->id] ?? 0, 2, '.', '') }}">
                    </td>
                  </tr>
                @endforeach
              @endforeach
            </tbody>
          </table>
        </div>

        {{-- Tombol aksi --}}
        <div class="card-footer border-top d-flex justify-content-between align-items-center mt-2">
          <div>
            @if ($skhu)
              <a href="{{ url('/skhu/pdf/' . $skhu->id) }}" target="_blank" class="btn btn-outline-success btn-sm">
                <i class="icon-base ri ri-file-pdf-line me-1"></i>Preview PDF
              </a>
            @endif
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-outline-primary btn-sm" id="btn-simpan-draft">
              <i class="icon-base ri ri-save-line me-1"></i><span class="d-none d-md-inline">Simpan Draft </span>
            </button>
            <button class="btn btn-success btn-sm" id="btn-simpan-final">
              <i class="icon-base ri ri-checkbox-circle-line me-1"></i>Simpan & Finalisasi
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

@endsection

@section('page-script')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const csrf = document.querySelector('meta[name="csrf-token"]').content;
      const siswaId = {{ $siswa->id }};

      // ── Init Flatpickr ────────────────────────────────────────────────────
      document.querySelectorAll('.flatpickr-date').forEach(el => {
        flatpickr(el, {
          dateFormat: 'Y-m-d',
          allowInput: true
        });
      });

      // ── Hitung rata-rata nilai secara realtime ────────────────────────────
      function hitungRataRata() {
        const inputs = document.querySelectorAll('.input-nilai');
        let total = 0,
          count = 0;
        inputs.forEach(input => {
          const val = parseFloat(input.value);
          if (!isNaN(val)) {
            total += val;
            count++;
          }
        });
        const rata = count > 0 ? (total / count).toFixed(2) : '0.00';
        document.getElementById('nilai-rata-rata').textContent = rata;
      }

      document.querySelectorAll('.input-nilai').forEach(input => {
        input.addEventListener('input', hitungRataRata);
      });
      hitungRataRata(); // hitung awal

      // ── Kumpulkan data form ───────────────────────────────────────────────
      function kumpulkanData(finalisasi = false) {
        const nilai = {};
        document.querySelectorAll('.input-nilai').forEach(input => {
          const match = input.name.match(/nilai\[(\d+)\]/);
          if (match) nilai[match[1]] = parseFloat(input.value) || 0;
        });

        return {
          template_skhu_id: document.getElementById('template_skhu_id').value,
          nomor_surat: document.getElementById('nomor_surat').value,
          nomor_ujian: document.getElementById('nomor_ujian').value,
          tanggal_mulai_ujian: document.getElementById('tanggal_mulai_ujian').value,
          tanggal_selesai_ujian: document.getElementById('tanggal_selesai_ujian').value,
          tanggal_terbit: document.getElementById('tanggal_terbit').value,
          nilai,
          finalisasi: finalisasi ? 1 : 0,
        };
      }

      // ── Fungsi simpan ─────────────────────────────────────────────────────
      async function simpan(finalisasi = false) {
        const btnId = finalisasi ? 'btn-simpan-final' : 'btn-simpan-draft';
        const btn = document.getElementById(btnId);
        const oriTxt = btn.innerHTML;

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>';

        try {
          const res = await fetch(`/skhu/siswa/${siswaId}/simpan`, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': csrf,
              'Accept': 'application/json',
            },
            body: JSON.stringify(kumpulkanData(finalisasi)),
          });

          const data = await res.json();

          if (res.ok) {
            Swal.fire({
              icon: 'success',
              title: 'Berhasil',
              text: data.message,
              timer: 2000,
              showConfirmButton: false
            });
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
        } finally {
          btn.disabled = false;
          btn.innerHTML = oriTxt;
        }
      }

      document.getElementById('btn-simpan-draft')?.addEventListener('click', () => simpan(false));

      document.getElementById('btn-simpan-final')?.addEventListener('click', async () => {
        const konfirm = await Swal.fire({
          icon: 'question',
          title: 'Finalisasi SKHU?',
          text: 'SKHU akan ditandai sebagai final. Anda masih bisa mengubahnya nanti.',
          showCancelButton: true,
          confirmButtonText: 'Ya, Finalisasi',
          cancelButtonText: 'Batal',
          customClass: {
            confirmButton: 'btn btn-success me-3',
            cancelButton: 'btn btn-outline-secondary'
          },
          buttonsStyling: false,
        });
        if (konfirm.isConfirmed) simpan(true);
      });
    });
  </script>
@endsection
