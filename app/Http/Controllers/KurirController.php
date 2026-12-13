<?php
namespace App\Http\Controllers;
use App\Models\{Delivery, Transaksi, Notifikasi};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class KurirController extends Controller {
    const TIPE = ['jemput' => 'Jemput', 'antar' => 'Antar', 'tukar_ambil' => 'Komplain: ambil', 'tukar_antar' => 'Komplain: antar'];
    private array $with = ['order.customer', 'order.mitra.profile', 'order.layanan', 'komplain'];
    public function index() {
        $u = auth()->user();
        $aktif = Delivery::with($this->with)->where('kurir_id', $u->id)->where('status', 'diambil')->first();
        $tersedia = Delivery::with($this->with)->where('status', 'tersedia')->whereNull('kurir_id')->latest()->get();
        $riwayat = Delivery::with('order')->where('kurir_id', $u->id)->where('status', 'selesai')->latest('selesai_at')->take(10)->get();
        return view('kurir.tugas', compact('aktif', 'tersedia', 'riwayat'));
    }
    public function count() {
        $u = auth()->user();
        $aktif = Delivery::where('kurir_id', $u->id)->where('status', 'diambil')->exists();
        return response()->json(['n' => $aktif ? 0 : Delivery::where('status', 'tersedia')->whereNull('kurir_id')->count()]);
    }
    /** Satu kurir hanya boleh memegang satu tugas; tugas yang sudah diambil tidak bisa diambil kurir lain. */
    public function ambil(Delivery $delivery) {
        $u = auth()->user();
        $hasil = DB::transaction(function () use ($u, $delivery) {
            if (Delivery::where('kurir_id', $u->id)->where('status', 'diambil')->lockForUpdate()->exists()) return 'aktif';
            $n = Delivery::where('id', $delivery->id)->where('status', 'tersedia')->whereNull('kurir_id')->update(['kurir_id' => $u->id, 'status' => 'diambil', 'diambil_at' => now()]);
            if (!$n) return 'diambil';
            $ord = $delivery->order;
            if (!$delivery->komplain_id) {
                $ord->update(['status' => $delivery->tipe === 'jemput' ? 'dijemput' : 'diantar']);
                $jemput = $delivery->tipe === 'jemput';
                Notifikasi::kirim($ord->customer_id, $jemput ? 'Kurir menuju tempatmu' : 'Kurir sedang mengantar cucianmu', 'Pesanan '.$ord->kode.' · kurir: '.$u->name, route('orders.show', $ord));
                Notifikasi::kirim($ord->mitra_id, $jemput ? 'Kurir menjemput cucian customer' : 'Kurir mengambil cucian untuk diantar', 'Pesanan '.$ord->kode.' · kurir: '.$u->name, route('orders.show', $ord));
            } else {
                $ambilBarang = $delivery->tipe === 'tukar_ambil';
                Notifikasi::kirim($ord->customer_id, $ambilBarang ? 'Kurir menuju tempatmu (komplain)' : 'Kurir mengantar barang pengganti', 'Pesanan '.$ord->kode.' · kurir: '.$u->name, route('komplain.index'));
                Notifikasi::kirim($ord->mitra_id, $ambilBarang ? 'Kurir mengambil barang komplain' : 'Kurir mengambil barang pengganti', 'Pesanan '.$ord->kode.' · kurir: '.$u->name, route('komplain.index'));
            }
            return 'ok';
        });
        return match ($hasil) {
            'ok' => back()->with('ok', 'Tugas diambil. Selesaikan sebelum mengambil tugas lain.'),
            'aktif' => back()->withErrors(['ambil' => 'Selesaikan tugas aktifmu dulu sebelum mengambil yang baru.']),
            default => back()->withErrors(['ambil' => 'Tugas ini sudah diambil kurir lain.']),
        };
    }
    public function selesai(Request $r, Delivery $delivery) {
        $u = auth()->user();
        abort_unless($delivery->kurir_id === $u->id && $delivery->status === 'diambil', 403);
        $wajib = in_array($delivery->tipe, ['antar', 'tukar_antar']);
        $r->validate(['bukti' => [$wajib ? 'required' : 'nullable', 'image', 'max:4096']], ['bukti.required' => 'Foto bukti pengantaran wajib diunggah.']);
        $path = $r->file('bukti')?->store('bukti', 'public');
        DB::transaction(function () use ($delivery, $u, $path) {
            $delivery = Delivery::whereKey($delivery->id)->lockForUpdate()->firstOrFail();
            abort_unless($delivery->kurir_id === $u->id && $delivery->status === 'diambil', 403);
            $delivery->update(['status' => 'selesai', 'bukti' => $path, 'selesai_at' => now()]);
            $o = $delivery->order()->lockForUpdate()->firstOrFail();
            Transaksi::create(['peran' => 'kurir', 'user_id' => $u->id, 'order_id' => $o->id, 'tipe' => 'ongkir', 'jumlah' => $delivery->fee, 'keterangan' => self::TIPE[$delivery->tipe]." {$o->kode}"]);
            if ($delivery->komplain_id) {
                $k = $delivery->komplain;
                Transaksi::create(['peran' => 'mitra', 'user_id' => $k->mitra_id, 'tipe' => 'potongan_komplain', 'order_id' => $o->id, 'jumlah' => -$delivery->fee, 'keterangan' => "Ongkos kurir komplain {$o->kode} ({$delivery->tipe}) ditalangi mitra"]);
                if ($delivery->tipe === 'tukar_antar') $k->update(['status' => 'selesai']);
                if ($delivery->tipe === 'tukar_ambil') Notifikasi::kirim($o->mitra_id, 'Barang komplain sudah diambil kurir', "Pesanan {$o->kode}: siapkan barang yang benar lalu tandai siap diantar.", route('komplain.index'));
                if ($delivery->tipe === 'tukar_antar') { Notifikasi::kirim($o->customer_id, 'Barang pengganti sudah diantar', "Komplain pesanan {$o->kode} selesai.", route('komplain.index')); Notifikasi::kirim($o->mitra_id, 'Barang pengganti sudah sampai ke customer', "Komplain pesanan {$o->kode} selesai. Foto bukti ada di detail pesanan.", route('orders.show', $o)); }
            } else {
                if ($o->gratis_ongkir) Transaksi::create(['peran' => 'admin', 'order_id' => $o->id, 'tipe' => 'subsidi', 'jumlah' => -$delivery->fee, 'keterangan' => "Subsidi ongkir premium {$o->kode} ({$delivery->tipe})"]);
                if ($delivery->tipe === 'jemput') Notifikasi::kirim($o->mitra_id, 'Cucian sudah diserahkan kurir', "Pesanan {$o->kode}: cucian tiba di tokomu, silakan mulai dicuci.", route('orders.show', $o));
                if ($delivery->tipe === 'antar') {
                    $o->selesaikan();
                    Notifikasi::kirim($o->mitra_id, 'Cucian sudah sampai ke customer', "Pesanan {$o->kode} diterima customer. Foto bukti dari kurir ada di detail pesanan.", route('orders.show', $o));
                    Notifikasi::kirim($o->customer_id, 'Cucianmu sudah diterima', "Pesanan {$o->kode} selesai. Ada masalah? Ajukan komplain dalam 7 hari.", route('orders.show', $o));
                }
            }
            Notifikasi::kirim($u, 'Tugas selesai · '.$o->kode, 'Ongkos Rp '.number_format($delivery->fee, 0, ',', '.').' masuk ke pendapatanmu ('.self::TIPE[$delivery->tipe].').', route('pendapatan'));
            if ($delivery->tipe === 'antar') Notifikasi::admin('Cucian sampai ke customer '.$o->kode, 'Diantar '.$u->name.'. Foto bukti ada di detail pesanan.', route('orders.show', $o));
            if ($delivery->tipe === 'tukar_antar') Notifikasi::admin('Komplain selesai '.$o->kode, 'Barang pengganti diantar '.$u->name.'.', route('komplain.index'));
        });
        return back()->with('ok', 'Tugas selesai. Ongkos masuk ke pendapatanmu.');
    }
}
