@include('dashboard')
<link rel="stylesheet" type="text/css" href="{{asset('css/next.css')}}">

<div class="container mt-4">

    <!-- Judul -->
    <h2 class="mb-3">{{ $layanan->nama_layanan }}</h2>

    <!-- Timeline Step -->
    <div class="timeline-container">
        <div class="step completed">1<br><small>Pilih Layanan</small></div>
        <div class="line active"></div>
        <div class="step active">2<br><small>Isi Data & Upload Persyaratan</small></div>
        <div class="line"></div>
        <div class="step">3<br><small>Selesai</small></div>
    </div>
<div class="card mt-4">
  <!-- Header -->
  <div class="card-header bg-dark text-white d-flex align-items-center">
    <i class="fa fa-bars me-2"></i> Silahkan Isi Data
  </div>

  <!-- Body -->
  <div class="card-body">
    <h5 class="mb-4 text-center"><strong>DATA PERMOHONAN</strong></h5>

    <form action="{{ route('submit-data', $layanan->kode_pengajuan) }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="mb-3 row">
        <label for="kabupaten" class="col-sm-3 col-form-label">Kabupaten/Kota</label>
        <div class="col-sm-9">
          <select class="form-select" id="kabupaten" name="kabupaten">
            <option value="">-- Pilih --</option>
            <option value="Kota Mataram">Kota Mataram</option>
            <option value="Kota Bima">Kota Bima</option>
            <option value="Kabupaten Lombok Barat">Kabupaten Lombok Barat</option>
            <option value="Kabupaten Lombok Tengah">Kabupaten Lombok Tengah</option>
            <option value="Kabupaten Lombok Timur">Kabupaten Lombok Timur</option>
            <option value="Kabupaten Lombok Utara">Kabupaten Lombok Utara</option>
            <option value="Kabupaten Sumbawa">Kabupaten Sumbawa</option>
            <option value="Kabupaten Sumbawa Barat">Kabupaten Sumbawa Barat</option>
            <option value="Kabupaten Dompu">Kabupaten Dompu</option>
            <option value="Kabupaten Bima">Kabupaten Bima</option>
          </select>

        </div>
      </div>

      <div class="mb-3 row">
        <label for="jenis_usulan" class="col-sm-3 col-form-label">Jenis Usulan</label>
        <div class="col-sm-9">
          <select class="form-select" id="jenis_usulan" name="jenis">
            <option value="">Pilih</option>
            <option value="Pemberhentian">Pemberhentian</option>
            <option value="Pengangkatan">Pengangkatan</option>
          </select>
        </div>
      </div>
<div class="form-group mb-3" id="objekDprdGroup" style="display: none;">
  <label>Objek DPRD</label>
  <select name="objek" id="objek_dprd" class="form-select">
    <option value="">Pilih</option>
    <option value="Ketua DPRD">Ketua DPRD</option>
    <option value="Anggota DPRD">Anggota DPRD</option>
  </select>
</div>

<div class="form-group mb-3" id="penyebabGroup" style="display: none;">
  <label>Penyebab</label>
  <select name="penyebab" id="penyebab" class="form-control">
    <option value="">Pilih</option>
    <option value="berakhir">
        PEMBERHENTIAN ANGGOTA DPRD PROVINSI KARENA BERAKHIR MASA JABATAN
    </option>
    <option value="meninggal">
        PEMBERHENTIAN ANTARWAKTU ANGGOTA DPRD PROVINSI KARENA MENINGGAL DUNIA
    </option>
    <option value="mengundurkan">
        PEMBERHENTIAN ANTARWAKTU ANGGOTA DPRD PROVINSI KARENA MENGUNDURKAN DIRI
    </option>
    <option value="Pemberhentian Antarwaktu Anggota DPRD Provinsi karena diusulkan oleh partai politiknya">
        PEMBERHENTIAN ANTARWAKTU ANGGOTA DPRD PROVINSI KARENA DIUSULKAN OLEH PARTAI POLITIKNYA; DIBERHENTIKAN SEBAGAI ANGGOTA PARTAI POLITIK; ATAU PARTAI POLITIKNYA DIBUBARKAN
    </option>
    <option value="Pemberhentian Antarwaktu Anggota DPRD Provinsi karena dinyatakan bersalah">
        PEMBERHENTIAN ANTARWAKTU ANGGOTA DPRD PROVINSI KARENA DINYATAKAN TERBUKTI BERSALAH BERDASARKAN PUTUSAN PENGADILAN
    </option>
    <option value="Pemberhentian Antarwaktu Anggota DPRD Provinsi karena tidak dapat melaksanakan tugas">
        PEMBERHENTIAN ANTARWAKTU ANGGOTA DPRD PROVINSI KARENA TIDAK DAPAT MELAKSANAKAN TUGAS SECARA BERKELANJUTAN SELAMA 3 (TIGA) BULAN BERTURUT-TURUT TANPA ALASAN YANG SAH
    </option>
    <option value="Pemberhentian sementara Anggota dan/atau Pimpinan DPRD Provinsi">
        PEMBERHENTIAN SEMENTARA ANGGOTA DAN/ATAU PIMPINAN DPRD PROVINSI
    </option>
</select>
</div>
<!-- Upload Dokumen untuk Berakhir Masa Jabatan -->
<div id="dokumen-berakhir" class="dokumen-box" style="display:none;">
  <h6><strong>KELENGKAPAN ADMINISTRASI (BERAKHIR MASA JABATAN)</strong></h6>
  <ol>
    <li>SURAT KETERANGAN KEASLIAN DOKUMEN DARI BIRO PEMERINTAHAN KAB/KOTA
      <input type="file" name="dokumen1" />
    </li>
    <li>FOTOKOPI BERITA ACARA PENGUCAPAN SUMPAH/JANJI ANGGOTA DPRD KAB/KOTA
      <input type="file" name="dokumen2" />
    </li>
    <li>DAFTAR NAMA ANGGOTA DPRD KAB/KOTA YANG TERAKHIR, DISERTAI DAPIL DAN PARPOLNYA
      <input type="file" name="dokumen3" />
    </li>
    <li>FOTOKOPI KEPUTUSAN GUBERNUR TENTANG PERESMIAN PEMBERHENTIAN DAN PENGANGKATAN PENGGANTI ANTARWAKTU (PAW) ANGGOTA DPRD KAB/KOTA
      <input type="file" name="dokumen4" />
    </li>
    <li>SURAT WALIKOTA/BUPATI KEPADA GUBERNUR NTB
      <input type="file" name="dokumen5" />
    </li>
  </ol>
</div>

<!-- Upload Dokumen untuk Meninggal Dunia -->
<div id="dokumen-meninggal" class="dokumen-box" style="display:none;">
  <h6><strong>KELENGKAPAN ADMINISTRASI (MENINGGAL DUNIA)</strong></h6>
  <ol>
    <li>SURAT KETERANGAN KEASLIAN DOKUMEN DARI BIRO PEMERINTAHAN KAB/KOTA
      <input type="file" name="dokumen1"></li>
    <li>FOTOKOPI BERITA ACARA PENGUCAPAN SUMPAH/JANJI ANGGOTA DPRD KAB/KOTA YANG BERSANGKUTAN 
      <input type="file" name="dokumen2"></li>
    <li>AKTA KEMATIAN DARI PEJABAT BERWENANG
      <input type="file" name="dokumen3"></li>  
    <li>SURAT USULAN DARI PIMPINAN PARTAI POLITIK (TINGKAT KAB/KOTA) KEPADA PIMPINAN DPRD KAB/KOTA
      <input type="file" name="dokumen4"></li>  
    <li>SURAT PIMPINAN DPRD KAB/KOTA KEPADA GUBERNUR MELALUI BUPATI/WALI KOTA
      <input type="file" name="dokumen5"></li>  
    <li>SURAT BUPATI/WALI KOTA KEPADA GUBERNUR
      <input type="file" name="dokumen6"></li>    
  </ol>
</div>
<div id="dokumen-mengundurkan" class="dokumen-box" style="display:none;">
  <h6><strong>KELENGKAPAN ADMINISTRASI (MENGUNDURKAN DIRI)</strong></h6>
  <ol>
    <li>SURAT KETERANGAN KEASLIAN DOKUMEN DARI BIRO PEMERINTAHAN KAB/KOTA
      <input type="file" name="dokumen1"></li>
    <li>FOTOKOPI BERITA ACARA PENGUCAPAN SUMPAH/JANJI ANGGOTA DPRD KAB/KOTA YANG BERSANGKUTAN 
      <input type="file" name="dokumen2"></li>
    <li>SURAT PERNYATAAN PENGUNDURAN DIRI DI ATAS KERTAS BERMETERAI DISERTAI DENGAN ALASAN YANG JELAS
      <input type="file" name="dokumen3"></li>  
    <li>SURAT USULAN DARI PIMPINAN PARTAI POLITIK (TINGKAT KAB/KOTA) KEPADA PIMPINAN DPRD KAB/KOTA
      <input type="file" name="dokumen4"></li>  
    <li>SURAT PIMPINAN DPRD KAB/KOTA KEPADA GUBERNUR MELALUI BUPATI/WALI KOTA
      <input type="file" name="dokumen5"></li>  
    <li>SURAT BUPATI/WALI KOTA KEPADA GUBERNUR
      <input type="file" name="dokumen6"></li>    
  </ol>
</div>

<div id="dokumen-mengundurkan" class="dokumen-box" style="display:none;">
  <h6><strong>KELENGKAPAN ADMINISTRASI (MENGUNDURKAN DIRI)</strong></h6>
  <ol>
    <li>SURAT KETERANGAN KEASLIAN DOKUMEN DARI BIRO PEMERINTAHAN KAB/KOTA
      <input type="file" name="dokumen1"></li>
    <li>FOTOKOPI BERITA ACARA PENGUCAPAN SUMPAH/JANJI ANGGOTA DPRD KAB/KOTA YANG BERSANGKUTAN 
      <input type="file" name="dokumen2"></li>
    <li>SURAT PERNYATAAN PENGUNDURAN DIRI DI ATAS KERTAS BERMETERAI DISERTAI DENGAN ALASAN YANG JELAS
      <input type="file" name="dokumen3"></li>  
    <li>SURAT USULAN DARI PIMPINAN PARTAI POLITIK (TINGKAT KAB/KOTA) KEPADA PIMPINAN DPRD KAB/KOTA
      <input type="file" name="dokumen4"></li>  
    <li>SURAT PIMPINAN DPRD KAB/KOTA KEPADA GUBERNUR MELALUI BUPATI/WALI KOTA
      <input type="file" name="dokumen5"></li>  
    <li>SURAT BUPATI/WALI KOTA KEPADA GUBERNUR
      <input type="file" name="dokumen6"></li>    
  </ol>
</div>

      <div class="mt-4 text-center">
        <button type="submit" class="btn btn-dark me-2">LANJUTKAN</button>
        <button type="button" class="btn btn-danger">BATAL</button>
      </div>
    </form>
  </div>
</div>
</div>
@include('footer')
<script>
  const jenisUsulan = document.getElementById('jenis_usulan');
  const objekDprdGroup = document.getElementById('objekDprdGroup');
  const objekDprd = document.getElementById('objek_dprd');
  const penyebabGroup = document.getElementById('penyebabGroup');

  // Tampilkan Objek DPRD kalau Jenis Usulan dipilih
  jenisUsulan.addEventListener('change', function () {
    if (this.value !== "") {
      objekDprdGroup.style.display = "block";
    } else {
      objekDprdGroup.style.display = "none";
      penyebabGroup.style.display = "none";
    }
  });

  // Tampilkan Penyebab kalau Objek DPRD dipilih
  objekDprd.addEventListener('change', function () {
    if (this.value !== "") {
      penyebabGroup.style.display = "block";
    } else {
      penyebabGroup.style.display = "none";
    }
  });

  document.getElementById('penyebab').addEventListener('change', function() {
  // sembunyikan semua dulu
  document.querySelectorAll('.dokumen-box').forEach(div => div.style.display = 'none');

  // tampilkan sesuai pilihan
  if(this.value === "berakhir") {
    document.getElementById('dokumen-berakhir').style.display = 'block';
  } 
  else if(this.value === "meninggal") {
    document.getElementById('dokumen-meninggal').style.display = 'block';
  }
  else if(this.value === "mengundurkan") {
    // buatkan div untuk "mengundurkan" sama seperti di atas
  }
});
</script>