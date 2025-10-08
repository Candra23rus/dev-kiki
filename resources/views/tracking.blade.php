@include('dashboard')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/tracking.css') }}">
<div class="container">
    <h2>Tracking Pengajuan</h2>
    <p>Masukkan kode pengajuan Anda untuk melihat status.</p>

    <!-- Form Tracking -->
    <form method="GET" action="{{ route('tracking.cari') }}">
        @csrf
        <input type="text" name="kode_pengajuan" placeholder="Masukkan kode pengajuan" required>
        <button type="submit">Cek</button>
    </form>

    <!-- Hasil Tracking -->
    @isset($pengajuan)
        @if($pengajuan)
            <div class="container">

    <!-- Progress Step -->
    <div class="progress-container">
        <div class="step active">
            <div class="circle">1</div>
            <span>PERMOHONAN LAYANAN</span>
        </div>
        <div class="step active">
            <div class="circle">2</div>
            <span>VERIFIKASI ULA</span>
        </div>
        <div class="step active">
            <div class="circle">3</div>
            <span>BERKAS LENGKAP</span>
        </div>
        <div class="step active">
            <div class="circle">4</div>
            <span>PROSES UNIT KERJA</span>
        </div>
        <div class="step">
            <div class="circle">5</div>
            <span>SELESAI</span>
        </div>
    </div>

    <!-- Detail Tracking -->
    <div class="tracking-box">
        <h3>Detail Tracking</h3>
        <table>
            <thead>
                <tr>
                    <th>Detail Tracking</th>
                    <th>Tanggal & Jam</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tracking as $row)
                <tr>
                    <td>{{ $row->status }}</td>
                    <td>{{ $row->tanggal }}</td>
                    <td>{{ $row->ket }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
        @else
            <p class="not-found">⚠️ Kode pengajuan tidak ditemukan.</p>
        @endif
    @endisset
    <a href="{{url('/')}}" class="kembali">Kembali Ke Beranda</a>
</div>
@include('footer')
</body>
</html>
