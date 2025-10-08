<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // menampilkan form register (opsional)
    public function showRegister()
    {
        return view('auth.register');
    }

   public function register(Request $request)
{
    $jenis = $request->input('jenis_pemohon');

    if ($jenis == '78') {
        // Validasi untuk Bidang Pemerintahan
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'pemerintahan', // optional kalau mau kasih role
        ]);
    } elseif ($jenis == '100') {
        // Validasi untuk Admin Sipaw
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|unique:users,nip',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['nip'],
            'password' => Hash::make($data['password']),
            'role' => 'admin', // optional kalau mau kasih role
        ]);
    } else {
        return back()->withErrors(['jenis_pemohon' => 'Jenis pemohon tidak valid.']);
    }

    Auth::login($user);

    return redirect()->route('dashboard');
}


    // menampilkan form login
    public function showLogin()
    {
        return view('auth.login');
    }

  public function login(Request $request)
{
    $jenis = $request->input('jenis_pemohon');

    if ($jenis == '78') {
        // Login Bidang Pemerintahan pakai email
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');

    } elseif ($jenis == '100') {
        // Login Admin Sipaw pakai NIP (tetap disimpan di kolom email)
        $credentials = $request->validate([
            'nip' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt([
            'email' => $credentials['nip'],   // tetap pakai kolom email di DB
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admindashboard'));
        }

        return back()->withErrors([
            'nip' => 'NIP atau password salah.',
        ])->onlyInput('nip');
    }

    return back()->withErrors(['jenis_pemohon' => 'Jenis pemohon harus dipilih.']);
}



    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function dashboard()
    {
        return view('dashboard');
    }
}
