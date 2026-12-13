<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model {
    protected $guarded = [];
    const LABEL = ['menunggu'=>'Menunggu mitra','diterima'=>'Diterima mitra','dijemput'=>'Dijemput kurir','dicuci'=>'Sedang dicuci','siap'=>'Siap','diantar'=>'Diantar kurir','selesai'=>'Selesai','ditolak'=>'Ditolak','dibatalkan'=>'Dibatalkan'];
    public function steps(): array {
        return $this->metode === 'antar_jemput' ? ['menunggu','diterima','dijemput','dicuci','siap','diantar','selesai'] : ['menunggu','diterima','dicuci','siap','selesai'];
    }
    public function customer() { return $this->belongsTo(User::class, 'customer_id'); }
    public function mitra() { return $this->belongsTo(User::class, 'mitra_id'); }
    public function layanan() { return $this->belongsTo(Layanan::class); }
    public function deliveries() { return $this->hasMany(Delivery::class); }
    public function pickup() { return $this->hasOne(Delivery::class)->where('tipe', 'jemput'); }
    public function dropoff() { return $this->hasOne(Delivery::class)->where('tipe', 'antar'); }
    public function komplains() { return $this->hasMany(Komplain::class); }
    public function pembayarans() { return $this->hasMany(Pembayaran::class)->where('tipe', 'order'); }
    public function lunas(): bool { return $this->pembayarans()->where('status', 'lunas')->exists(); }
    public function pembayaranLunas(): ?Pembayaran { return $this->pembayarans()->where('status', 'lunas')->latest('dibayar_at')->first(); }
    /** Dipanggil saat pembayaran lunas: tugas antar yang tertahan dibuka untuk kurir, semua pihak diberi kabar. */
    public function setelahLunas(Pembayaran $p): void {
        $buka = Delivery::where('order_id', $this->id)->whereNull('komplain_id')->where('tipe', 'antar')->where('status', 'tertunda')->update(['status' => 'tersedia']);
        if ($buka) Notifikasi::kirimPeran('kurir', 'Tugas antar baru', "Pesanan {$this->kode} sudah dibayar dan siap diantar ke customer", route('tugas'));
        $rp = 'Rp '.number_format($p->jumlah, 0, ',', '.');
        Notifikasi::kirim($this->customer_id, 'Pembayaran diterima '.$this->kode, "{$rp} lunas. ".($this->metode === 'antar_jemput' ? 'Kurir akan segera mengantar cucianmu.' : 'Cucian bisa diambil di toko.'), route('orders.show', $this));
        Notifikasi::kirim($this->mitra_id, 'Customer sudah membayar '.$this->kode, "{$rp} lunas. ".($this->metode === 'antar_jemput' ? 'Cucian siap dibawa kurir.' : 'Cucian boleh diserahkan ke customer.'), route('orders.show', $this));
        Notifikasi::admin('Pembayaran masuk '.$this->kode, "{$rp} via ".($p->metode ?? 'Midtrans'), route('orders.show', $this));
    }
    public function bisaKomplain(): bool {
        return $this->status === 'selesai' && $this->updated_at->gte(now()->subDays(7)) && !$this->komplains()->exists();
    }
    /** Pesanan selesai: komisi admin dipotong dari harga laundry, sisanya untuk mitra. */
    public function selesaikan(): void {
        if ($this->status === 'selesai') return;
        $k = (int) round($this->harga_layanan * Setting::g('komisi_persen') / 100);
        $this->update(['status' => 'selesai', 'komisi' => $k]);
        Transaksi::create(['peran' => 'mitra', 'user_id' => $this->mitra_id, 'order_id' => $this->id, 'tipe' => 'pendapatan_mitra', 'jumlah' => $this->harga_layanan - $k, 'keterangan' => "Pesanan {$this->kode} (komisi admin Rp ".number_format($k, 0, ',', '.').')']);
        Transaksi::create(['peran' => 'admin', 'user_id' => null, 'order_id' => $this->id, 'tipe' => 'komisi', 'jumlah' => $k, 'keterangan' => "Komisi pesanan {$this->kode}"]);
    }
}
