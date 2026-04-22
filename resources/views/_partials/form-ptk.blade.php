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
        </div>
      </div>
    </div>
  </div>
