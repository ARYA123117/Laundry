<?php
namespace App\Http\Controllers;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordController extends Controller {
    public function forgot() { return view('auth.forgot'); }
    /** Jawaban selalu sama agar orang luar tidak bisa menebak email mana yang terdaftar. */
    public function kirim(Request $r) {
        $r->validate(['email' => 'required|email']);
        try { Password::sendResetLink($r->only('email')); } catch (\Throwable $e) { report($e); }
        return back()->with('ok', 'Jika email terdaftar, tautan untuk mengganti password sudah dikirim. Cek kotak masuk dan folder spam.');
    }
    public function resetForm(Request $r, string $token) { return view('auth.reset', ['token' => $token, 'email' => $r->query('email')]); }
    public function reset(Request $r) {
        $d = $r->validate(['token' => 'required', 'email' => 'required|email', 'password' => 'required|min:8|confirmed'], ['password.min' => 'Password minimal 8 karakter.', 'password.confirmed' => 'Konfirmasi password tidak sama.']);
        $status = Password::reset($d + ['password_confirmation' => $r->password_confirmation], function ($user, $pw) {
            $user->forceFill(['password' => $pw, 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($user));
        });
        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('ok', 'Password berhasil diganti. Silakan masuk.')
            : back()->withErrors(['email' => 'Tautan reset tidak valid atau sudah kedaluwarsa. Minta tautan baru.'])->withInput($r->only('email'));
    }
}
