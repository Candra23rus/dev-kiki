@include('dashboard')
<style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 700px;
            margin: 60px auto;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .container h2 {
            color: #28a745;
            margin-bottom: 20px;
        }
        .container p {
            font-size: 16px;
            color: #444;
        }
        .kode-box {
            margin: 20px auto;
            padding: 15px;
            border: 2px dashed #007bff;
            border-radius: 6px;
            font-size: 20px;
            font-weight: bold;
            color: #007bff;
            background: #f0f8ff;
            display: inline-block;
        }
        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 5px;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-dark {
            background: #333;
            color: #fff;
        }
        .btn-dark:hover {
            background: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>✅ Terima Kasih!</h2>
        <p>Pengajuan anda telah berhasil disimpan.</p>
        <p>Silahkan lakukan <strong>tracking pengajuan</strong> dengan menggunakan kode berikut:</p>

        <div class="kode-box">
            {{ $kode_pengajuan }}
        </div>

        <p>Masukkan kode ini di menu <strong>Tracking</strong> untuk melihat status pengajuan anda.</p>

        <a href="{{ url('/') }}" class="btn btn-dark">Kembali ke Beranda</a>
    </div>
    @include('footer')
</body>
</html>