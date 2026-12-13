<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
    use Notifiable; // dipakai email reset password
    protected $fillable = ['name','email','password','role','phone','alamat','aktif','premium_until','premium_kuota_total','premium_kuota_mulai','lat','lng'];
    protected $attributes = ['aktif' => true, 'role' => 'customer']; // sama dengan default di database, supaya User::create() tanpa 'aktif' tidak dianggap nonaktif oleh middleware
    protected $hidden = ['password','remember_token'];
    protected function casts(): array { return ['password' => 'hashed', 'aktif' => 'boolean', 'premium_until' => 'date', 'premium_kuota_mulai' => 'datetime']; }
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
    /** Jatah antar jemput gratis dari langganan. Tiap pembelian atau perpanjangan menambah jatah (menumpuk bila diperpanjang sebelum habis). Akun lama tanpa catatan jatah memakai jatah bulanan. */
    public function kuotaTotal(): int { return $this->premium_kuota_mulai ? (int) $this->premium_kuota_total : Setting::g('premium_kuota'); }
    public function kuotaTerpakai(): int {
        $q = Order::where('customer_id', $this->id)->where('gratis_ongkir', true)->whereNotIn('status', ['ditolak','dibatalkan']);
        $this->premium_kuota_mulai ? $q->where('created_at', '>=', $this->premium_kuota_mulai) : $q->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]);
        return $q->count();
    }
    public function kuotaSisa(): int { return $this->premiumAktif() ? max(0, $this->kuotaTotal() - $this->kuotaTerpakai()) : 0; }
}
