<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SIPAW</title>
    <link rel="stylesheet" type="text/css" href="{{asset('css/login.css')}}">
    <style>
      .hidden { display: none; }
    </style>
</head>
<body>
    <div class="login-wrapper">
    <div class="login-card">
        <div class="header">
            <div class="logos"><img src="{{asset('logo.png')}}" height="90rem"></div>
            <h2>Login Akun</h2>
        </div>

        @if($errors->any())
            <div class="error">
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-group">
                <label>Jenis Pemohon</label>
                <select id="opsi" name="jenis_pemohon" required>
                    <option value="">--Pilih--</option>
                    <option value="78">Bidang Pemerintahan Kab/Kota</option>
                    <option value="100">Admin Sipaw</option>
                </select>
            </div>

            <!-- Bidang Pemerintahan -->
            <div id="pemerintahanBox" class="hidden">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password">
                </div>
            </div>

            <!-- Admin Sipaw -->
            <div id="adminBox" class="hidden">
                <div class="form-group">
                    <label>NIP</label>
                    <input type="text" name="nip" value="{{ old('nip') }}">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password">
                </div>
            </div>

            <button type="submit" class="btn">Login</button>
        </form>
    </div>
    <div class="login-note"><h2>Semua Layanan Tidak Dipungut Biaya. GRATIS!!!</h2></div>
    </div>
     
    <script>
      const opsi = document.getElementById('opsi');
      const pemerintahanBox = document.getElementById('pemerintahanBox');
      const adminBox = document.getElementById('adminBox');

      opsi.addEventListener('change', function() {
    pemerintahanBox.classList.add('hidden');
    adminBox.classList.add('hidden');
    pemerintahanBox.querySelectorAll('input').forEach(i => i.disabled = true);
    adminBox.querySelectorAll('input').forEach(i => i.disabled = true);

    if (this.value === '78') {
        pemerintahanBox.classList.remove('hidden');
        pemerintahanBox.querySelectorAll('input').forEach(i => i.disabled = false);
    } else if (this.value === '100') {
        adminBox.classList.remove('hidden');
        adminBox.querySelectorAll('input').forEach(i => i.disabled = false);
    }
});

    </script>
</body>
</html>
