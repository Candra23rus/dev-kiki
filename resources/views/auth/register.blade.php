<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Register - Aplikasi</title>
    <style>
        /* Reset & Font */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            border-radius: 15px;
            padding: 40px;
            width: 420px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
            border: 1px solid rgba(255,255,255,0.15);
            z-index: 1;
        }

        .register-card h2 {
            color: #fff;
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .form-group { margin-bottom: 15px; }
        .form-group label { color: #fff; font-size: 14px; margin-bottom: 5px; display: block; }
        .form-group input, .form-group select {
            width: 100%; padding: 10px 12px; border-radius: 8px;
            border: none; outline: none; font-size: 14px;
            background: rgba(255,255,255,0.85);
        }

        .btn {
            width: 100%; padding: 10px; border-radius: 8px; border: none;
            font-size: 16px; background: linear-gradient(135deg, #11998e, #38ef7d);
            color: white; cursor: pointer; font-weight: bold; transition: 0.3s;
        }
        .btn:hover { transform: scale(1.05); background: linear-gradient(135deg, #38ef7d, #11998e); }

        .extra-link { margin-top: 15px; text-align: center; }
        .extra-link a { color: #ffd; text-decoration: none; }
        .extra-link a:hover { text-decoration: underline; }

        .error { background: rgba(255, 0, 0, 0.25); padding: 10px; border-radius: 5px; color: #fff; margin-bottom: 15px; font-size: 13px; }

        .hidden { display: none; }
    </style>
</head>
<body>
    <div class="register-card">
        <h2>Register</h2>

        @if($errors->any())
            <div class="error">
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <div class="form-group">
                <label>Jenis Pemohon</label>
                <select id="jenis" name="jenis_pemohon" required>
                    <option value="">-- Pilih --</option>
                    <option value="78">Bidang Pemerintahan Kab/Kota</option>
                    <option value="100">Admin Sipaw</option>
                </select>
            </div>

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <!-- Untuk Bidang Pemerintahan -->
            <div id="pemerintahanBox" class="hidden">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}">
                </div>
            </div>

            <!-- Untuk Admin Sipaw -->
            <div id="adminBox" class="hidden">
                <div class="form-group">
                    <label>NIP</label>
                    <input type="text" name="email" value="{{ old('email') }}">
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn">Register</button>
        </form>

        <div class="extra-link">
            Sudah punya akun? <a href="{{ route('login') }}">Login</a>
        </div>
    </div>

    <script>
        const jenis = document.getElementById('jenis');
        const pemerintahanBox = document.getElementById('pemerintahanBox');
        const adminBox = document.getElementById('adminBox');

        jenis.addEventListener('change', function() {
            pemerintahanBox.classList.add('hidden');
            adminBox.classList.add('hidden');

            if (this.value === '78') {
                pemerintahanBox.classList.remove('hidden');
            } else if (this.value === '100') {
                adminBox.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>
