/**
 * Form Sekolah - Vanilla JS Version (with jQuery for Select2)
 */

'use strict';

let saveMode = 'add';
let globalId = null;
let fv; // FormValidation instance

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

        // Isi field biasa
        ['npsn', 'nama_sekolah', 'alamat_sekolah', 'kepala_sekolah', 'nip'].forEach(id => {
          const el = document.getElementById(id);
          if (el) el.value = data[id] || '';
        });

        // Isi field Select2/Dropdown
        if (data.jenjang) $('#jenjang').val(data.jenjang).trigger('change');

        if (data.province) {
          $('#province').val(data.province).trigger('change');
          await loadCascadeData(`/get-kabupaten/${data.province}`, 'regency', data.regency);
          if (data.regency) await loadCascadeData(`/get-kecamatan/${data.regency}`, 'district', data.district);
          if (data.district) await loadCascadeData(`/get-desa/${data.district}`, 'village', data.village);
        }

        if (fv) {
          fv.revalidateField('npsn');
          fv.revalidateField('nama_sekolah');
        }
      } catch (error) {
        Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal mengambil data' });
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
