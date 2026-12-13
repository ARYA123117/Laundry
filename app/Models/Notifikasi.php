<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Notifikasi extends Model {
    protected $guarded = [];
    protected function casts(): array { return ['dibaca_at' => 'datetime']; }
    public function user() { return $this->belongsTo(User::class); }

    /** Kirim ke satu pengguna (model atau id). Gagal menyimpan notifikasi tidak boleh menggagalkan proses utama. */
    public static function kirim(User|int|null $user, string $judul, ?string $isi = null, ?string $url = null): void {
        if (!$user) return;
        try {
            static::create([
                'user_id' => $user instanceof User ? $user->id : $user,
                'judul' => Str::limit($judul, 239, '…'),
                'isi' => $isi !== null ? Str::limit($isi, 479, '…') : null, // teks panjang (mis. alasan banding) tidak boleh membuat notifikasi hilang
                'url' => static::path($url),
            ]);
        } catch (\Throwable $e) { report($e); }
    }
    /** Simpan tautan sebagai path relatif agar tetap jalan walau APP_URL beda dengan alamat yang dipakai di browser (localhost vs 127.0.0.1, port lain, domain baru). */
    public static function path(?string $url): ?string {
        if (!$url) return null;
        $p = parse_url($url);
        if ($p === false || !isset($p['path'])) return str_starts_with($url, '/') ? $url : null;
        return $p['path'].(isset($p['query']) ? '?'.$p['query'] : '');
    }
    /** Kelompok ikon berdasarkan tujuan tautan. */
    public function jenis(): string {
        $u = (string) $this->url;
        return match (true) {
            str_contains($u, '/tugas') => 'kurir',
            str_contains($u, '/komplain') => 'komplain',
            str_contains($u, '/premium'), str_contains($u, '/pendapatan') => 'uang',
            str_contains($u, '/orders') => 'pesanan',
            str_contains($u, '/pengguna'), str_contains($u, '/toko'), str_contains($u, '/dashboard') => 'akun',
            default => 'info',
        };
    }
    /** Kabar untuk semua admin. */
    public static function admin(string $judul, ?string $isi = null, ?string $url = null): void { static::kirimPeran('admin', $judul, $isi, $url); }
    /** Kirim ke semua pengguna aktif dengan peran tertentu (mis. semua kurir). */
    public static function kirimPeran(string $role, string $judul, ?string $isi = null, ?string $url = null): void {
        User::where('role', $role)->where('aktif', true)->pluck('id')->each(fn ($id) => static::kirim($id, $judul, $isi, $url));
    }
}
