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
  const tabelsemester = document.getElementById('tabel_semester');
  const offcanvasElement = document.getElementById('offcanvas_semester');

  let saveMode = 'add';
  let globalId = null;

  // Ambil isAdmin dari data-attribute tabel
  const isAdmin = window.hasRole('admin');

  // 2. Inisialisasi DataTable
  if (tabelsemester) {
    window.dtsemester = new DataTable(tabelsemester, {
      processing: true,
      serverSide: false,
      // scrollY: 500,
      // deferRender: true,
      // scroller: true,
      ajax: {
        url: '/semester/table',
        dataSrc: ''
      },
      columns: [
        { data: 'id_semester' },
        { data: 'nama_semester' },
        { data: 'tahun_pelajaran' },
        { data: 'is_active' },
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
          // Actions
          targets: -1,
          title: 'Actions',
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return (
              '<div class="d-flex align-items-center gap-4">' +
              `<button class="btn btn-icon btn-text-secondary btn-sm rounded-pill edit-data" data-id="${full['id']}" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_semester"><i class="icon-base ri ri-edit-box-line icon-22px"></i></button>` +
              '</div>'
            );
          }
        }
      ],
      layout: {
        topStart: {
          rowClass: 'row mx-3 mt-4 d-flex flex-row flex-nowrap justify-content-between align-items-center',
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
              buttons: [
                {
                  text: '<i class="icon-base ri ri-add-line icon-sm me-0 me-sm-2"></i><span class="d-sm-inline-block">Tambah</span>',
                  className: 'tambah-semester btn btn-primary waves-effect waves-light',
                  attr: {
                    'data-bs-toggle': 'offcanvas',
                    'data-bs-target': '#offcanvas_semester'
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

  // 3. Form Validation
  let fv;
  const formSemester = document.getElementById('form_semester');
  if (formSemester) {
    fv = FormValidation.formValidation(formSemester, {
      fields: {
        semester: { validators: { notEmpty: { message: 'semester harus diisi' } } },
        tahun_pelajaran: {
          validators: {
            notEmpty: { message: 'tahun pelajaran harus diisi' },
            regexp: {
              // RegEx ini memastikan format: 4 angka / 4 angka (Contoh: 2024/2025)
              regexp: /^\d{4}\/\d{4}$/,
              message: 'Format harus YYYY/YYYY (contoh: 2024/2025)'
            }
          }
        },
        id_semester: { validators: { isNumber: { message: 'harus berupa angka' } } }
      },
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({ eleValidClass: '', rowSelector: '.mb-5' }),
        submitButton: new FormValidation.plugins.SubmitButton(),
        autoFocus: new FormValidation.plugins.AutoFocus()
      }
    }).on('core.form.valid', async function () {
      const formData = new FormData(formSemester);
      // Gunakan POST untuk simpan, dan POST dengan _method=PUT untuk update jika diperlukan
      const url = saveMode === 'add' ? '/semester/store' : `/semester/update/${globalId}`;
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
          formSemester.reset();
          fv.resetForm(true);
          window.dtsemester.ajax.reload(null, false);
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
              const container = formSemester.querySelector(`[data-field="${key}"][data-validator="${firstValidator}"]`);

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

  const tahunInput = document.getElementById('tahun_pelajaran');
  const semesterInput = document.getElementById('select_semester');
  const idSemesterInput = document.getElementById('id_semester');
  const namaSemesterInput = document.getElementById('nama_semester');
  const checkboxActive = document.getElementById('is_active');
  const labelStatus = document.getElementById('is_active_lable');

  checkboxActive.addEventListener('change', function () {
    if (this.checked) {
      labelStatus.innerText = 'Aktif';
    } else {
      labelStatus.innerText = 'Tidak Aktif';
    }
  });

  function generateSemesterData() {
    const tahunVal = tahunInput.value; // Contoh: "2025/2026"
    const semesterVal = semesterInput.value; // Contoh: "Genap"
    const semesterCode = semesterInput.options[semesterInput.selectedIndex]?.getAttribute('data-code');

    if (tahunVal && semesterVal) {
      // 1. Generate Nama Semester
      namaSemesterInput.value = `${tahunVal} ${semesterVal}`;

      // 2. Generate ID Semester
      // Ambil karakter ke-2 & 3 dari tahun pertama (25) dan tahun kedua (26)
      const parts = tahunVal.split('/');
      if (parts.length === 2) {
        const codeYear = parts[0].substring(2, 4) + parts[1].substring(2, 4);
        idSemesterInput.value = codeYear + semesterCode; // Hasil: 25262
      }
    } else {
      namaSemesterInput.value = '';
      idSemesterInput.value = '';
    }

    if (typeof fv !== 'undefined') {
      fv.revalidateField('tahun_pelajaran');
      fv.revalidateField('nama_semester');
      fv.revalidateField('id_semester');
    }
  }

  // Jalankan fungsi setiap kali dropdown berubah
  tahunInput.addEventListener('input', function (e) {
    let value = e.target.value.replace(/\D/g, ''); // Ambil hanya angka

    // Jika user mengetik tepat 4 angka (misal: 2024)
    if (value.length === 4) {
      let tahunMulai = parseInt(value);
      let tahunSelesai = tahunMulai + 1;

      // Set value menjadi format 2024/2025
      e.target.value = tahunMulai + '/' + tahunSelesai;
      generateSemesterData();
      fv.revalidateField('tahun_pelajaran');
    }
  });

  tahunInput.addEventListener('keydown', function (e) {
    if (e.key === 'Backspace' && this.value.length === 9) {
      // Jika user menekan backspace pada format lengkap, hapus semua agar tidak tanggung
      this.value = '';
      generateSemesterData();
      fv.revalidateField('tahun_pelajaran');
    }
  });

  tahunInput.addEventListener('blur', function () {
    generateSemesterData(); // Fungsi yang kita buat sebelumnya
  });

  semesterInput.addEventListener('change', generateSemesterData);

  // 4. Event Delegation
  document.addEventListener('click', async function (e) {
    const judulForm = document.getElementById('offcanvas_label');

    // Tombol Tambah (Pastikan tombol di card-header punya class atau ID ini)
    if (e.target.closest('.tambah-semester')) {
      saveMode = 'add';
      formSemester.reset();
      fv.resetForm(true);
      judulForm.innerHTML = 'Tambah semester Baru';
    }

    // Tombol Edit
    if (e.target.closest('.edit-data')) {
      saveMode = 'edit';
      document.getElementById('offcanvas_label').innerHTML = 'Edit Data Semester';
      fv.resetForm(); // Reset validasi tanpa menghapus data yang akan kita isi

      // 1. Dapatkan element <tr> terdekat dan datanya
      const tr = e.target.closest('tr');
      const data = window.dtsemester.row(tr).data();

      if (data) {
        globalId = data.id;
        // 2. Isi hidden ID
        document.getElementById('semester_id').value = data.id;

        // 3. Set Dropdown Tahun Pelajaran
        document.getElementById('tahun_pelajaran').value = data.tahun_pelajaran;

        // 4. Set Dropdown Semester (Ganjil/Genap)
        // Logika: Ambil kata terakhir dari "2024/2025 Ganjil" -> "Ganjil"
        if (data.nama_semester) {
          const parts = data.nama_semester.split(' ');
          const tipeSemester = parts[parts.length - 1]; // Mengambil kata terakhir
          document.getElementById('select_semester').value = tipeSemester;
        }

        // 5. Isi field readonly (Otomatis terisi agar user bisa melihat)
        document.getElementById('id_semester').value = data.id_semester || '';
        document.getElementById('nama_semester').value = data.nama_semester || '';

        // 6. Handle Toggle Checkbox is_active
        const checkboxActive = document.getElementById('is_active');
        const labelStatus = document.getElementById('is_active_lable');

        // Ubah ke boolean (Laravel biasanya kirim 1/0 atau true/false)
        const isActive = data.is_active == 1 || data.is_active == true;
        checkboxActive.checked = isActive;
        labelStatus.innerText = isActive ? 'Aktif' : 'Tidak Aktif';

        // 7. Revalidate fields agar tidak muncul merah-merah saat form terbuka
        // fv.revalidateField('tahun_pelajaran');
        fv.revalidateField('semester_tipe');

        // 8. Tampilkan offcanvas
        const offcanvasElement = document.getElementById('offcanvas_semester');
        const offcanvas = bootstrap.Offcanvas.getOrCreateInstance(offcanvasElement);
        offcanvas.show();
      } else {
        Swal.fire({ icon: 'error', title: 'Error', text: 'Data tidak ditemukan di tabel' });
      }
    }
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  // setTimeout(() => {
  //   const elementsToModify = [
  //     { selector: '.dt-buttons .btn', classToRemove: 'btn-secondary' },
  //     { selector: '.dt-length .form-select', classToAdd: 'ms-0' },
  //     { selector: '.dt-length', classToAdd: 'mb-md-5 mb-0' },
  //     {
  //       selector: '.dt-layout-end',
  //       classToRemove: 'justify-content-between',
  //       classToAdd: 'd-flex gap-md-4 justify-content-md-between justify-content-center gap-md-2 flex-wrap mt-0'
  //     },
  //     { selector: '.dt-layout-start', classToAdd: 'mt-md-0 mt-5' },
  //     {
  //       selector: '.dt-layout-start .dt-buttons',
  //       classToAdd: 'd-md-flex d-block gap-4 justify-content-center'
  //     },
  //     {
  //       selector: '.dt-layout-end .dt-buttons',
  //       classToAdd: 'd-md-flex d-block gap-4 mb-md-0 mb-5 justify-content-center'
  //     },
  //     { selector: '.dt-layout-table', classToRemove: 'row mt-2' },
  //     { selector: '.dt-layout-full', classToRemove: 'col-md col-12' }
  //     // { selector: '.dt-layout-full .table', classToAdd: 'table-responsive' }
  //   ];
  //   elementsToModify.forEach(({ selector, classToRemove, classToAdd }) => {
  //     document.querySelectorAll(selector).forEach(element => {
  //       if (classToRemove) {
  //         classToRemove.split(' ').forEach(className => element.classList.remove(className));
  //       }
  //       if (classToAdd) {
  //         classToAdd.split(' ').forEach(className => element.classList.add(className));
  //       }
  //     });
  //   });
  // }, 100);
});
