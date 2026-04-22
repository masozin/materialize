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

document.addEventListener('DOMContentLoaded', function () {
  const tabelRombel = document.getElementById('tabel_rombel');
  const formRombel = document.getElementById('form_rombel');
  const offcanvasElement = document.getElementById('offcanvas_rombel');
  const judulForm = document.getElementById('judul_form'); // Sesuaikan dengan ID di Blade

  let saveMode = 'add';
  let globalId = null;

  let dtAnggota = null;
  let dtTersedia = null;
  const modalAnggotaElement = document.getElementById('modal-anggota-rombel');
  const modalTambahElement = document.getElementById('modal-tambah-anggota');

  const isAdmin = window.hasRole('Admin');

  // 2. Inisialisasi DataTable
  if (tabelRombel) {
    window.dtRombel = new DataTable(tabelRombel, {
      processing: true,
      serverSide: false,
      scrollY: 300,
      deferRender: true,
      scroller: true,
      ajax: {
        url: '/rombel/tabel',
        dataSrc: 'data'
      },
      columns: [
        { data: null },
        { data: 'nama_rombel' },
        { data: 'tingkat' },
        { data: 'wali_kelas' },
        { data: 'semester', visible: false },
        { data: 'sekolah' },
        { data: null }
      ],
      columnDefs: [
        {
          targets: 0,
          orderable: false,
          searchable: false,
          data: null,
          defaultContent: ''
        },
        {
          target: 5,
          visible: window.isAdmin,
          searchable: true,
          orderable: false,
          render: function (data, type, full, meta) {
            return full.sekolah ? full.sekolah + ' (' + full.npsn + ')' : full.jenjang + ' (' + full.npsn + ')';
          }
        },
        {
          target: -3,
          visible: window.isAdmin
        },
        {
          // Actions
          targets: -1,
          title: 'Actions',
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            let buttons = '<div class="d-flex align-items-center gap-4">';

            // 1. Cek Izin Edit (diambil dari 'can_edit' di JSON Anda)
            if (full['can_edit']) {
              buttons += `<button class="btn btn-icon btn-text-secondary btn-sm rounded-pill edit-rombel btn-edit"
                            data-id="${full['id']}"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvas_rombel">
                            <i class="icon-base ri ri-edit-box-line icon-22px"></i>
                        </button>`;
              buttons += `<button class="btn btn-icon btn-text-secondary btn-sm rounded-pill anggota-rombel"
                            data-id="${full['id']}"
                            data-bs-toggle="modal"
                            data-bs-target="#modal-anggota-rombel">
                            <i class="icon-base ri ri-group-line icon-22px"></i>
                        </button>`;
            }

            // 2. Cek Izin Delete (diambil dari 'can_delete' di JSON Anda)
            if (full['can_delete']) {
              buttons += `<button class="btn btn-icon btn-text-secondary btn-sm rounded-pill hapus-rombel btn-hapus"
                            data-id="${full['id']}">
                            <i class="icon-base ri ri-delete-bin-7-line icon-22px"></i>
                        </button>`;
            }

            buttons += '</div>';

            // Jika user tidak punya izin keduanya, tampilkan teks strip atau biarkan kosong
            return buttons === '<div class="d-flex align-items-center gap-4"></div>'
              ? '<span class="text-muted">-</span>'
              : buttons;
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
          features: [{}]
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
        const api = this.api();

        // --- FITUR DROPDOWN FILTER SEKOLAH ---
        // sesuaikan index kolom sekolah
        const indexSekolah = 5;

        if (isAdmin) {
          const select = $(
            '<select class="form-select form-select-sm ms-sm-2 mt-2 mt-sm-0" style="width: 200px;"><option value="">Semua Sekolah</option></select>'
          )
            .appendTo('.dt-layout-end:eq(0)') // Masukkan ke area filter kanan atas
            .on('change', function () {
              const val = $.fn.dataTable.util.escapeRegex($(this).val());
              api
                .column(indexSekolah)
                .search(val ? '^' + val + '$' : '', true, false)
                .draw();
            });

          // Isi dropdown dengan data unik dari kolom sekolah
          api
            .column(indexSekolah, { page: 'all' })
            .render('display')
            .unique()
            .sort()
            .each(function (d) {
              if (d) {
                const cleanText = d.replace(/<[^>]*>?/gm, '').trim();
                select.append(`<option value="${cleanText}">${cleanText}</option>`);
              }
            });
        }
        // Remove btn-secondary from export buttons
        document.querySelectorAll('.dt-buttons .btn').forEach(btn => {
          btn.classList.remove('btn-secondary');
        });
      }
    });

    if (window.dtRombel) {
      window.dtRombel.on('draw.dt', function () {
        let info = window.dtRombel.page.info();
        window.dtRombel
          .column(0, { search: 'applied', order: 'applied' })
          .nodes()
          .each(function (cell, i) {
            cell.innerHTML = i + 1 + info.start;
          });
      });
    }
  }

  // 3. Form Validation
  let fv;
  if (formRombel) {
    fv = FormValidation.formValidation(formRombel, {
      fields: {
        nama_rombel: { validators: { notEmpty: { message: 'Nama harus diisi' } } },
        tingkat: { validators: { notEmpty: { message: 'Pilih tingkat' } } }
      },
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({ eleValidClass: '', rowSelector: '.mb-5' }),
        submitButton: new FormValidation.plugins.SubmitButton(),
        autoFocus: new FormValidation.plugins.AutoFocus()
      }
    }).on('core.form.valid', async function () {
      const formData = new FormData(formRombel);
      // Gunakan POST untuk simpan, dan POST dengan _method=PUT untuk update jika diperlukan
      const url = saveMode === 'add' ? '/rombel/store' : `/rombel/update/${globalId}`;
      const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
      const submitBtn = document.getElementById('submit');

      // UI Loading
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>';

      try {
        const response = await fetch(url, {
          method: 'POST',
          body: formData,
          headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' } // Tambahkan ini agar Laravel kirim JSON
        });

        const res = await response.json();

        if (response.ok) {
          Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message });
          bootstrap.Offcanvas.getInstance(offcanvasElement).hide();
          // Reset Form & Validasi
          formRombel.reset();
          fv.resetForm(true);
          window.dtRombel.ajax.reload(null, false);
        } else if (response.status === 422) {
          const errors = res.errors;
          let errorList = '';

          Object.keys(errors).forEach(key => {
            errorList += `<li>${errors[key][0]}</li>`;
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
              const container = formRombel.querySelector(`[data-field="${key}"][data-validator="${firstValidator}"]`);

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

  // 4. Event Delegation
  document.addEventListener('click', async function (e) {
    // Tombol Tambah (Pastikan tombol di card-header punya class atau ID ini)
    if (e.target.closest('#tambah_rombel')) {
      saveMode = 'add';
      formRombel.reset();
      fv.resetForm(true);
      judulForm.innerHTML = 'Tambah Rombel Baru';

      // Reset kondisi lock
      const selectTingkat = document.getElementById('tingkat');
      const infoLocked = document.getElementById('info_tingkat_locked');
      const containerTingkat = document.getElementById('container_tingkat');

      selectTingkat.disabled = false;
      containerTingkat.classList.remove('opacity-50');
      infoLocked.classList.add('d-none');
      fv.enableValidator('tingkat', 'notEmpty');
    }

    // Tombol Edit
    const editBtn = e.target.closest('.edit-rombel');
    if (editBtn) {
      saveMode = 'edit';
      judulForm.innerHTML = 'Edit Data Rombel';

      fv.resetForm(true);

      // 1. Dapatkan element <tr> terdekat dari tombol yang diklik
      const tr = e.target.closest('tr');

      // 2. Ambil data baris tersebut melalui instance DataTable
      const data = window.dtRombel.row(tr).data();

      console.log(data);

      if (data) {
        globalId = data.id; // Ambil ID dari objek data
        // Jika Admin, set value Select2/Select Sekolah
        if (isAdmin && data.sekolah_id) {
          $('#sekolah_id').val(data.sekolah_id).trigger('change');
        }

        document.getElementById('rombel_id').value = data.id;
        document.getElementById('nama_rombel').value = data.nama_rombel;
        document.getElementById('tingkat').value = data.tingkat;
        document.getElementById('wali_kelas').value = data.ptk_id;

        // ── Handle is_locked ────────────────────────────────────────
        const selectTingkat = document.getElementById('tingkat');
        const infoLocked = document.getElementById('info_tingkat_locked');
        const containerTingkat = document.getElementById('container_tingkat');

        if (data.is_locked) {
          // Rombel sudah ada anggota — kunci tingkat
          selectTingkat.value = data.tingkat;
          selectTingkat.disabled = true;
          containerTingkat.classList.add('opacity-50');
          infoLocked.classList.remove('d-none');

          // Hapus validasi tingkat agar form tetap bisa submit
          fv.disableValidator('tingkat', 'notEmpty');
        } else {
          // Rombel belum ada anggota — tingkat bebas diubah
          selectTingkat.disabled = false;
          selectTingkat.value = data.tingkat;
          containerTingkat.classList.remove('opacity-50');
          infoLocked.classList.add('d-none');

          // Pastikan validasi tingkat aktif kembali
          fv.enableValidator('tingkat', 'notEmpty');
        }
        // ── End handle is_locked ────────────────────────────────────
      } else {
        Swal.fire({ icon: 'error', title: 'Error', text: 'Data tidak ditemukan di tabel' });
      }
    }

    // Tombol Hapus
    const hapusBtn = e.target.closest('.hapus-rombel');
    if (hapusBtn) {
      const id = hapusBtn.dataset.id;

      Swal.fire({
        title: 'Hapus data ini?',
        text: 'Data Rombel akan dihapus secara permanen!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: {
          confirmButton: 'btn btn-danger me-3',
          cancelButton: 'btn btn-outline-secondary'
        },
        buttonsStyling: false,
        showLoaderOnConfirm: true,
        // Menggunakan preConfirm untuk proses AJAX sebelum modal ditutup
        preConfirm: async () => {
          try {
            const response = await fetch(`/rombel/delete/${id}`, {
              method: 'DELETE',
              headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                Accept: 'application/json'
              }
            });

            const res = await response.json();

            if (!response.ok) {
              // Jika error 422 (Ada siswa)
              if (response.status === 422 && res.jumlah_siswa) {
                throw new Error(
                  `Rombel "${res.nama_rombel}" tidak bisa dihapus karena memiliki ${res.jumlah_siswa} siswa.`
                );
              }
              // Jika error 403 atau lainnya
              throw new Error(res.message || 'Gagal menghapus data');
            }

            return res;
          } catch (error) {
            // Tampilkan pesan error spesifik di dalam modal SweetAlert
            Swal.showValidationMessage(`${error.message}`);
          }
        },
        allowOutsideClick: () => !Swal.isLoading()
      }).then(result => {
        if (result.isConfirmed) {
          // Jika kita sampai di sini, artinya preConfirm berhasil (response.ok)
          Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: result.value.message || 'Data telah dihapus.',
            customClass: { confirmButton: 'btn btn-primary' }
          });

          // Reload Table
          if (window.dtRombel) {
            window.dtRombel.ajax.reload(null, false);
          }
        }
      });
    }

    // --- TOMBOL: LIHAT ANGGOTA ROMBEL ---
    const anggotaBtn = e.target.closest('.anggota-rombel');
    if (anggotaBtn) {
      const tr = anggotaBtn.closest('tr');
      const data = window.dtRombel.row(tr).data();
      globalId = data.id; // Set rombel_id aktif

      document.getElementById('judul-modal-anggota').innerText = `Data Siswa ${data.nama_rombel}`;

      initTabelAnggota(globalId);
    }

    // --- TOMBOL: BUKA MODAL TAMBAH ANGGOTA (DARI MODAL DAFTAR) ---
    if (e.target.closest('#btn-buka-tambah-anggota')) {
      // Tutup modal lama, buka modal baru (Bootstrap 5 way)
      bootstrap.Modal.getInstance(modalAnggotaElement).hide();
      const modalTambah = new bootstrap.Modal(modalTambahElement);
      modalTambah.show();

      initTabelSiswaTersedia(globalId);
    }

    // --- TOMBOL: SIMPAN ANGGOTA (BULK) ---
    if (e.target.closest('#btn-simpan-anggota')) {
      const selectedSiswa = Array.from(document.querySelectorAll('.check-siswa:checked')).map(el => el.value);

      if (selectedSiswa.length === 0) {
        Swal.fire({ icon: 'warning', title: 'Pilih Siswa', text: 'Silahkan pilih minimal satu siswa.' });
        return;
      }

      const submitBtn = e.target.closest('#btn-simpan-anggota');
      submitBtn.disabled = true;

      try {
        const response = await fetch('/anggota-rombel/store', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            Accept: 'application/json'
          },
          body: JSON.stringify({ rombel_id: globalId, siswa_ids: selectedSiswa })
        });

        const res = await response.json();
        if (response.ok) {
          Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message });
          bootstrap.Modal.getInstance(modalTambahElement).hide();
          // Kembali ke modal daftar anggota
          new bootstrap.Modal(modalAnggotaElement).show();
          initTabelAnggota(globalId);
        }
      } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal menambahkan siswa.' });
      } finally {
        submitBtn.disabled = false;
      }
    }

    // --- TOMBOL: HAPUS ANGGOTA (KELUARKAN DARI KELAS) ---
    const hapusAnggotaBtn = e.target.closest('.btn-hapus-anggota');
    if (hapusAnggotaBtn) {
      const idAnggota = hapusAnggotaBtn.dataset.id;

      Swal.fire({
        title: 'Keluarkan Siswa?',
        text: 'Siswa akan dikeluarkan dari rombel ini!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Keluarkan!',
        customClass: { confirmButton: 'btn btn-danger me-3', cancelButton: 'btn btn-outline-secondary' }
      }).then(async result => {
        if (result.isConfirmed) {
          const resp = await fetch(`/anggota-rombel/destroy/${idAnggota}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
          });
          if (resp.ok) {
            Swal.fire('Terhapus!', 'Siswa berhasil dikeluarkan.', 'success');
            initTabelAnggota(globalId);
          }
        }
      });
    }
  });

  // --- FUNGSI: TABEL ANGGOTA YANG SUDAH TERDAFTAR ---
  function initTabelAnggota(rombelId) {
    if (dtAnggota) dtAnggota.destroy();

    dtAnggota = new DataTable('#tabel_anggota_rombel', {
      processing: true,
      ajax: {
        url: `/anggota-rombel/list/${rombelId}`,
        dataSrc: 'anggota'
      },
      columns: [
        { data: null, render: (d, t, r, meta) => meta.row + 1 },
        { data: 'siswa', render: d => `${d.nisn || '-'} / ${d.nis || '-'}` },
        { data: 'siswa.nama_siswa' },
        { data: 'siswa.jenis_kelamin' },
        {
          data: 'id',
          render: data =>
            `<button class="btn btn-sm btn-icon btn-text-secondary btn-hapus-anggota rounded-pill" data-id="${data}"><i class="icon-base ri ri-delete-bin-line icon-18px"></i></button>`
        }
      ],
      layout: {
        topStart: {
          features: [{}]
        },
        topEnd: {
          features: [{}]
        },
        bottomStart: {
          rowClass: 'row mx-3 justify-content-between',
          features: [
            {
              info: {
                text: '_END_ dari _TOTAL_'
              }
            },
            {
              pageLength: {
                menu: [7, 10, 20, 50, 70, 100],
                text: '_MENU_'
              }
            }
          ]
        },
        bottomEnd: 'paging'
      }
    });
  }

  // --- FUNGSI: TABEL SISWA TERSEDIA (DENGAN CHECKBOX) ---
  function initTabelSiswaTersedia(rombelId) {
    if (dtTersedia) dtTersedia.destroy();

    dtTersedia = new DataTable('#tabel_siswa_tersedia', {
      processing: true,
      ajax: {
        url: `/anggota-rombel/tersedia/${rombelId}`,
        dataSrc: 'siswa_tersedia'
      },
      columns: [
        {
          data: 'id',
          orderable: false,
          render: data => `<input type="checkbox" class="form-check-input check-siswa" value="${data}">`
        },
        { data: null, render: d => d.nisn || d.nis || '-' },
        { data: 'nama_siswa' },
        { data: 'registrasi_terbaru.tingkat', render: d => `Tingkat ${d}` }
      ],
      order: [[2, 'asc']],
      layout: {
        topStart: {
          features: [{}]
        },
        topEnd: {
          features: [{}]
        },
        bottomStart: {
          rowClass: 'row mx-3 justify-content-between',
          features: [
            {
              info: {
                text: '_END_ dari _TOTAL_'
              }
            },
            {
              pageLength: {
                menu: [7, 10, 20, 50, 70, 100],
                text: '_MENU_'
              }
            }
          ]
        },
        bottomEnd: 'paging'
      }
    });

    // Handle Check All
    const checkAll = document.getElementById('check-all');
    if (checkAll) {
      checkAll.addEventListener('click', function () {
        document.querySelectorAll('.check-siswa').forEach(checkbox => {
          checkbox.checked = this.checked;
        });
      });
    }
  }

  const selectSekolah = document.getElementById('sekolah_id');
  const selectWali = document.getElementById('wali_kelas');
  const selectTingkat = document.getElementById('tingkat');
  const jenjangOperator = document.getElementById('jenjang_sekolah');

  // Event saat sekolah dipilih
  if (selectSekolah) {
    $(selectSekolah).on('change', function () {
      const selectedOption = this.options[this.selectedIndex];
      const jenjang = selectedOption.getAttribute('data-jenjang');
      updateTingkatOptions(jenjang);

      // Filter Wali Kelas juga
      filterGurus(this.value);
    });
  }

  const updateTingkatOptions = (jenjang, selectedValue = null) => {
    selectTingkat.innerHTML = '<option value="">Pilih tingkat</option>';
    let range = [];

    if (jenjang === 'sd') range = [1, 2, 3, 4, 5, 6];
    else if (jenjang === 'smp') range = [7, 8, 9];
    else if (jenjang === 'sma' || jenjang === 'smk') range = [10, 11, 12];

    range.forEach(num => {
      const option = new Option(num, num);
      if (selectedValue && num == selectedValue) option.selected = true;
      selectTingkat.add(option);
    });
  };

  if (jenjangOperator) {
    updateTingkatOptions(jenjangOperator.value);
  }

  // --- PERBAIKAN FILTER GURU ---
  const allWaliOptions = Array.from(selectWali.options);
  const filterGurus = selectedSekolahId => {
    selectWali.innerHTML = '';
    allWaliOptions.forEach(option => {
      const sekolahId = option.getAttribute('data-sekolah');
      if (option.value === '' || !selectedSekolahId || sekolahId === selectedSekolahId) {
        selectWali.appendChild(option.cloneNode(true));
      }
    });
  };

  const tabelAnggotaRombel = document.getElementById('tabel_anggota_rombel');
  const tabelSiswaTersedia = document.getElementById('tabel_siswa_tersedia');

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
});
