<?php
namespace App\Console\Commands;
use App\Models\{Delivery, Notifikasi, Order};
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class KadaluarsaPesanan extends Command {
    protected $signature = 'pesanan:kadaluarsa';
    protected $description = 'Batalkan pesanan yang menggantung lebih dari 24 jam (belum diterima mitra, atau belum ada kurir/cucian)';
    public function handle(): int {
        $n = 0;
        Order::whereIn('status', ['menunggu', 'diterima'])->where('updated_at', '<', now()->subHours(24))->pluck('id')->each(function ($id) use (&$n) {
            DB::transaction(function () use ($id, &$n) {
                $o = Order::whereKey($id)->lockForUpdate()->first();
                if (!$o || !in_array($o->status, ['menunggu', 'diterima'], true) || $o->updated_at->gt(now()->subHours(24))) return;
                // Jemput yang sudah diambil kurir tidak boleh dibatalkan diam-diam.
                if ($o->status === 'diterima' && $o->metode === 'antar_jemput'
                    && !Delivery::where('order_id', $o->id)->where('tipe', 'jemput')->where('status', 'tersedia')->whereNull('kurir_id')->delete()) return;
                $o->update(['status' => 'dibatalkan']); $n++;
                Notifikasi::kirim($o->customer_id, 'Pesanan dibatalkan otomatis '.$o->kode, 'Pesanan tidak diproses dalam 24 jam, jadi dibatalkan. Silakan pesan lagi.', route('orders.show', $o));
                Notifikasi::kirim($o->mitra_id, 'Pesanan kedaluwarsa '.$o->kode, 'Pesanan dibatalkan otomatis karena tidak diproses dalam 24 jam.', route('orders.show', $o));
            });
        });
        $this->info("Pesanan dibatalkan: {$n}");
        return self::SUCCESS;
    }
}
