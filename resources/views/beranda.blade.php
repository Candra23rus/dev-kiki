@include('dashboard')
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #FAFAFA;
      color: #333;
    }

    .container {
      padding: 20px;
    }

    .welcome {
      font-size: 20px;
      font-weight: bold;
      margin-bottom: 20px;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .card {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      text-align: center;
    }

    .card h2 {
      margin: 0;
      font-size: 28px;
      color: #009688;
    }

    .card p {
      margin: 5px 0 0;
      color: #666;
    }

    .quick-actions {
      margin-bottom: 30px;
    }

    .btn {
      display: inline-block;
      padding: 12px 20px;
      margin-right: 10px;
      margin-bottom: 10px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      color: #fff;
    }

    .btn-primary {
      background: #009688;
      padding: 6px 10px;
      color: #ffff;
      text-decoration: none;
    }

    .btn-warning {
      background: #FF9800;
    }

    .btn-secondary {
      background: #37474F;
    }

    /* Tabel Riwayat */
    .table-container {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .table-container h3 {
      margin-top: 0;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    table th, table td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }

    table th {
      background: #009688;
      color: #fff;
    }

    table tr:nth-child(even) {
      background: #f9f9f9;
    }
  </style>
</head>
<body>

  <div class="container">
    <!-- Welcome -->
    <div class="welcome">
      Selamat datang, <span style="color:#009688;">{{Auth::user()->name}}</span> 👋
    </div>

    <!-- Statistik -->
    <div class="cards">
      <div class="card">
        <h2>{{$total}}</h2>
        <p>Pengajuan Aktif</p>
      </div>
      <div class="card">
        <h2>{{$selesai}}</h2>
        <p>Pengajuan Selesai</p>
      </div>
      <div class="card">
        <h2>{{$ditolak}}</h2>
        <p>Pengajuan Ditolak</p>
      </div>
      <div class="card">
        <h2>{{$verifikasi}}</h2>
        <p>Proses Verifikasi</p>
      </div>
    </div>
    <!-- Riwayat Pengajuan -->
    <div class="table-container">
      <h3>Riwayat Pengajuan Anda</h3>
      <table>
        <thead>
          <tr>
            <th>Kode Pengajuan</th>
            <th>Kab/Kota</th>
            <th>Jenis</th>
            <th>Objek</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <!-- Contoh data statis -->
         @foreach($pengajuan as $item)
    <tr>
      <td>{{ $item->kode_pengajuan }}</td>
      <td>{{ $item->kab }}</td>
      <td>{{ $item->jenis_usulan }}</td>
      <td>{{ $item->objek }}</td>
      <td>{{ $item->status ?? 'Sedang Diproses' }}</td>
      @if($item->status=='Selesai')
      <td><a href="{{url('download')}}" class="btn-primary"> Download</a></td>
      @endif
    </tr>
  @endforeach
        </tbody>
      </table>
    </div>
  </div>

@include('footer')
