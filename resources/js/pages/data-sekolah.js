let dtSekolah;
let saveMode = 'add';
let globalId = null;
let fv;

document.addEventListener('DOMContentLoaded', function () {
  const tabelSekolah = document.getElementById('tabel-sekolah');
  const View = baseUrl + 'route.keview';
  if (tabelSekolah) {
    window.dtSekolah = new DataTable(tabelSekolah, {
      processing: true,
      serverSide: false,
      scrollY: 500,
      deferRender: true,
      scroller: true,
      // responsive: true,
      // fixedHeader: true,
      ajax: {
        url: '/tabel-sekolah', // Adjust the URL to your data source
        dataSrc: ''
      },
      columns: [
        { data: null }, // untuk nomor urut
        { data: 'nama_sekolah' },
        { data: 'jenjang' },
        { data: 'alamat_sekolah' },
        { data: 'kepala_sekolah' },
        { data: 'semester_id' },
        { data: null } // action
      ],
      // order: [[1, 'desc']],
      columnDefs: [
        {
          data: null,
          target: 0,
          render: function (data, type, row, meta) {
            // meta.row adalah indeks baris global, meta.settings._iDisplayStart adalah offset halaman
            return meta.row + 1;
          }
        },
        {
          target: 1,
          render: function (data, type, full, meta) {
            const sekolah = full['nama_sekolah'];
            const npsn = full['npsn'];
            const output = `
                  <div class="d-flex flex-column">
                    <span class="text-truncate h6 mb-0">${sekolah}</span>
                    <small class="text-truncate">${npsn}</small>
                  </div>`;
            return output;
          }
        },
        {
          // Actions
          targets: -1,
          title: 'Actions',
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            let btnAkun = '';

            if (full.has_operator_account) {
              // Jika sudah ada akun, tampilkan Reset Password
              btnAkun = `<button class="dropdown-item reset-password" data-id="${full.id}" data-type="sekolah" data-name="${full.nama_sekolah}">
                     <i class="icon-base ri ri-lock-password-line me-2"></i>Reset Password
                   </button>`;
            } else {
              // Jika belum ada, tampilkan Generate Akun
              btnAkun = `<button class="dropdown-item generate-akun" data-id="${full.id}" data-name="${full.nama_sekolah}">
                     <i class="icon-base ri ri-user-add-line me-2"></i>Generate
                   </button>`;
            }
            return (
              '<div class="d-flex align-items-center gap-4">' +
              `<button class="btn btn-icon btn-text-secondary btn-sm rounded-pill edit-data" data-id="${full['id']}" data-bs-toggle="modal" data-bs-target="#modal-form-sekolah"><i class="icon-base ri ri-edit-box-line icon-22px"></i></button>` +
              '<button class="btn btn-icon btn-text-secondary btn-sm rounded-pill dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="icon-base ri ri-more-2-line icon-22px"></i></button>' +
              '<div class="dropdown-menu dropdown-menu-end m-0">' +
              '<a href="#" class="dropdown-item">VIew</a>' +
              `<button class="dropdown-item hapus-sekolah" data-id="${full['id']}"><i class="icon-base ri ri-delete-bin-7-line me-2"></i>Hapus</button>` +
              `<button class="dropdown-item kelola-fitur" data-id="${full.id}" data-nama="${full.nama_sekolah}"> <i class="icon-base ri ri-settings-3-line me-2"></i>Kelola Fitur</button>` +
              btnAkun +
              '</div>' +
              '</div>'
            );
          }
        }
      ],
      layout: {
        topStart: {
          rowClass: 'row m-3 my-0',
          features: [
            {
              pageLength: {
                menu: [7, 10, 20, 50, 70, 100],
                text: '_MENU_'
              }
            },
            {
              search: {
                placeholder: 'Search',
                text: '_INPUT_'
              }
            }
          ]
        },
        topEnd: {
          features: [
            {
              buttons: [
                {
                  extend: 'collection',
                  className: 'btn btn-label-secondary dropdown-toggle',
                  text: '<i class="icon-base ri ri-upload-2-line me-2 icon-sm"></i>Export',
                  buttons: [
                    {
                      extend: 'excel',
                      text: '<i class="icon-base ti tabler-file-spreadsheet me-2"></i>Excel',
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
                      text: '<i class="icon-base ti tabler-file-code-2 me-2"></i>Pdf',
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
                },
                {
                  text: '<i class="icon-base ri ri-add-line icon-sm me-0 me-sm-2"></i><span class="d-none d-sm-inline-block">Tambah Sekolah</span>',
                  className: 'add-new btn btn-primary',
                  attr: {
                    'data-bs-toggle': 'modal',
                    'data-bs-target': '#modal-form-sekolah'
                  }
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
                text: '_END_ dari _TOTAL_ data'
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
      initComplete: function () {
        // Remove btn-secondary from export buttons
        document.querySelectorAll('.dt-buttons .btn').forEach(btn => {
          btn.classList.remove('btn-secondary');
        });
      }
    });
  }

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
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
      { selector: '.dt-layout-full', classToRemove: 'col-md col-12' }
      // { selector: '.dt-layout-full .table', classToAdd: 'table-responsive' }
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

  // Gunakan event delegation pada document
  document.addEventListener('click', async function (e) {
    const generateBtn = e.target.closest('.generate-akun');
    if (generateBtn) {
      const id = generateBtn.dataset.id;
      const namaSekolah = generateBtn.dataset.name;

      Swal.fire({
        title: `Generate Akun`,
        html: `Apakah anda akan membuatkan akun untuk sekolah <b>${namaSekolah}</b>?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, buat akun',
        cancelButtonText: 'Batal',
        customClass: {
          confirmButton: 'btn btn-primary me-3',
          cancelButton: 'btn btn-outline-secondary'
        },
        buttonsStyling: false,
        showLoaderOnConfirm: true, // Menampilkan loading saat proses fetch
        preConfirm: async () => {
          try {
            const response = await fetch(`/sekolah/generateAkun/${id}`, {
              method: 'POST',
              headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                Accept: 'application/json'
              }
            });

            if (!response.ok) {
              const errorData = await response.json();
              throw new Error(errorData.message || 'Gagal membuat akun');
            }

            return await response.json();
          } catch (error) {
            Swal.showValidationMessage(`Request failed: ${error}`);
          }
        },
        allowOutsideClick: () => !Swal.isLoading()
      }).then(result => {
        if (result.isConfirmed) {
          const responseData = result.value.data;
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            html: `
                <p>${result.value.message}</p>
                <div class="text-center bg-white p-3 rounded border">
                    <p class="mb-1"><span class="fs-5">Username: </span><code>${responseData.username}</code></p>
                    <p class="mb-0"><span class="fs-5">Password: </span><code>${responseData.password}</code></p>
                </div>
                <small class="text-muted mt-2 d-block">Silakan berikan akun ini kepada operator sekolah.</small>
            `,
            customClass: { confirmButton: 'btn btn-success' }
          });

          // Reload DataTable agar status/tombol terupdate
          if ($.fn.DataTable.isDataTable('#tabel-sekolah')) {
            // Ganti dengan ID tabel anda
            $('#table-sekolah').DataTable().ajax.reload(null, false);
          }
        }
      });
    }

    const resetBtn = e.target.closest('.reset-password');
    if (resetBtn) {
      const id = resetBtn.dataset.id;
      const namaSekolah = resetBtn.dataset.name;

      Swal.fire({
        title: 'Reset Password?',
        html: `Password untuk <b>${namaSekolah}</b> akan dikembalikan ke default.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Reset!',
        cancelButtonText: 'Batal',
        customClass: {
          confirmButton: 'btn btn-danger me-3',
          cancelButton: 'btn btn-outline-secondary'
        },
        buttonsStyling: false,
        showLoaderOnConfirm: true,
        allowOutsideClick: () => !Swal.isLoading(),
        preConfirm: async () => {
          try {
            const response = await fetch(`/user/reset-password/${id}?type=sekolah`, {
              method: 'POST',
              headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                Accept: 'application/json'
              }
            });

            if (!response.ok) {
              const errorData = await response.json();
              throw new Error(errorData.message || 'Gagal mereset password');
            }

            return await response.json();
          } catch (error) {
            Swal.showValidationMessage(`Gagal: ${error.message}`);
          }
        }
      }).then(result => {
        if (result.isConfirmed) {
          const res = result.value;
          Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            html: `${res.message}<br>Password baru: <code>${res.data.password}</code>`,
            customClass: { confirmButton: 'btn btn-primary' }
          });
        }
      });
    }
  });
});

document.addEventListener('DOMContentLoaded', function () {
  const formSekolah = document.getElementById('form-sekolah');
  const modalElement = document.getElementById('modal-form-sekolah');
  const submitBtn = document.getElementById('submit');
  const judulForm = document.getElementById('judul_form');

  // --- 1. INISIALISASI SELECT2 (Tetap jQuery) ---
  const initSelect2 = () => {
    $('.select2').each(function () {
      const $this = $(this);
      $this.select2({
        placeholder: '-- pilih --',
        dropdownParent: $this.parent()
      });
    });
  };
  initSelect2();

  // --- 2. LOGIKA CASCADE ALAMAT (Vanilla JS) ---
  const handleCascade = async (url, targetId, nextIds = []) => {
    const targetDropdown = document.getElementById(targetId);

    // Reset dropdown target dan turunannya
    [targetId, ...nextIds].forEach(id => {
      const el = document.getElementById(id);
      if (el) {
        el.innerHTML = '<option value="">Pilih...</option>';
        $(el).val(null).trigger('change.select2'); // Reset tampilan Select2
      }
    });

    // Jika URL kosong (reset saja), berhenti di sini
    if (!url) return;

    try {
      const response = await fetch(url);
      const data = await response.json();

      data.forEach(item => {
        const opt = document.createElement('option');
        opt.value = item.id;
        opt.textContent = item.name;
        targetDropdown.appendChild(opt);
      });
      // 3. Beritahu Select2 bahwa ada data baru
      $(targetDropdown).trigger('change.select2');
    } catch (error) {
      console.error('Fetch error:', error);
    }
  };

  // Saat Provinsi Berubah
  $('#province').on('change', function () {
    const id = $(this).val();
    if (id) {
      handleCascade(`/get-kabupaten/${id}`, 'regency', ['district', 'village']);
    }
  });

  // Saat Kabupaten Berubah
  $('#regency').on('change', function () {
    const id = $(this).val();
    if (id) {
      handleCascade(`/get-kecamatan/${id}`, 'district', ['village']);
    }
  });

  // Saat Kecamatan Berubah
  $('#district').on('change', function () {
    const id = $(this).val();
    if (id) {
      handleCascade(`/get-desa/${id}`, 'village');
    }
  });

  // --- 3. FORM VALIDATION & SUBMIT ---
  if (formSekolah) {
    fv = FormValidation.formValidation(formSekolah, {
      fields: {
        npsn: {
          validators: {
            notEmpty: { message: 'NPSN tidak boleh kosong' },
            stringLength: { min: 8, max: 8, message: 'NPSN harus 8 karakter' },
            regexp: { regexp: /^[0-9]+$/, message: 'NPSN hanya boleh angka' }
          }
        },
        nama_sekolah: { validators: { notEmpty: { message: 'Nama sekolah harus diisi' } } },
        jenjang: { validators: { notEmpty: { message: 'Pilih jenjang sekolah' } } },
        alamat_sekolah: { validators: { notEmpty: { message: 'Alamat lengkap harus diisi' } } },
        kepala_sekolah: { validators: { notEmpty: { message: 'Kepala sekolah harus diisi' } } },
        nip: {
          validators: {
            regexp: { regexp: /^[0-9]+$/, message: 'NIP hanya boleh angka' }
          }
        }
      },
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({
          eleValidClass: '',
          rowSelector: '.form-control-validation'
        }),
        submitButton: new FormValidation.plugins.SubmitButton(),
        autoFocus: new FormValidation.plugins.AutoFocus()
      }
    }).on('core.form.valid', async function () {
      const formData = new FormData(formSekolah);
      const targetUrl = saveMode === 'add' ? '/sekolah/store' : `/sekolah/update/${globalId}`;
      const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

      // UI Loading
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span>Menyimpan...';

      try {
        const response = await fetch(targetUrl, {
          method: 'POST',
          body: formData,
          headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' }
        });

        const res = await response.json();

        if (response.ok) {
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: res.message,
            customClass: { confirmButton: 'btn btn-success' }
          });
          $(modalElement).modal('hide');

          // Reload DataTable (Jika ada di halaman tersebut)
          if (window.dtSekolah) {
            window.dtSekolah.ajax.reload(null, saveMode === 'add');
          }
        } else if (response.status === 422) {
          const errors = res.errors;
          let errorList = Object.values(res.errors)
            .map(err => `<li>${err[0]}</li>`)
            .join('');

          Object.keys(errors).forEach(key => {
            // Periksa apakah field terdaftar di FormValidation
            if (fv.fields[key]) {
              // Ambil semua validator yang terdaftar untuk field ini (regexp, notEmpty, dll)
              const validators = Object.keys(fv.fields[key].validators);
              // Gunakan validator pertama yang tersedia sebagai target pesan
              const firstValidator = validators[0];

              // 1. Tandai field sebagai Invalid
              fv.updateFieldStatus(key, 'Invalid', firstValidator);

              // 2. Cari elemen pesan error yang dibuat oleh fv
              // fv biasanya membuat elemen dengan class .invalid-feedback atau di dalam container fv-plugins-message-container
              const container = formSekolah.querySelector(`[data-field="${key}"][data-validator="${firstValidator}"]`);

              if (container) {
                container.innerText = errors[key][0]; // Isi dengan pesan dari Laravel
                container.style.display = 'block'; // Pastikan terlihat
              }
            }
          });
          Swal.fire({
            icon: 'error',
            title: 'Gagal Validasi',
            html: `<ul style="text-align:left;">${errorList}</ul>`,
            customClass: { confirmButton: 'btn btn-primary' }
          });
        } else {
          throw new Error(res.message || 'Terjadi kesalahan sistem');
        }
      } catch (error) {
        Swal.fire({
          icon: 'error',
          title: 'Oops...',
          text: error.message,
          customClass: { confirmButton: 'btn btn-primary' }
        });
      } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Submit';
      }
    });
  }

  // --- 4. EVENT DELEGATION (Edit & Delete) ---
  document.addEventListener('click', async function (e) {
    // Tombol Tambah Baru
    if (e.target.closest('.add-new')) {
      saveMode = 'add';
      formSekolah.reset();
      judulForm.innerText = 'Tambah Data Sekolah';
      $('.select2').val(null).trigger('change');
    }

    // Tombol Edit
    const editBtn = e.target.closest('.edit-data');
    if (editBtn) {
      saveMode = 'edit';
      globalId = editBtn.dataset.id;
      judulForm.innerText = 'Edit Data Sekolah';

      Swal.showLoading();

      try {
        const response = await fetch(`/sekolah/edit/${globalId}`);
        const data = await response.json();
        Swal.close();

        // Isi field biasa (sudah ada)
        ['npsn', 'nama_sekolah', 'alamat_sekolah', 'kepala_sekolah', 'nip'].forEach(id => {
          const el = document.getElementById(id);
          if (el) el.value = data[id] || '';
        });

        if (data.jenjang) $('#jenjang').val(data.jenjang).trigger('change');

        if (data.province) {
          $('#province').val(data.province).trigger('change');
          await loadCascadeData(`/get-kabupaten/${data.province}`, 'regency', data.regency);
          if (data.regency) await loadCascadeData(`/get-kecamatan/${data.regency}`, 'district', data.district);
          if (data.district) await loadCascadeData(`/get-desa/${data.district}`, 'village', data.village);
        }

        // ── Update card fitur ────────────────────────────────────────────
        const cardFitur = document.getElementById('card-fitur-sekolah');
        if (cardFitur) {
          cardFitur.classList.remove('d-none'); // tampilkan card fitur

          // Set data-sekolah ke semua toggle
          cardFitur.querySelectorAll('.toggle-fitur').forEach(toggle => {
            toggle.dataset.sekolah = data.id;

            // Centang sesuai fitur yang aktif
            const kode = toggle.id.replace('fitur-', '');
            toggle.checked = data.fitur_aktif?.includes(kode) ?? false;
          });
        }
      } catch (error) {
        Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal mengambil data' });
      }
    }

    // ── Tombol Kelola Fitur ───────────────────────────────────────────────
    const kelolaFiturBtn = e.target.closest('.kelola-fitur');
    if (kelolaFiturBtn) {
      const sekolahId = kelolaFiturBtn.dataset.id;
      const namaSekolah = kelolaFiturBtn.dataset.nama;

      // Isi nama sekolah di header modal
      document.getElementById('nama-sekolah-fitur').textContent = namaSekolah;

      // Set sekolah_id ke semua toggle
      document.querySelectorAll('#modal-kelola-fitur .toggle-fitur').forEach(t => {
        t.dataset.sekolah = sekolahId;
        t.checked = false; // reset dulu
        t.disabled = true; // nonaktifkan sementara
      });

      // Buka modal
      const modalFitur = new bootstrap.Modal(document.getElementById('modal-kelola-fitur'));
      modalFitur.show();

      // Ambil fitur aktif sekolah dari server
      try {
        const res = await fetch(`/sekolah/fitur/${sekolahId}`, {
          headers: { Accept: 'application/json' }
        });
        const data = await res.json();

        // data.fitur_aktif = ['nilai', 'absensi', ...]
        document.querySelectorAll('#modal-kelola-fitur .toggle-fitur').forEach(t => {
          t.checked = data.fitur_aktif?.includes(t.dataset.kode) ?? false;
          t.disabled = false;
        });
      } catch (err) {
        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal memuat fitur sekolah.' });
      }
    }

    // Tombol Hapus
    const hapusBtn = e.target.closest('.hapus-sekolah');
    if (hapusBtn) {
      const id = hapusBtn.dataset.id;
      Swal.fire({
        title: 'Apakah anda yakin?',
        text: 'Data yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: {
          confirmButton: 'btn btn-primary me-3',
          cancelButton: 'btn btn-outline-secondary'
        },
        buttonsStyling: false
      }).then(async result => {
        if (result.isConfirmed) {
          try {
            const response = await fetch(`/sekolah/delete/${id}`, {
              method: 'DELETE',
              headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            });
            const res = await response.json();

            Swal.fire({
              icon: 'success',
              title: 'Terhapus!',
              text: res.message,
              customClass: { confirmButton: 'btn btn-success' }
            });

            if (window.dtSekolah) window.dtSekolah.ajax.reload(null, false);
          } catch (error) {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal menghapus data' });
          }
        }
      });
    }
  });

  // ── 3. Handler toggle fitur — event delegation ────────────────────────────
  // Tangani klik toggle di dalam modal fitur
  document.getElementById('modal-kelola-fitur')?.addEventListener('change', async function (e) {
    const toggle = e.target.closest('.toggle-fitur');
    if (!toggle) return;

    const sekolahId = toggle.dataset.sekolah;
    const fiturId = toggle.dataset.fitur;
    const aktif = toggle.checked;

    // Nonaktifkan toggle sementara agar tidak double klik
    toggle.disabled = true;

    try {
      const res = await fetch('/admin/fitur/toggle', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ sekolah_id: sekolahId, fitur_id: fiturId, aktif })
      });

      const data = await res.json();

      if (!res.ok) {
        // Rollback jika gagal
        toggle.checked = !aktif;
        Swal.fire({ icon: 'error', title: 'Gagal', text: data.message ?? 'Gagal memperbarui fitur.' });
      }
    } catch (err) {
      toggle.checked = !aktif; // rollback
      Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan jaringan.' });
    } finally {
      toggle.disabled = false;
    }
  });

  // ── 4. Reset saat modal ditutup ───────────────────────────────────────────
  document.getElementById('modal-kelola-fitur')?.addEventListener('hidden.bs.modal', function () {
    document.querySelectorAll('#modal-kelola-fitur .toggle-fitur').forEach(t => {
      t.checked = false;
      t.disabled = false;
      t.dataset.sekolah = '';
    });
    document.getElementById('nama-sekolah-fitur').textContent = '-';
  });

  // Helper untuk load data cascade saat Edit
  async function loadCascadeData(url, dropdownId, selectedValue) {
    const el = document.getElementById(dropdownId);
    const response = await fetch(url);
    const data = await response.json();

    el.innerHTML = '<option value="">Pilih...</option>';
    data.forEach(item => {
      const opt = document.createElement('option');
      opt.value = item.id;
      opt.textContent = item.name;
      if (item.id == selectedValue) opt.selected = true;
      el.appendChild(opt);
    });
    $(el).trigger('change');
  }

  // Reset Form saat Modal ditutup
  modalElement?.addEventListener('hide.bs.modal', function () {
    formSekolah.reset();
    if (fv) fv.resetForm(true);
    $('.select2').val(null).trigger('change');
  });
});
