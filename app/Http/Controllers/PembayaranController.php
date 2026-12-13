<?php
namespace App\Http\Controllers;
use App\Models\{Order, Pembayaran, Setting};
use App\Services\Midtrans;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PembayaranController extends Controller {
    /** Customer membayar pesanan (total final sudah ada setelah cucian ditimbang). */
    public function order(Order $order) {
        $u = auth()->user();
        abort_unless($order->customer_id === $u->id, 403);
        if ($order->lunas()) return response()->json(['message' => 'Pesanan ini sudah dibayar.'], 422);
        if (!in_array($order->status, ['dicuci', 'siap'], true)) return response()->json(['message' => 'Pembayaran dibuka setelah cucian ditimbang mitra.'], 422);
        $items = [['id' => 'layanan', 'price' => (int) $order->harga_layanan, 'quantity' => 1, 'name' => Str::limit('Laundry '.($order->layanan?->nama ?? '').' '.$order->berat_final.' kg', 50, '')]];
        if ($order->ongkir > 0) $items[] = ['id' => 'ongkir', 'price' => (int) $order->ongkir, 'quantity' => 1, 'name' => 'Ongkos antar jemput'];
        return $this->buat($u, 'order', $order, (int) $order->total, $order->kode, $items);
    }
    /** Customer membeli premium 30 hari. */
    public function premium() {
        $u = auth()->user(); $h = Setting::g('premium_harga');
        return $this->buat($u, 'premium', null, $h, 'PRM-'.$u->id, [['id' => 'premium', 'price' => $h, 'quantity' => 1, 'name' => 'CleanCampus Premium 30 hari']]);
    }
    private function buat($u, string $tipe, ?Order $order, int $jumlah, string $prefix, array $items) {
        if ($masalah = Midtrans::masalahKunci()) return response()->json(['message' => $masalah], 503);
        // Token Snap berlaku 24 jam: pakai ulang bila masih ada transaksi menunggu dengan nominal sama.
        $p = Pembayaran::where('user_id', $u->id)->where('tipe', $tipe)->where('order_id', $order?->id)->where('status', 'pending')
            ->where('jumlah', $jumlah)->whereNotNull('snap_token')->where('created_at', '>=', now()->subHours(20))->latest()->first();
        // Token lama bisa sudah kedaluwarsa atau dibatalkan di Midtrans sementara statusnya di sini masih "pending":
        // tanyakan dulu ke Midtrans, jangan langsung dipakai ulang (hasilnya popup "Your transaction has expired").
        if ($p) {
            try { $n = Midtrans::status($p->midtrans_order_id); } catch (\Throwable $e) { $n = null; }
            if (is_array($n) && isset($n['transaction_status'])) {
                $p->terapkan($n);
                $p = $p->fresh();
                if ($p->status === 'lunas') return response()->json(['message' => 'Pembayaran ini sudah lunas. Halaman dimuat ulang...', 'lunas' => true], 422);
                if ($p->status !== 'pending') $p = null;
            }
        }
        if (!$p) {
            $p = Pembayaran::create(['user_id' => $u->id, 'order_id' => $order?->id, 'tipe' => $tipe, 'jumlah' => $jumlah, 'midtrans_order_id' => $prefix.'-'.time()]);
            try {
                $token = Midtrans::buatToken([
                    'transaction_details' => ['order_id' => $p->midtrans_order_id, 'gross_amount' => $jumlah],
                    'item_details' => $items,
                    'customer_details' => ['first_name' => Str::limit($u->name, 40, ''), 'email' => $u->email, 'phone' => $u->phone],
                ]);
            } catch (\Throwable $e) {
                report($e); $p->delete();
                return response()->json(['message' => 'Gagal menghubungi Midtrans. Coba lagi sebentar.'], 502);
            }
            $p->update(['snap_token' => $token]);
        }
        return response()->json(['token' => $p->snap_token, 'sinkron' => route('bayar.sinkron', $p)]);
    }
    /** Dipanggil browser setelah popup Snap ditutup: tanya status ke Midtrans (webhook tidak bisa menembus localhost). */
    public function sinkron(Pembayaran $pembayaran) {
        abort_unless($pembayaran->user_id === auth()->id(), 403);
        if ($pembayaran->status === 'pending' && Midtrans::configured()) {
            $n = Midtrans::status($pembayaran->midtrans_order_id);
            if (is_array($n) && isset($n['transaction_status'])) $pembayaran->terapkan($n);
        }
        return response()->json(['status' => $pembayaran->fresh()->status]);
    }
    /** Webhook (Payment Notification URL di dashboard Midtrans). Tanpa login; keabsahan dicek lewat signature_key. */
    public function notifikasi(Request $r) {
        $n = $r->all();
        if (!Midtrans::signatureValid($n)) abort(403);
        $p = Pembayaran::where('midtrans_order_id', $n['order_id'])->first();
        if ($p) $p->terapkan($n);
        return response('ok');
    }
}
