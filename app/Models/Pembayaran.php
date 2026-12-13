<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pembayaran extends Model {
    protected $table = 'pembayarans';
    protected $guarded = [];
    protected function casts(): array { return ['dibayar_at' => 'datetime']; }
    public function user() { return $this->belongsTo(User::class); }
    public function order() { return $this->belongsTo(Order::class); }

    /** Menerapkan data transaksi dari Midtrans (webhook atau cek status). Aman dipanggil berulang. */
    public function terapkan(array $n): void {
        if ((int) round((float) ($n['gross_amount'] ?? 0)) !== (int) $this->jumlah) return; // nominal tidak cocok: abaikan
        $ts = $n['transaction_status'] ?? null; $fraud = $n['fraud_status'] ?? 'accept';
        if ($ts === 'settlement' || ($ts === 'capture' && $fraud === 'accept')) $this->tandaiLunas($n['payment_type'] ?? null);
        elseif (in_array($ts, ['deny', 'cancel', 'failure'], true)) $this->tandaiGagal('gagal');
        elseif ($ts === 'expire') $this->tandaiGagal('kadaluarsa');
        elseif ($ts === 'pending' && $this->status === 'pending' && !empty($n['payment_type'])) $this->update(['metode' => $n['payment_type']]);
    }
    public function tandaiGagal(string $status): void {
        static::where('id', $this->id)->where('status', 'pending')->update(['status' => $status]);
    }
    public function tandaiLunas(?string $metode = null): void {
        DB::transaction(function () use ($metode) {
            $p = static::whereKey($this->id)->lockForUpdate()->firstOrFail();
            if ($p->status === 'lunas') return; // sudah diproses (webhook dan cek status bisa datang bersamaan)
            $p->update(['status' => 'lunas', 'metode' => $metode ?? $p->metode, 'dibayar_at' => now()]);
            if ($p->tipe === 'order') $p->order?->setelahLunas($p); else $p->selesaiPremium();
        });
    }
    /** Langganan premium aktif 30 hari (diperpanjang dari tanggal berakhir bila masih aktif). */
    public function selesaiPremium(): void {
        $u = User::whereKey($this->user_id)->lockForUpdate()->firstOrFail();
        $from = $u->premiumBerlaku() ? $u->premium_until : today();
        $u->update(['premium_until' => $from->copy()->addDays(30)]);
        Transaksi::create(['peran' => 'admin', 'tipe' => 'langganan', 'jumlah' => $this->jumlah, 'keterangan' => "Langganan Premium — {$u->name} ({$this->midtrans_order_id})"]);
        Notifikasi::kirim($u, 'Premium aktif', 'Gratis ongkir untuk '.Setting::g('premium_kuota').' pesanan antar jemput per bulan.', route('premium'));
        Notifikasi::admin('Langganan premium baru', "{$u->name} · Rp ".number_format($this->jumlah, 0, ',', '.'), route('pendapatan'));
    }
}
