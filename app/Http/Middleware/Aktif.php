<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Support\Facades\Auth;
/** Akun yang dinonaktifkan admin langsung dikeluarkan, walau sesinya masih berjalan. */
class Aktif {
    public function handle($r, Closure $next) {
        if ($r->user() && !$r->user()->aktif) {
            Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
            return redirect()->route('login')->withErrors(['email' => 'Akunmu dinonaktifkan. Hubungi admin.']);
        }
        return $next($r);
    }
}
