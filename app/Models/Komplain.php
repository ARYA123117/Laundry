<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Komplain extends Model {
    protected $guarded = [];
    const JENIS = [
        'tertukar' => ['Barang tertukar', 'kirim' => true], 'belum_bersih' => ['Cucian belum bersih', 'kirim' => true],
        'kurang' => ['Barang kurang atau hilang', 'kirim' => false], 'rusak' => ['Pakaian rusak atau luntur', 'kirim' => false], 'lainnya' => ['Lainnya', 'kirim' => false],
    ];
    const STATUS = ['diajukan' => 'Menunggu mitra', 'banding' => 'Banding ke admin', 'disetujui' => 'Disetujui, kirim ulang gratis', 'ditolak' => 'Ditolak', 'selesai' => 'Selesai'];
    public function order() { return $this->belongsTo(Order::class); }
    public function customer() { return $this->belongsTo(User::class, 'customer_id'); }
    public function mitra() { return $this->belongsTo(User::class, 'mitra_id'); }
    public function deliveries() { return $this->hasMany(Delivery::class); }
    public function ambil() { return $this->hasOne(Delivery::class)->where('tipe', 'tukar_ambil'); }
    public function antar() { return $this->hasOne(Delivery::class)->where('tipe', 'tukar_antar'); }
    /** Ongkos kurir satu perjalanan untuk komplain ini (jarak lokasi customer ke toko, minimal ongkir_min). */
    public function feePerJalan(): int {
        $p = $this->mitra?->profile;
        if ($this->lat !== null && $p && $p->lat !== null) return \App\Support\Biaya::leg(\App\Support\Biaya::km($this->lat, $this->lng, $p->lat, $p->lng));
        return Setting::g('ongkir_min');
    }
    public function label(): string { return self::JENIS[$this->jenis][0]; }
    public function kirimUlang(): bool { return self::JENIS[$this->jenis]['kirim']; }
}
