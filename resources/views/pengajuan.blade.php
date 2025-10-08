@include('dashboard')
<link rel="stylesheet" type="text/css" href="{{asset('css/pengajuan.css')}}">
  <div class="timeline">
    <!-- garis progress -->
    <div class="progress-line" style="width: 33%;"></div>

    <div class="step active">
      <div class="circle">1</div>
      <p>Pilih Layanan</p>
    </div>
    <div class="step">
      <div class="circle">2</div>
      <p>Isi Data & Upload Persyaratan</p>
    </div>
    <div class="step">
      <div class="circle">3</div>
      <p>Selesai</p>
    </div>
  </div>
<div class="container">
    <div class="header">
        <span class="menu-icon">&#9776;</span>
        <span class="title">Silahkan Pilih Layanan</span>
    </div>

    <div class="content">
        <form action="{{route('submit-layanan')}}" method="POST">
          @csrf
            <!-- <label class="radio-item">
                <input type="radio" name="layanan" value="1">
                Penerbitan Kepmendagri tentang Pemberhentian dan Pengangkatan Bupati/Wakil Bupati atau Wali Kota/Wakil Wali Kota
            </label> -->
            <hr>
            <label class="radio-item">
                <input type="radio" name="layanan" value="2">
                Penerbitan Keputusan Gubernur tentang Peresmian Pengangkatan dan Pemberhentian Pimpinan/Anggota DPRD Kab/Kota
            </label>
            <hr>
            <!-- <label class="radio-item">
                <input type="radio" name="layanan" value="3">
                Penerbitan Kepmendagri tentang Pensiun Pokok Bupati/Wakil Bupati atau Wali Kota/Wakil Wali Kota
            </label> -->

            <div class="buttons">
                <button type="submit" class="btn btn-primary">LANJUTKAN</button>
                <button type="reset" class="btn btn-danger">BATAL</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
