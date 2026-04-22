<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>SKHU - {{ $skhu->siswa->nama_siswa }}</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Times New Roman', Times, serif;
      font-size: 11pt;
      color: #000;
      position: relative;
    }

    /* ── Watermark background ── */
    .watermark {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
      opacity: 0.07;
      font-size: 9pt;
      font-weight: bold;
      letter-spacing: 1px;
      word-spacing: 8px;
      line-height: 1.6;
      color: #003399;
      overflow: hidden;
      padding: 10px;
    }

    /* ── Border dekoratif atas bawah ── */
    .border-top-deko,
    .border-bottom-deko {
      width: 100%;
      height: 18px;
      background: repeating-linear-gradient(90deg,
          #8B0000 0px, #8B0000 4px,
          #FFD700 4px, #FFD700 8px,
          #003399 8px, #003399 12px,
          #FFD700 12px, #FFD700 16px);
    }

    .border-bottom-deko {
      margin-top: 10px;
    }

    /* ── Konten utama ── */
    .content {
      padding: 12px 30px 0 30px;
    }

    /* ── Header ── */
    .header {
      text-align: center;
      margin-bottom: 14px;
    }

    .header img.logo {
      width: 80px;
      height: 80px;
      object-fit: contain;
      margin-bottom: 6px;
    }

    .header h1 {
      font-size: 14pt;
      font-weight: bold;
      letter-spacing: 0.5px;
      margin-bottom: 2px;
    }

    .header h2 {
      font-size: 12pt;
      font-weight: bold;
      margin-bottom: 2px;
    }

    .header .nomor {
      font-size: 10pt;
      margin-bottom: 10px;
    }

    .header-line {
      border-bottom: 3px double #000;
      margin: 6px 0;
    }

    /* ── Pembuka ── */
    .pembuka {
      text-align: justify;
      margin-bottom: 10px;
      line-height: 1.5;
    }

    /* ── Identitas Siswa ── */
    table.identitas {
      margin: 0 0 10px 20px;
      border-collapse: collapse;
    }

    table.identitas td {
      padding: 2px 4px;
      vertical-align: top;
      font-size: 11pt;
    }

    table.identitas td:first-child {
      width: 180px;
    }

    table.identitas td:nth-child(2) {
      width: 10px;
    }

    /* ── Tabel Nilai ── */
    table.nilai {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 10px;
      font-size: 10.5pt;
    }

    table.nilai th,
    table.nilai td {
      border: 1px solid #000;
      padding: 4px 8px;
      vertical-align: middle;
    }

    table.nilai thead tr th {
      background-color: #f0f0f0;
      text-align: center;
      font-weight: bold;
    }

    table.nilai td.no {
      text-align: center;
      width: 35px;
    }

    table.nilai td.nilai-angka {
      text-align: center;
      width: 120px;
    }

    table.nilai tr.kelompok td {
      background-color: #e8e8e8;
      font-weight: bold;
      padding: 3px 8px;
    }

    table.nilai tr.rata-rata td {
      background-color: #f5f5f5;
      font-weight: bold;
    }

    table.nilai td.sub-mapel {
      padding-left: 24px;
    }

    /* ── Footer area ── */
    .footer-area {
      margin-top: 8px;
      position: relative;
    }

    .penutup {
      text-align: justify;
      margin-bottom: 12px;
      line-height: 1.5;
    }

    /* TTD dan Foto dalam satu row */
    .ttd-foto-row {
      display: table;
      width: 100%;
    }

    .ttd-kiri {
      display: table-cell;
      width: 60%;
      vertical-align: top;
    }

    .foto-kanan {
      display: table-cell;
      width: 40%;
      vertical-align: top;
      text-align: center;
    }

    .ttd-kota {
      margin-bottom: 4px;
    }

    .ttd-jabatan {
      margin-bottom: 60px;
    }

    .ttd-img {
      position: absolute;
      left: 0;
      top: 30px;
    }

    .ttd-img img {
      height: 65px;
    }

    .stempel-img {
      position: absolute;
      left: 80px;
      top: 20px;
    }

    .stempel-img img {
      height: 80px;
      opacity: 0.85;
    }

    .ttd-nama {
      font-weight: bold;
      text-decoration: underline;
      font-size: 11pt;
    }

    .ttd-nip {
      font-size: 10.5pt;
    }

    /* Kotak foto */
    .foto-box {
      border: 1px solid #000;
      width: 90px;
      height: 120px;
      margin: 0 auto 6px auto;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .foto-keterangan {
      font-size: 8.5pt;
      text-align: center;
      line-height: 1.4;
      color: #333;
    }
  </style>
</head>

<body>

  {{-- Watermark background --}}
  <div class="watermark">
    @php
      $teksWm = strtoupper('DINAS PENDIDIKAN DAN KEBUDAYAAN ');
      echo str_repeat($teksWm, 300);
    @endphp
  </div>

  {{-- Border atas --}}
  <div class="border-top-deko"></div>

  <div class="content">

    {{-- Header --}}
    <div class="header">
      @if ($logoKabupaten = $skhu->aset('logo_kabupaten'))
        <img class="logo" src="{{ $logoKabupaten }}">
      @endif
      <h1>SURAT KETERANGAN HASIL UJIAN SEKOLAH</h1>
      <h2>TAHUN PELAJARAN {{ $skhu->tahun_pelajaran }}</h2>
      @if ($skhu->nomor_surat)
        <div class="nomor">Nomor: {{ $skhu->nomor_surat }}</div>
      @endif
      <div class="header-line"></div>
    </div>

    {{-- Pembuka --}}
    <p class="pembuka">
      Yang bertanda tangan di bawah ini, Kepala {{ $skhu->nama_sekolah }}
      menerangkan bahwa:
    </p>

    {{-- Identitas Siswa --}}
    <table class="identitas">
      <tr>
        <td>Nama Siswa</td>
        <td>:</td>
        <td><strong>{{ strtoupper($skhu->siswa->nama_siswa) }}</strong></td>
      </tr>
      <tr>
        <td>Tempat, Tanggal lahir</td>
        <td>:</td>
        <td>{{ $skhu->siswa->tempat_lahir }}, {{ $skhu->siswa->tgl_lahir->translatedFormat('d F Y') }}</td>
      </tr>
      <tr>
        <td>Nama Orang Tua</td>
        <td>:</td>
        <td>{{ $skhu->siswa->nama_ayah }}</td>
      </tr>
      <tr>
        <td>NIS/NISN</td>
        <td>:</td>
        <td>{{ $skhu->nis }} / {{ $skhu->siswa->nisn }}</td>
      </tr>
      <tr>
        <td>Nomor Ujian Sekolah</td>
        <td>:</td>
        <td>{{ $skhu->nomor_ujian ?? '-' }}</td>
      </tr>
    </table>

    {{-- Narasi ujian --}}
    <p class="pembuka">
      Telah mengikuti Ujian Sekolah yang diselenggarakan oleh {{ $skhu->nama_sekolah }}
      @if ($skhu->tanggal_mulai_ujian && $skhu->tanggal_selesai_ujian)
        pada tanggal {{ $skhu->tanggal_mulai_ujian->translatedFormat('d') }}
        s.d {{ $skhu->tanggal_selesai_ujian->translatedFormat('d F Y') }}
      @endif
      dengan nilai murni Ujian Sekolah sebagai berikut:
    </p>

    {{-- Tabel Nilai --}}
    <table class="nilai">
      <thead>
        <tr>
          <th class="no">No</th>
          <th>Mata Pelajaran<br>(Kurikulum Merdeka)</th>
          <th class="nilai-angka">Nilai Murni<br>Ujian Sekolah</th>
        </tr>
      </thead>
      <tbody>
        @php $noUrut = 1; @endphp
        @foreach ($skhu->nilaiPerKelompok() as $namaKelompok => $mapels)
          <tr class="kelompok">
            <td colspan="3">{{ $namaKelompok }}</td>
          </tr>
          @foreach ($mapels as $item)
            <tr>
              <td class="no">{{ $noUrut++ }}</td>
              <td @if ($item->mapel->nama_mapel_sub) class="sub-mapel" @endif>
                {{ $item->mapel->nama_mapel }}
                @if ($item->mapel->nama_mapel_sub)
                  <br><span style="padding-left:16px;">{{ $item->mapel->nama_mapel_sub }}</span>
                @endif
              </td>
              <td class="nilai-angka">
                {{ $item->nilai > 0 ? number_format($item->nilai, 2) : '-' }}
              </td>
            </tr>
          @endforeach
        @endforeach
        <tr class="rata-rata">
          <td colspan="2" style="text-align:center;">Nilai Rata-rata</td>
          <td class="nilai-angka">{{ number_format($skhu->nilaiRataRata(), 2) }}</td>
        </tr>
      </tbody>
    </table>

    {{-- Penutup --}}
    <p class="penutup">
      Demikian surat keterangan ini dibuat, untuk dapat dipergunakan sebagaimana mestinya.
    </p>

    {{-- TTD + Foto --}}
    <div class="ttd-foto-row">
      <div class="ttd-kiri" style="position:relative;">
        <p class="ttd-kota">
          {{ $skhu->sekolah->detailTerbaru->alamat_sekolah ?? '' }},
          {{ $skhu->tanggal_terbit ? $skhu->tanggal_terbit->translatedFormat('d F Y') : '' }}
        </p>
        <p class="ttd-jabatan">Kepala Sekolah</p>

        @if ($ttd = $skhu->aset('ttd_ks'))
          <div class="ttd-img"><img src="{{ $ttd }}"></div>
        @endif

        @if ($stempel = $skhu->aset('stempel'))
          <div class="stempel-img"><img src="{{ $stempel }}"></div>
        @endif

        <p class="ttd-nama">{{ $skhu->kepala_sekolah }}</p>
        <p class="ttd-nip">NIP. {{ $skhu->nip_ks }}</p>
      </div>

      <div class="foto-kanan">
        <div class="foto-box"></div>
        <div class="foto-keterangan">
          pasfoto<br>
          3 cm x 4 cm<br>
          hitam putih atau berwarna<br>
          cap tiga jari tengah<br>
          Tangan kiri
        </div>
      </div>
    </div>

  </div>

  {{-- Border bawah --}}
  <div class="border-bottom-deko"></div>

</body>

</html>
