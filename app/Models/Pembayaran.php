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
    /** Langganan premium 30 hari + jatah antar jemput gratis. Diperpanjang dari tanggal berakhir bila masih aktif, dan jatah ikut bertambah. */
    public function selesaiPremium(): void {
        $u = User::whereKey($this->user_id)->lockForUpdate()->firstOrFail();
        $perpanjang = $u->premiumBerlaku();
        $from = $perpanjang ? $u->premium_until : today();
        $n = Setting::g('premium_kuota');
        $data = ['premium_until' => $from->copy()->addDays(30)];
        if (!$perpanjang) { $data['premium_kuota_total'] = $n; $data['premium_kuota_mulai'] = now(); }                                   // langganan baru: hitung jatah dari nol
        elseif ($u->premium_kuota_mulai) $data['premium_kuota_total'] = (int) $u->premium_kuota_total + $n;                              // perpanjang: jatah menumpuk
        else { $data['premium_kuota_total'] = Setting::g('premium_kuota') + $n; $data['premium_kuota_mulai'] = now()->startOfMonth(); } // akun lama: alihkan ke sistem baru tanpa menghilangkan pemakaian bulan ini
        $u->update($data);
        $u->refresh();
        $rp = 'Rp '.number_format($this->jumlah, 0, ',', '.'); $sampai = $u->premium_until->translatedFormat('d M Y');
        Transaksi::create(['peran' => 'admin', 'tipe' => 'langganan', 'jumlah' => $this->jumlah, 'keterangan' => ($perpanjang ? 'Perpanjangan' : 'Langganan')." Premium — {$u->name} ({$this->midtrans_order_id})"]);
        Notifikasi::kirim($u, $perpanjang ? 'Premium diperpanjang' : 'Premium aktif', "Berlaku sampai {$sampai}. Jatah antar jemput gratis bertambah {$n}, total sisa {$u->kuotaSisa()}.", route('premium'));
        Notifikasi::admin($perpanjang ? 'Perpanjangan premium' : 'Langganan premium baru', "{$u->name} · {$rp} masuk · aktif s.d. {$sampai} · jatah +{$n}", route('pendapatan'));
    }
}
