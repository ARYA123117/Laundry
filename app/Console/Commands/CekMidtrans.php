<?php
namespace App\Console\Commands;
use App\Services\Midtrans;
use Illuminate\Console\Command;

class CekMidtrans extends Command {
    protected $signature = 'midtrans:cek';
    protected $description = 'Periksa konfigurasi Midtrans (mode, kunci, koneksi) dan tampilkan URL notifikasi yang perlu diisi di dashboard';
    private function samar(?string $k): string { $k = (string) $k; return $k === '' ? '(kosong)' : substr($k, 0, 14).str_repeat('*', 6).' ('.strlen($k).' karakter)'; }
    public function handle(): int {
        $this->line('Mode           : '.(config('midtrans.production') ? 'PRODUCTION' : 'SANDBOX'));
        $this->line('Server key     : '.$this->samar(config('midtrans.server_key')));
        $this->line('Client key     : '.$this->samar(config('midtrans.client_key')));
        $this->line('Snap.js        : '.Midtrans::snapJs());
        $this->line('Notification URL (isi di dashboard Midtrans > Settings > Configuration): '.rtrim((string) config('app.url'), '/').'/midtrans/notifikasi');
        if ($m = Midtrans::masalahKunci()) { $this->error($m); return self::FAILURE; }
        foreach (['server_key' => 'Server key', 'client_key' => 'Client key'] as $k => $nama) {
            $v = (string) config('midtrans.'.$k);
            if ($v !== trim($v) || preg_match('/["\'\s]/', $v)) $this->warn("{$nama} mengandung spasi atau tanda kutip. Hapus di .env.");
        }
        [$ok, $status, $pesan] = Midtrans::uji();
        $this->line("Respons Midtrans : HTTP {$status} - {$pesan}");
        if (!$ok) {
            if ($status === 401) $this->error('Midtrans menolak Server Key ini (401).');
            else $this->error('Permintaan ke Midtrans gagal.');
            return self::FAILURE;
        }
        $this->info('Kunci diterima Midtrans. Pembayaran siap dicoba.');
        return self::SUCCESS;
    }
}
