<?php
namespace Tests\Concerns;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Http;

/** Alat bantu uji: konfigurasi kunci palsu, respons Snap palsu, dan webhook bertanda tangan seperti Midtrans. */
trait FakeMidtrans {
    protected function fakeMidtrans(array $statusResponse = []): void {
        config(['midtrans.server_key' => 'SB-Mid-server-test', 'midtrans.client_key' => 'SB-Mid-client-test', 'midtrans.production' => false]);
        Http::fake([
            'app.sandbox.midtrans.com/*' => Http::response(['token' => 'tok-abc', 'redirect_url' => 'https://example.test/pay'], 201),
            'api.sandbox.midtrans.com/*' => Http::response($statusResponse ?: ['status_code' => '404', 'status_message' => 'not found'], $statusResponse ? 200 : 404),
        ]);
    }
    protected function kirimWebhook(Pembayaran $p, string $status = 'settlement', ?int $gross = null, ?string $kunci = null) {
        $g = number_format($gross ?? $p->jumlah, 2, '.', '');
        $n = ['order_id' => $p->midtrans_order_id, 'status_code' => '200', 'gross_amount' => $g, 'transaction_status' => $status, 'payment_type' => 'qris', 'fraud_status' => 'accept'];
        $n['signature_key'] = hash('sha512', $n['order_id'].'200'.$g.($kunci ?? 'SB-Mid-server-test'));
        return $this->postJson('/midtrans/notifikasi', $n);
    }
}
