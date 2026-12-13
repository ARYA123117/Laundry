<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;

/** Klien tipis Midtrans Snap (tanpa paket tambahan): buat token, cek status, verifikasi signature webhook. */
class Midtrans {
    public static function configured(): bool { return filled(config('midtrans.server_key')) && filled(config('midtrans.client_key')); }
    /** Pesan masalah bila kunci tidak cocok dengan mode (kunci Sandbox berawalan SB-). Null berarti kunci tampak benar. */
    public static function masalahKunci(): ?string {
        $s = (string) config('midtrans.server_key'); $c = (string) config('midtrans.client_key');
        if ($s === '' || $c === '') return 'Midtrans belum dikonfigurasi. Isi MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY di .env.';
        if (!config('midtrans.production')) {
            if (!str_starts_with($s, 'SB-Mid-server-') || !str_starts_with($c, 'SB-Mid-client-'))
                return 'Kunci Midtrans bukan kunci Sandbox (harus berawalan SB-Mid-server- dan SB-Mid-client-). Ambil dari dashboard.sandbox.midtrans.com, bukan dashboard produksi.';
        } elseif (str_starts_with($s, 'SB-') || str_starts_with($c, 'SB-')) {
            return 'MIDTRANS_IS_PRODUCTION=true tetapi kunci yang diisi adalah kunci Sandbox.';
        }
        return null;
    }
    /** Uji nyata seperti yang dilakukan aplikasi: minta Snap token Rp 10.000. Mengembalikan [ok, status http, pesan dari Midtrans]. */
    public static function uji(): array {
        try {
            $r = self::http()->post(self::snapUrl(), ['transaction_details' => ['order_id' => 'cek-'.time(), 'gross_amount' => 10000]]);
        } catch (\Throwable $e) { return [false, 0, 'Tidak bisa terhubung ke Midtrans: '.$e->getMessage()]; }
        $pesan = $r->json('error_messages.0') ?? $r->json('status_message') ?? ($r->successful() ? 'Token berhasil dibuat' : mb_substr((string) $r->body(), 0, 200));
        return [$r->successful() && (bool) $r->json('token'), $r->status(), $pesan];
    }
    /** Cek kunci ke server Midtrans: true = diterima, false = ditolak (401), null = tidak bisa dihubungi. */
    public static function kunciValid(): ?bool {
        try { $r = self::http()->get(self::apiUrl().'/v2/cek-kunci-'.time().'/status'); } catch (\Throwable $e) { return null; }
        return match (true) { $r->status() === 401 => false, $r->status() === 404, $r->successful() => true, default => null };
    }
    public static function snapJs(): string { return config('midtrans.production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js'; }
    private static function snapUrl(): string { return config('midtrans.production') ? 'https://app.midtrans.com/snap/v1/transactions' : 'https://app.sandbox.midtrans.com/snap/v1/transactions'; }
    private static function apiUrl(): string { return config('midtrans.production') ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com'; }
    private static function http() { return Http::withBasicAuth((string) config('midtrans.server_key'), '')->acceptJson()->asJson()->timeout(20); }

    /** Membuat Snap token. $payload mengikuti dokumentasi Snap (transaction_details, item_details, customer_details). */
    public static function buatToken(array $payload): string {
        $r = self::http()->post(self::snapUrl(), $payload);
        if (!$r->successful() || !$r->json('token')) throw new \RuntimeException('Midtrans menolak permintaan: '.($r->json('error_messages.0') ?? $r->status()));
        return $r->json('token');
    }
    /** Status transaksi terbaru dari Midtrans (dipakai saat webhook tidak bisa menjangkau server, mis. di localhost). */
    public static function status(string $orderId): ?array {
        $r = self::http()->get(self::apiUrl().'/v2/'.rawurlencode($orderId).'/status');
        return $r->successful() ? $r->json() : null;
    }
    /** signature_key = sha512(order_id + status_code + gross_amount + server_key) */
    public static function signatureValid(array $n): bool {
        $key = (string) config('midtrans.server_key');
        if ($key === '' || empty($n['signature_key']) || !isset($n['order_id'], $n['status_code'], $n['gross_amount'])) return false;
        return hash_equals(hash('sha512', $n['order_id'].$n['status_code'].$n['gross_amount'].$key), (string) $n['signature_key']);
    }
}
