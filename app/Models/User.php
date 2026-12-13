<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
    use Notifiable; // dipakai email reset password
    protected $fillable = ['name','email','password','role','phone','alamat','aktif','premium_until','lat','lng'];
    protected $attributes = ['aktif' => true, 'role' => 'customer']; // sama dengan default di database, supaya User::create() tanpa 'aktif' tidak dianggap nonaktif oleh middleware
    protected $hidden = ['password','remember_token'];
    protected function casts(): array { return ['password' => 'hashed', 'aktif' => 'boolean', 'premium_until' => 'date']; }
    public function profile() { return $this->hasOne(MitraProfile::class); }
    public function toko(): MitraProfile { return $this->profile ?: $this->profile()->create(['nama_toko' => $this->name, 'alamat' => $this->alamat]); }
    public function layanans() { return $this->hasMany(Layanan::class, 'mitra_id'); }
    /** Tanggal premium masih berlaku (tanpa melihat status akun). */
    public function premiumBerlaku(): bool { return (bool) ($this->premium_until && $this->premium_until->gte(today())); }
    /** Premium hanya berfungsi bila akun aktif: akun yang dinonaktifkan admin = premium berhenti. */
    public function premiumAktif(): bool { return $this->aktif && $this->premiumBerlaku(); }
    /** Untuk tampilan admin: aktif | dihentikan (akun nonaktif) | berakhir | bukan. */
    public function premiumStatus(): string {
        if ($this->role !== 'customer' || !$this->premium_until) return 'bukan';
        if (!$this->premiumBerlaku()) return 'berakhir';
        return $this->aktif ? 'aktif' : 'dihentikan';
    }
    public function kuotaTerpakai(): int {
        return Order::where('customer_id', $this->id)->where('gratis_ongkir', true)->whereNotIn('status', ['ditolak','dibatalkan'])
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count();
    }
    public function kuotaSisa(): int { return $this->premiumAktif() ? max(0, Setting::g('premium_kuota') - $this->kuotaTerpakai()) : 0; }
}
