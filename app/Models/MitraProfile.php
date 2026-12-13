<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MitraProfile extends Model {
    protected $guarded = [];
    protected function casts(): array { return ['buka' => 'boolean', 'diblokir' => 'boolean', 'lat' => 'float', 'lng' => 'float']; }
    public function user() { return $this->belongsTo(User::class); }
    public function scopeTersedia($q) {
        return $q->where('buka', true)->where('diblokir', false)->whereNotNull('lat')->whereNotNull('lng')
            ->whereHas('user', fn ($x) => $x->where('aktif', true));
    }
    const FOTO = ['1626806819282-2c1dc01a5e0c','1749318475359-800b8318ee7f','1521656693074-0ef32e80a5d5','1766727923650-951353d8255f','1757233265640-8f0fe5799ff8','1783066070372-a1b0fffb7c53','1775380900537-51cbb8ea9888','1617811449482-31093c8cee16'];
    public function fotoUrl(int $w = 900): string {
        if ($this->foto) return str_starts_with($this->foto, 'http') ? $this->foto : asset('storage/'.$this->foto);
        return 'https://images.unsplash.com/photo-'.self::FOTO[$this->id % count(self::FOTO)]."?auto=format&fit=crop&w=$w&q=70";
    }
    public function status(): string { return $this->diblokir ? 'Dinonaktifkan' : ($this->buka ? 'Buka' : 'Libur'); }
}
