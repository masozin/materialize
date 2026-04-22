/**
 * File: resources/js/partials/form-siswa.js
 */

'use strict';

document.addEventListener('DOMContentLoaded', function () {
  const wizardValidation = document.querySelector('#wizard-validation');

  if (typeof wizardValidation !== undefined && wizardValidation !== null) {
    const formTambahSiswa = wizardValidation.querySelector('#form-tambah-siswa');
    const modalElement = document.getElementById('modal-form-siswa');

    // Steps
    const step1 = formTambahSiswa.querySelector('#data-siswa');
    const step2 = formTambahSiswa.querySelector('#data-orang-tua');
    const step3 = formTambahSiswa.querySelector('#registrasi-siswa');

    // Buttons
    const nextBtn = [].slice.call(formTambahSiswa.querySelectorAll('.btn-next'));
    const prevBtn = [].slice.call(formTambahSiswa.querySelectorAll('.btn-prev'));

    // Init BS Stepper
    const validationStepper = new Stepper(wizardValidation, {
      linear: true
    });

    // Init Flatpickr (Tanggal)
    const flatpickrDate = formTambahSiswa.querySelectorAll('.flatpickr-date');
    if (flatpickrDate.length) {
      flatpickrDate.forEach(e => {
        flatpickr(e, {
          dateFormat: 'Y-m-d',
          static: true
        });
      });
    }

    // Init Select2 (Dropdown) & Fix Validation trigger
    const select2 = $('.select2');
    if (select2.length) {
      select2.each(function () {
        var $this = $(this);
        $this.select2({
          placeholder: 'Pilih opsi',
          dropdownParent: $this.parent()
        });

        // Trigger re-validasi saat Select2 berubah
        $this.on('change', function () {
          const fieldName = $(this).attr('name');
          // Cek field ada di step mana untuk revalidate
          if (step1.contains(this)) FormValidation1.revalidateField(fieldName);
          if (step2.contains(this)) FormValidation2.revalidateField(fieldName);
          if (step3.contains(this)) FormValidation3.revalidateField(fieldName);
        });
      });
    }

    // --- STEP 1: DATA PRIBADI ---
    const FormValidation1 = FormValidation.formValidation(step1, {
      fields: {
        nama_siswa: {
          validators: { notEmpty: { message: 'Nama siswa wajib diisi' } }
        },
        nik: {
          validators: {
            notEmpty: { message: 'NIK wajib diisi' },
            stringLength: { min: 16, max: 16, message: 'NIK harus 16 digit' },
            digits: { message: 'NIK harus berupa angka' }
          }
        },
        jenis_kelamin: {
          validators: { notEmpty: { message: 'Pilih jenis kelamin' } }
        },
        tempat_lahir: {
          validators: { notEmpty: { message: 'Tempat lahir wajib diisi' } }
        },
        tgl_lahir: {
          validators: { notEmpty: { message: 'Tanggal lahir wajib diisi' } }
        },
        agama: {
          validators: { notEmpty: { message: 'Pilih agama' } }
        },
        alamat: {
          validators: { notEmpty: { message: 'Alamat wajib diisi' } }
        }
      },
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({
          eleValidClass: '',
          rowSelector: '.form-control-validation' // Menyesuaikan dengan grid bootstrap
        }),
        autoFocus: new FormValidation.plugins.AutoFocus(),
        submitButton: new FormValidation.plugins.SubmitButton()
      }
    }).on('core.form.valid', function () {
      validationStepper.next();
    });

    // --- STEP 2: ORANG TUA ---
    const FormValidation2 = FormValidation.formValidation(step2, {
      fields: {
        nama_ayah: {
          validators: { notEmpty: { message: 'Nama Ayah wajib diisi' } }
        },
        nama_ibu: {
          validators: { notEmpty: { message: 'Nama Ibu wajib diisi' } }
        },
        nik_ayah: {
          validators: {
            digits: { message: 'Hanya angka' },
            stringLength: { min: 16, max: 16, message: 'Harus 16 digit' }
          }
        },
        nik_ibu: {
          validators: {
            digits: { message: 'Hanya angka' },
            stringLength: { min: 16, max: 16, message: 'Harus 16 digit' }
          }
        },
        nik_wali: {
          validators: {
            digits: { message: 'Hanya angka' },
            stringLength: { min: 16, max: 16, message: 'Harus 16 digit' }
          }
        },
        tahun_ayah: {
          validators: {
            digits: { message: 'Hanya angka' },
            stringLength: { min: 4, max: 4, message: 'Harus 4 digit' }
          }
        },
        tahun_ibu: {
          validators: {
            digits: { message: 'Hanya angka' },
            stringLength: { min: 4, max: 4, message: 'Harus 4 digit' }
          }
        },
        tahun_wali: {
          validators: {
            digits: { message: 'Hanya angka' },
            stringLength: { min: 4, max: 4, message: 'Harus 4 digit' }
          }
        }
      },
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({
          eleValidClass: '',
          rowSelector: '.form-control-validation'
        }),
        autoFocus: new FormValidation.plugins.AutoFocus(),
        submitButton: new FormValidation.plugins.SubmitButton()
      }
    }).on('core.form.valid', function () {
      validationStepper.next();
    });

    // --- STEP 3: Registrasi
    const FormValidation3 = FormValidation.formValidation(step3, {
      fields: {
        // sekolah_id: {
        //   validators: { notEmpty: { message: 'Silakan pilih sekolah' } }
        // },
        nisn: {
          validators: {
            notEmpty: { message: 'NISN wajib diisi' },
            digits: { message: 'NISN harus berupa angka' },
            stringLength: { min: 10, max: 10, message: 'NISN harus 10 digit' }
          }
        },
        nis: {
          validators: { notEmpty: { message: 'NIS Sekolah wajib diisi' } }
        },
        jenis_pendaftaran: {
          validators: { notEmpty: { message: 'Pilih jenis pendaftaran' } }
        },
        tingkat: {
          validators: {
            notEmpty: { message: 'Tingkat/Kelas wajib diisi' }
          }
        },
        tanggal_diterima: {
          validators: { notEmpty: { message: 'Tanggal diterima wajib diisi' } }
        }
      },
      plugins: {
        trigger: new FormValidation.plugins.Trigger(),
        bootstrap5: new FormValidation.plugins.Bootstrap5({
          eleValidClass: '',
          rowSelector: '.form-control-validation'
        }),
        autoFocus: new FormValidation.plugins.AutoFocus(),
        submitButton: new FormValidation.plugins.SubmitButton()
      }
    });

    // fungsi helper untuk memetakan error ke step yang benar
    const fv = [FormValidation1, FormValidation2, FormValidation3];

    FormValidation3.on('core.form.valid', async function () {
      const formData = new FormData(formTambahSiswa);
      const submitBtn = formTambahSiswa.querySelector('button[type="submit"]');
      const originalText = submitBtn.innerHTML; 

      // Disable tombol biar gak double submit
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span>Menyimpan...';
      try {
        const response = await fetch(formTambahSiswa.action, {
          method: 'POST',
          body: formData,
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            Accept: 'application/json',
            'X-CSRF-TOKEN': formData.get('_token')
          }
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
          if (window.siswa.dtSiswa) {
            window.siswa.dtSiswa.ajax.reload(null);
          }
        } else if (response.status === 422) {
          // LOGIKA ERROR MAPPING
          const errors = res.errors;
          let errorList = Object.values(res.errors)
            .map(err => `<li>${err[0]}</li>`)
            .join('');

          Object.keys(errors).forEach(key => {
            // Cari validator mana yang memiliki field ini
            fv.forEach((v, index) => {
              if (v.fields[key]) {
                const firstValidator = Object.keys(v.fields[key].validators)[0];
                v.updateFieldStatus(key, 'Invalid', firstValidator);

                const container = formTambahSiswa.querySelector(
                  `[data-field="${key}"][data-validator="${firstValidator}"]`
                );

                if (container) {
                  container.innerText = errors[key][0]; // Isi dengan pesan dari Laravel
                  container.style.display = 'block'; // Pastikan terlihat
                }
                // Opsional: Pindah ke step tempat error berada
                validationStepper.to(index + 1);
              }
            });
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
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
      }
    });

    //---update wali--------------------------------------------------------------------
    const sectionWali = document.querySelector('#section-wali');
    const radioWali = formTambahSiswa.querySelectorAll('input[name="wali_status"]');
    const waliValidationConfig = {
      validators: {
        notEmpty: {
          message: 'Nama wali wajib diisi jika memilih opsi lainnya'
        }
      }
    };

    radioWali.forEach(radio => {
      radio.addEventListener('change', function () {
        if (this.value === 'lainnya') {
          sectionWali.classList.remove('d-none');
          FormValidation2.addField('nama_wali', waliValidationConfig);
        } else {
          sectionWali.classList.add('d-none');
          FormValidation2.removeField('nama_wali');
        }
      });
    });
    //---end update wali--------------------------------------------------------------------

    const modalFormSiswam = document.getElementById('modal-form-siswa');
    modalFormSiswam?.addEventListener('hide.bs.modal', function () {
      formTambahSiswa.reset();
      fv.forEach(instance => {
        if (instance) {
          instance.resetForm(true);
        }
      });
      if ($.fn.select2) {
        $('.select2').val(null).trigger('change');
      }
      // Agar saat modal dibuka lagi, user tidak berada di step terakhir
      if (typeof validationStepper !== 'undefined') {
        validationStepper.to(1);
      }

      document.getElementById('section-wali').classList.add('d-none');
    });

    // 4. Event Listener Tombol Next/Prev
    // --------------------------------------------------------------------
    nextBtn.forEach(item => {
      item.addEventListener('click', event => {
        switch (validationStepper._currentIndex) {
          case 0:
            FormValidation1.validate();
            break;
          case 1:
            FormValidation2.validate();
            break;
          case 2:
            FormValidation3.validate();
            break;
        }
      });
    });

    prevBtn.forEach(item => {
      item.addEventListener('click', event => {
        validationStepper.previous();
      });
    });
  }
});
