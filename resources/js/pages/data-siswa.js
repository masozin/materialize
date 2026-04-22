window.siswa = {
  saveMode: 'add',
  id: null,
  dtSiswa: null
};

document.addEventListener('DOMContentLoaded', function (e) {
  const formStatusSiswa = document.getElementById('form-update-status');
  const flatpickrDate = formStatusSiswa.querySelectorAll('.flatpickr-date');
  if (flatpickrDate.length) {
    flatpickrDate.forEach(e => {
      flatpickr(e, {
        dateFormat: 'Y-m-d',
        monthSelectorType: 'static',
        static: true
      });
    });
  }

  const tabelSiswa = document.querySelector('#tabel-siswa');
  const rombelId = tabelSiswa?.dataset.rombelId || null; // ambil dari data attribute

  if (tabelSiswa) {
    window.siswa.dtSiswa = new DataTable(tabelSiswa, {
      processing: true,
      serverSide: true,
      ajax: {
        url: '/siswa/tabel',
        data: function (d) {
          // Kirim rombel_id ke server jika ada
          // Controller akan otomatis filter berdasarkan ini
          if (rombelId) d.rombel_id = rombelId;

          const filterSekolah = document.getElementById('filter-sekolah-siswa');
          if (filterSekolah && filterSekolah.value) {
            d.sekolah_id = filterSekolah.value;
          }
        },
        dataSrc: function (json) {
          // Ensure recordsTotal and recordsFiltered are numeric and not undefined/null
          if (typeof json.recordsTotal !== 'number') {
            json.recordsTotal = 0;
          }
          if (typeof json.recordsFiltered !== 'number') {
            json.recordsFiltered = 0;
          }

          // Fallback for empty data to avoid pagination NaN issue
          json.data = Array.isArray(json.data) ? json.data : [];

          return json.data;
        }
      },
      columns: [
        // columns according to JSON
        { data: null },
        { data: 'fake_id' },
        { data: 'nama_siswa' },
        { data: 'nisn' },
        { data: 'jenis_kelamin' },
        { data: 'nama_sekolah', visible: window.hasRole('Admin') },
        { data: 'nama_rombel' },
        { data: 'action' }
      ],
      columnDefs: [
        {
          className: 'control',
          searchable: false,
          orderable: false,
          responsivePriority: 2,
          targets: 0,
          render: function (data, type, full, meta) {
            return '';
          }
        },
        {
          searchable: false,
          orderable: false,
          targets: 1,
          render: function (data, type, full, meta) {
            return `<span>${full.fake_id}</span>`;
          }
        },
        {
          // Actions
          targets: -1,
          title: 'Actions',
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return (
              '<div class="d-flex align-items-center gap-4">' +
              `<button class="btn btn-icon btn-text-secondary btn-sm rounded-pill edit-record sem-lock" data-id="${full['id']}" data-bs-toggle="modal" data-bs-target="#modal-form-siswa"><i class="icon-base ri ri-edit-box-line icon-22px"></i></button>` +
              '<button class="btn btn-icon btn-text-secondary btn-sm rounded-pill dropdown-toggle hide-arrow sem-lock" data-bs-toggle="dropdown"><i class="icon-base ri ri-more-2-line icon-22px"></i></button>' +
              '<div class="dropdown-menu dropdown-menu-end m-0">' +
              '<a href="" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modal-status-siswa">Status</a>' +
              '</div>' +
              '</div>'
            );
          }
        }
      ],
      order: [[2, 'desc']],
      layout: {
        topStart: {
          rowClass: 'row m-3 my-0 justify-content-between',
          features: [
            {
              pageLength: {
                menu: [7, 10, 20, 50, 70, 100],
                text: '_MENU_'
              }
            }
          ]
        },
        topEnd: {
          features: [
            {
              search: {
                placeholder: 'Search User',
                text: '_INPUT_'
              }
            },
            {
              buttons: [
                {
                  extend: 'collection',
                  className: 'btn btn-label-secondary dropdown-toggle',
                  text: '<i class="icon-base ri ri-download-2-line me-2 icon-sm"></i><span class="d-none d-sm-inline-block">Download</span>',
                  buttons: [
                    {
                      extend: 'excel',
                      text: '<i class="icon-base ri ri-file-excel-line me-2"></i>Excel',
                      className: 'dropdown-item',
                      exportOptions: {
                        columns: [1, 2, 3, 4, 5],
                        format: {
                          body: function (inner, coldex, rowdex) {
                            if (inner.length <= 0) return inner;

                            // Parse HTML content
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(inner, 'text/html');

                            let text = '';

                            // Handle user-name elements specifically
                            const userNameElements = doc.querySelectorAll('.user-name');
                            if (userNameElements.length > 0) {
                              userNameElements.forEach(el => {
                                // Get text from nested structure - try different selectors
                                const nameText =
                                  el.querySelector('.fw-medium')?.textContent ||
                                  el.querySelector('.d-block')?.textContent ||
                                  el.textContent;
                                text += nameText.trim() + ' ';
                              });
                            } else {
                              // Handle other elements (status, role, etc)
                              text = doc.body.textContent || doc.body.innerText;
                            }

                            return text.trim();
                          }
                        }
                      }
                    },
                    {
                      extend: 'pdf',
                      title: 'Users',
                      text: '<i class="icon-base ri ri-file-pdf-line me-2"></i>Pdf',
                      className: 'dropdown-item',
                      exportOptions: {
                        columns: [1, 2, 3, 4, 5],
                        format: {
                          body: function (inner, coldex, rowdex) {
                            if (inner.length <= 0) return inner;

                            // Parse HTML content
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(inner, 'text/html');

                            let text = '';

                            // Handle user-name elements specifically
                            const userNameElements = doc.querySelectorAll('.user-name');
                            if (userNameElements.length > 0) {
                              userNameElements.forEach(el => {
                                // Get text from nested structure - try different selectors
                                const nameText =
                                  el.querySelector('.fw-medium')?.textContent ||
                                  el.querySelector('.d-block')?.textContent ||
                                  el.textContent;
                                text += nameText.trim() + ' ';
                              });
                            } else {
                              // Handle other elements (status, role, etc)
                              text = doc.body.textContent || doc.body.innerText;
                            }

                            return text.trim();
                          }
                        }
                      }
                    }
                  ]
                }
              ]
            }
          ]
        },
        bottomStart: {
          rowClass: 'row mx-3 justify-content-between',
          features: [
            {
              info: {
                text: 'Showing _START_ to _END_ of _TOTAL_ entries'
              }
            }
          ]
        },
        bottomEnd: 'paging'
      },
      displayLength: 7,
      language: {
        paginate: {
          next: '<i class="icon-base ri ri-arrow-right-s-line scaleX-n1-rtl icon-22px"></i>',
          previous: '<i class="icon-base ri ri-arrow-left-s-line scaleX-n1-rtl icon-22px"></i>',
          first: '<i class="icon-base ri ri-skip-back-mini-line scaleX-n1-rtl icon-22px"></i>',
          last: '<i class="icon-base ri ri-skip-forward-mini-line scaleX-n1-rtl icon-22px"></i>'
        }
      },
      // For responsive popup
      responsive: {
        details: {
          display: DataTable.Responsive.display.modal({
            header: function (row) {
              const data = row.data();
              return 'Details of ' + data['name'];
            }
          }),
          type: 'column',
          renderer: function (api, rowIdx, columns) {
            const data = columns
              .map(function (col) {
                return col.title !== '' // Do not show row in modal popup if title is blank (for check box)
                  ? `<tr data-dt-row="${col.rowIndex}" data-dt-column="${col.columnIndex}">
                      <td>${col.title}:</td>
                      <td>${col.data}</td>
                    </tr>`
                  : '';
              })
              .join('');

            if (data) {
              const div = document.createElement('div');
              div.classList.add('table-responsive');
              const table = document.createElement('table');
              div.appendChild(table);
              table.classList.add('table');
              const tbody = document.createElement('tbody');
              tbody.innerHTML = data;
              table.appendChild(tbody);
              return div;
            }
            return false;
          }
        }
      },
      initComplete: function () {
        // Remove btn-secondary from export buttons
        document.querySelectorAll('.dt-buttons .btn').forEach(btn => {
          btn.classList.remove('btn-secondary');
        });

        // ── Filter Sekolah untuk Admin ───────────────────────────────
        if (window.hasRole('Admin')) {
          // Buat dropdown filter sekolah
          const filterWrapper = document.createElement('div');
          filterWrapper.className = 'd-flex align-items-center ms-2';
          filterWrapper.innerHTML = `
                    <select id="filter-sekolah-siswa"
                        class="form-select form-select-sm"
                        style="width: 220px;">
                        <option value="">Semua Sekolah</option>
                    </select>
                `;

          // Sisipkan ke area topEnd setelah search
          const layoutEnd = document.querySelector('.dt-layout-end');
          if (layoutEnd) layoutEnd.prepend(filterWrapper);

          // Isi dropdown dari data unik kolom nama_sekolah di tabel
          const api = this.api();
          const selectEl = document.getElementById('filter-sekolah-siswa');

          // Ambil data sekolah dari server — pakai endpoint yang sudah ada
          fetch('/tabel-sekolah', {
            headers: { Accept: 'application/json' }
          })
            .then(r => r.json())
            .then(res => {
              const sekolahs = res.data ?? res;
              sekolahs.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.id;
                opt.textContent = (s.nama_sekolah ?? s.npsn) + ' (' + s.npsn + ')';
                selectEl.appendChild(opt);
              });
            })
            .catch(() => {
              // Jika endpoint tidak tersedia, fallback dari data kolom tabel
              const sekolahSet = new Set();
              api
                .column(5, { page: 'all' })
                .data()
                .each(function (val) {
                  const text = val?.replace(/<[^>]*>/g, '').trim();
                  if (text && text !== 'Detail Belum Terisi') sekolahSet.add(text);
                });
              sekolahSet.forEach(nama => {
                const opt = document.createElement('option');
                opt.value = nama;
                opt.textContent = nama;
                selectEl.appendChild(opt);
              });
            });

          // Event: saat filter berubah, reload DataTable
          selectEl?.addEventListener('change', function () {
            window.siswa.dtSiswa.ajax.reload();
          });
        }
      }
    });

    // // Setelah new DataTable(...) selesai
    // if (window.siswa.dtSiswa && window.hasRole('Admin')) {
    //   // Tunggu DOM DataTable selesai render dulu
    //   setTimeout(() => {
    //     const dtSearch = document.querySelector('#tabel-siswa_wrapper .dt-search');

    //     console.log('dtSearch:', dtSearch);
    //     console.log('parentElement:', dtSearch?.parentElement);

    //     const selectEl = document.createElement('select');
    //     selectEl.id = 'filter-sekolah-siswa';
    //     selectEl.className = 'form-select form-select-sm';
    //     selectEl.style.width = '220px';
    //     selectEl.innerHTML = '<option value="">Semua Sekolah</option>';

    //     const wrapper = document.createElement('div');
    //     wrapper.className = 'd-flex align-items-center';
    //     wrapper.appendChild(selectEl);

    //     if (dtSearch && dtSearch.parentElement) {
    //       // Sisipkan wrapper filter SEBELUM elemen search
    //       dtSearch.parentElement.insertBefore(wrapper, dtSearch);
    //     } else {
    //       // Fallback: cari dt-layout-end
    //       const layoutEnd = document.querySelector('#tabel-siswa_wrapper .dt-layout-end');
    //       if (layoutEnd) layoutEnd.prepend(wrapper);
    //     }

    //     // Isi dari endpoint
    //     fetch('/tabel-sekolah', {
    //       headers: {
    //         Accept: 'application/json',
    //         'X-Requested-With': 'XMLHttpRequest'
    //       }
    //     })
    //       .then(r => r.json())
    //       .then(data => {
    //         const sekolahs = Array.isArray(data) ? data : (data.data ?? []);
    //         sekolahs.forEach(s => {
    //           const opt = document.createElement('option');
    //           opt.value = s.id;
    //           opt.textContent = `${s.nama_sekolah !== '-' ? s.nama_sekolah : s.npsn} (${s.npsn})`;
    //           selectEl.appendChild(opt);
    //         });
    //       })
    //       .catch(err => console.error('Gagal load sekolah:', err));

    //     selectEl.addEventListener('change', function () {
    //       window.siswa.dtSiswa.ajax.reload();
    //     });
    //   }, 300); // lebih dari 200ms agar styling dt selesai dulu
    // }

    // Filter form control to default size
    setTimeout(() => {
      const elementsToModify = [
        { selector: '.dt-buttons .btn', classToRemove: 'btn-secondary' },
        { selector: '.dt-length .form-select', classToAdd: 'ms-0' },
        { selector: '.dt-length', classToAdd: 'mb-md-5 mb-0' },
        {
          selector: '.dt-layout-end',
          classToRemove: 'justify-content-between',
          classToAdd: 'd-flex gap-md-4 justify-content-md-between justify-content-center gap-md-2 flex-wrap mt-0'
        },
        { selector: '.dt-layout-start', classToAdd: 'mt-md-0 mt-5' },
        {
          selector: '.dt-layout-start .dt-buttons',
          classToAdd: 'd-md-flex d-block gap-4 justify-content-center'
        },
        {
          selector: '.dt-layout-end .dt-buttons',
          classToAdd: 'd-md-flex d-block gap-4 mb-md-0 mb-5 justify-content-center'
        },
        { selector: '.dt-layout-table', classToRemove: 'row mt-2' },
        { selector: '.dt-layout-full', classToRemove: 'col-md col-12' },
        { selector: '.dt-layout-full .table', classToAdd: 'table-responsive' }
      ];

      // Delete record
      elementsToModify.forEach(({ selector, classToRemove, classToAdd }) => {
        document.querySelectorAll(selector).forEach(element => {
          if (classToRemove) {
            classToRemove.split(' ').forEach(className => element.classList.remove(className));
          }
          if (classToAdd) {
            classToAdd.split(' ').forEach(className => element.classList.add(className));
          }
        });
      });
    }, 100);
  }

  document.addEventListener('click', async function (e) {
    const formTambahSiswa = document.getElementById('form-tambah-siswa');
    const judulForm = document.getElementById('judul_form');

    if (e.target.closest('#tambah-siswa')) {
      window.siswa.saveMode = 'add';
      judulForm.innerHTML = 'Formulir Data Siswa';
      const urlStore = formTambahSiswa.getAttribute('data-siswa-store');
      formTambahSiswa.setAttribute('action', urlStore);
      formTambahSiswa.querySelector('input[name="_method"]').value = 'POST';
      document.getElementById('section-wali').classList.add('d-none');
      console.log(`aksi ${formTambahSiswa.action}`);
    }

    if (e.target.closest('.edit-record')) {
      window.siswa.saveMode = 'edit';
      const editBtn = e.target.closest('.edit-record');
      const id = editBtn.getAttribute('data-id');
      const urlUpdate = formTambahSiswa.getAttribute('data-siswa-update').replace('ID', id);
      judulForm.innerHTML = 'Edit Data Siswa';

      try {
        const response = await fetch(`/siswa/edit/${id}`);
        const res = await response.json();

        if (res.status === 'success') {
          const data = res.data;
          const isLocked = res.is_locked;

          const inputSekolah = formTambahSiswa.querySelector('.input-sekolah');
          if (window.hasRole('Admin')) {
            inputSekolah.classList.add('d-none');
          }

          // 1. Set Action Form ke URL Update
          formTambahSiswa.setAttribute('action', urlUpdate);
          formTambahSiswa.querySelector('input[name="_method"]').value = 'PUT';

          // 2. Isi Data Siswa (Step 1)
          formTambahSiswa.querySelector('[name="nama_siswa"]').value = data.nama_siswa;
          formTambahSiswa.querySelector('[name="nik"]').value = data.nik;
          formTambahSiswa.querySelector('[name="jenis_kelamin"]').value = data.jenis_kelamin;
          formTambahSiswa.querySelector('[name="agama"]').value = data.agama;
          formTambahSiswa.querySelector('[name="tempat_lahir"]').value = data.tempat_lahir;
          formTambahSiswa.querySelector('[name="tgl_lahir"]').value = data.tgl_lahir;
          formTambahSiswa.querySelector('[name="alamat"]').value = data.alamat;
          formTambahSiswa.querySelector('[name="disabilitas"]').value = data.disabilitas;

          // 3. Isi Data Orang Tua (Step 2)
          formTambahSiswa.querySelector('[name="nama_ayah"]').value = data.nama_ayah;
          formTambahSiswa.querySelector('[name="nik_ayah"]').value = data.nik_ayah;
          formTambahSiswa.querySelector('[name="tahun_ayah"]').value = data.tahun_ayah;
          formTambahSiswa.querySelector('[name="pekerjaan_ayah"]').value = data.pekerjaan_ayah;
          formTambahSiswa.querySelector('[name="no_hp"]').value = data.no_hp;

          formTambahSiswa.querySelector('[name="nama_ibu"]').value = data.nama_ibu;
          formTambahSiswa.querySelector('[name="nik_ibu"]').value = data.nik_ibu;
          formTambahSiswa.querySelector('[name="tahun_ibu"]').value = data.tahun_ibu;
          formTambahSiswa.querySelector('[name="pekerjaan_ibu"]').value = data.pekerjaan_ibu;

          // 4. Logika Wali
          // Kita bandingkan jika nama_wali beda dengan ayah/ibu, maka set ke 'lainnya'
          if (data.nama_wali === data.nama_ayah) {
            formTambahSiswa.querySelector('#waliAyah').checked = true;
            document.getElementById('section-wali').classList.add('d-none');
          } else if (data.nama_wali === data.nama_ibu) {
            formTambahSiswa.querySelector('#waliIbu').checked = true;
            document.getElementById('section-wali').classList.add('d-none');
          } else {
            formTambahSiswa.querySelector('#waliLainnya').checked = true;
            document.getElementById('section-wali').classList.remove('d-none');
            // Isi data wali manual
            formTambahSiswa.querySelector('[name="nama_wali"]').value = data.nama_wali;
            formTambahSiswa.querySelector('[name="nik_wali"]').value = data.nik_wali;
            formTambahSiswa.querySelector('[name="tahun_wali"]').value = data.tahun_wali;
            formTambahSiswa.querySelector('[name="pekerjaan_wali"]').value = data.pekerjaan_wali;
          }

          // 5. Isi Data Registrasi (Step 3)
          if (data.registrasi_siswa) {
            formTambahSiswa.querySelector('[name="nisn"]').value = data.nisn;
            formTambahSiswa.querySelector('[name="nis"]').value = data.registrasi_siswa[0].nis;
            formTambahSiswa.querySelector('[name="jenis_pendaftaran"]').value =
              data.registrasi_siswa[0].jenis_pendaftaran;
            formTambahSiswa.querySelector('[name="tingkat"]').value = data.registrasi_siswa[0].tingkat;
            formTambahSiswa.querySelector('[name="tanggal_diterima"]').value =
              data.registrasi_siswa[0].tanggal_diterima;

            // KETENTUAN: Lock tingkat jika sudah ada rombel
            const inputTingkat = formTambahSiswa.querySelector('[name="tingkat"]');
            const tglDiterima = formTambahSiswa.querySelector('[name="tanggal_diterima"]');
            if (isLocked) {
              inputTingkat.readOnly = true; // Lebih baik readonly agar value tetap terkirim
              inputTingkat.classList.add('bg-light');
              tglDiterima.readOnly = true; // Lebih baik readonly agar value tetap terkirim
              tglDiterima.classList.add('bg-light');
              // Opsional: beri info
              inputTingkat.setAttribute('title', 'Tingkat dikunci karena sudah masuk rombel');
            } else {
              inputTingkat.readOnly = false;
              inputTingkat.classList.remove('bg-light');
              tglDiterima.readOnly = false;
              tglDiterima.classList.remove('bg-light');
            }
          }

          // Tampilkan modal (Sesuaikan ID modal Anda)
          $('#modal-form-siswa').modal('show');
        }
      } catch (error) {
        console.error('Gagal mengambil data:', error);
        alert('Terjadi kesalahan saat mengambil data siswa.');
      }
    }

    if (e.target.closest('.update-status-btn')) {
      const btn = e.target.closest('.update-status-btn');
      const id = btn.getAttribute('data-id');
      const status = btn.getAttribute('data-status');
      const tgl = btn.getAttribute('data-tgl-keluar');

      document.getElementById('siswa_id_status').value = id;
      document.getElementById('status_registrasi').value = status;

      // Trigger event change untuk show/hide tgl keluar
      document.getElementById('status_registrasi').dispatchEvent(new Event('change'));

      if (tgl && tgl !== 'null') {
        document.getElementById('tanggal_keluar_status').value = tgl;
      }

      $('#modal-status-siswa').modal('show');
    }
  });

  document.getElementById('status_registrasi').addEventListener('change', function () {
    const containerTgl = document.getElementById('container-tgl-keluar');
    const containerAlasan = document.getElementById('container-alasan');
    if (this.value == 'mutasi' || 'keluar') {
      containerTgl.classList.remove('d-none');
      containerAlasan.classList.remove('d-none');
    } else {
      containerTgl.classList.add('d-none');
      containerAlasan.classList.add('d-none');
    }
  });

  // 3. Submit Form via Ajax
  document.getElementById('form-update-status').addEventListener('submit', async function (e) {
    e.preventDefault();
    const id = document.getElementById('siswa_id_status').value;
    const formData = new FormData(this);

    try {
      const response = await fetch(`/siswa/${id}/update-status`, {
        method: 'POST',
        body: formData,
        headers: {
          'X-CSRF-TOKEN': document.querySelector('input[name="_csrf"]').value // Jika tidak otomatis
        }
      });
      const res = await response.json();

      if (res.status === 'success') {
        $('#modal-status-siswa').modal('hide');
        location.reload(); // Atau refresh datatable Anda
      }
    } catch (error) {
      alert('Gagal mengupdate status');
    }
  });
});

//--------------------------------------------------
//import data siswa
//--------------------------------------------------
document.addEventListener('DOMContentLoaded', function () {
  const btnProsesImport = document.getElementById('btn-proses-import');
  const formImport = document.getElementById('form-import-siswa');
  const fileInput = document.getElementById('file-excel-input');
  const importProgress = document.getElementById('import-progress');
  const errorReport = document.getElementById('import-error-report');
  const errorReportBody = document.getElementById('error-report-body');
  const errorCountBadge = document.getElementById('error-count-badge');
  const successReport = document.getElementById('import-success-report');
  const successMessage = document.getElementById('import-success-message');
  const modalImport = document.getElementById('modal-import-siswa');

  if (!btnProsesImport) return;

  // ── Reset state saat modal dibuka ────────────────────────────────────
  modalImport?.addEventListener('show.bs.modal', function () {
    resetImportState();
  });

  // ── Tombol Proses Import ─────────────────────────────────────────────
  btnProsesImport.addEventListener('click', async function () {
    // Validasi file dipilih
    if (!fileInput?.files?.length) {
      Swal.fire({
        icon: 'warning',
        title: 'File Belum Dipilih',
        text: 'Silakan pilih file Excel terlebih dahulu.',
        customClass: { confirmButton: 'btn btn-primary' }
      });
      return;
    }

    // Validasi sekolah untuk admin
    const sekolahSelect = document.getElementById('import-sekolah-id');
    if (sekolahSelect && !sekolahSelect.value) {
      Swal.fire({
        icon: 'warning',
        title: 'Sekolah Belum Dipilih',
        text: 'Silakan pilih sekolah terlebih dahulu.',
        customClass: { confirmButton: 'btn btn-primary' }
      });
      return;
    }

    // Konfirmasi sebelum proses
    const confirm = await Swal.fire({
      icon: 'question',
      title: 'Proses Import?',
      text: 'Pastikan data di file Excel sudah benar sebelum diproses.',
      showCancelButton: true,
      confirmButtonText: 'Ya, Proses!',
      cancelButtonText: 'Batal',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-outline-secondary'
      },
      buttonsStyling: false
    });

    if (!confirm.isConfirmed) return;

    // ── Tampilkan loading ────────────────────────────────────────────
    resetImportState();
    importProgress?.classList.remove('d-none');
    btnProsesImport.disabled = true;
    btnProsesImport.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memproses...';

    const formData = new FormData(formImport);

    try {
      const response = await fetch('/siswa/import', {
        method: 'POST',
        body: formData,
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          Accept: 'application/json'
        }
      });

      const res = await response.json();

      importProgress?.classList.add('d-none');

      if (response.ok && res.status === 'success') {
        // ── Berhasil ─────────────────────────────────────────────
        successMessage.innerHTML = `
                    <strong>Import Berhasil!</strong>
                    ${res.berhasil} data siswa berhasil ditambahkan ke database.
                `;
        successReport?.classList.remove('d-none');

        // Reload DataTable
        if (window.siswa?.dtSiswa) {
          window.siswa.dtSiswa.ajax.reload(null, false);
        }

        // Reset form
        formImport?.reset();
      } else if (response.status === 422 && res.errors) {
        // ── Ada error validasi — tampilkan report ─────────────────
        tampilkanErrorReport(res.errors, res.total_error);
      } else {
        throw new Error(res.message || 'Terjadi kesalahan sistem.');
      }
    } catch (error) {
      importProgress?.classList.add('d-none');
      Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: error.message,
        customClass: { confirmButton: 'btn btn-primary' }
      });
    } finally {
      btnProsesImport.disabled = false;
      btnProsesImport.innerHTML = '<i class="ri-upload-line me-1"></i> Proses Import';
    }
  });

  // ── Fungsi tampilkan error report ────────────────────────────────────
  function tampilkanErrorReport(errors, totalError) {
    errorCountBadge.textContent = totalError + ' error';

    errorReportBody.innerHTML = errors
      .map(
        err => `
            <tr>
                <td class="text-center fw-semibold text-danger">${err.baris}</td>
                <td>${err.kolom}</td>
                <td class="text-truncate" style="max-width:150px;" title="${err.nilai}">${err.nilai}</td>
                <td>${err.pesan}</td>
            </tr>
        `
      )
      .join('');

    errorReport?.classList.remove('d-none');

    // Scroll ke error report
    errorReport?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  // ── Reset state modal ────────────────────────────────────────────────
  function resetImportState() {
    importProgress?.classList.add('d-none');
    errorReport?.classList.add('d-none');
    successReport?.classList.add('d-none');
    if (errorReportBody) errorReportBody.innerHTML = '';
  }
});
