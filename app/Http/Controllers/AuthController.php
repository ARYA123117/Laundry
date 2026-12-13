<?php
namespace App\Http\Controllers;
use App\Models\{User, Notifikasi};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller {
    public function loginForm() { return view('auth.login'); }
    public function registerForm() { return view('auth.register'); }
    public function login(Request $r) {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($c + ['aktif' => true], $r->boolean('remember'))) { $r->session()->regenerate(); return redirect()->route('dashboard'); }
        return back()->withErrors(['email' => 'Email atau password salah, atau akun belum diaktifkan admin.'])->onlyInput('email');
    }
    public function register(Request $r) {
        $d = $r->validate(['name' => 'required|max:80', 'email' => 'required|email|unique:users', 'password' => 'required|min:6|confirmed', 'role' => 'required|in:customer,mitra,kurir', 'phone' => 'required|max:20', 'alamat' => 'required']);
        $u = User::create($d + ['aktif' => $d['role'] === 'customer']);
        if ($u->role === 'mitra') $u->profile()->create(['nama_toko' => $u->name, 'alamat' => $u->alamat]);
        if (!$u->aktif) Notifikasi::kirimPeran('admin', 'Pendaftaran baru: '.$u->role, "{$u->name} menunggu aktivasi akun.", route('pengguna.index', ['role' => $u->role]));
        if (!$u->aktif) return redirect()->route('login')->with('ok', 'Pendaftaran berhasil. Tunggu admin mengaktifkan akunmu.');
        Auth::login($u); return redirect()->route('dashboard');
    }
    public function logout(Request $r) { Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken(); return redirect()->route('home'); }
}
