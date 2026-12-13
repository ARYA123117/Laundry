<?php
namespace App\Http\Controllers;
use App\Models\{Order, Layanan, Delivery, MitraProfile, Notifikasi};
use App\Support\Biaya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class OrderController extends Controller {
    private function scope($q) {
        $u = auth()->user();
        return match ($u->role) {
            'customer' => $q->where('customer_id', $u->id),
            'mitra' => $q->where('mitra_id', $u->id),
            'kurir' => $q->whereHas('deliveries', fn ($d) => $d->where('kurir_id', $u->id)),
            default => $q,
        };
    }
    public function index(Request $r) {
        $q = $this->scope(Order::with('layanan', 'customer', 'mitra.profile'))->latest();
        if ($r->s === 'proses') $q->whereNotIn('status', ['selesai','ditolak','dibatalkan']);
        if ($r->s === 'selesai') $q->where('status', 'selesai');
        return view('orders.index', ['orders' => $q->paginate(12)->withQueryString()]);
    }
    public function show(Order $order) {
        $u = auth()->user();
        $ok = match ($u->role) {
            'customer' => $order->customer_id === $u->id, 'mitra' => $order->mitra_id === $u->id,
            'kurir' => $order->deliveries()->where('kurir_id', $u->id)->exists(), default => true,
        };
        abort_unless($ok, 403);
        return view('orders.show', ['order' => $order->load('layanan', 'customer', 'mitra.profile', 'deliveries.kurir', 'pickup', 'komplains')]);
    }
    public function create(Request $r) {
        $pilih = (int) $r->mitra;
        $mitras = MitraProfile::tersedia()->with('user.layanans')->get()->filter(fn ($p) => $p->user->layanans->count());
        return view('orders.create', compact('mitras', 'pilih'));
    }
    public function hitung(Request $r) {
        $l = Layanan::with('mitra.profile')->find($r->layanan_id);
        if (!$l) return response()->json(['ok' => false]);
        $b = Biaya::hitung($l, max(0.5, (float) $r->berat), $r->metode, $r->filled('lat') ? (float) $r->lat : null, $r->filled('lng') ? (float) $r->lng : null, auth()->user());
        return response()->json($b + ['ok' => true]);
    }
    public function store(Request $r) {
        $d = $r->validate([
            'layanan_id' => 'required|exists:layanans,id', 'berat' => 'required|numeric|min:0.5|max:50', 'metode' => 'required|in:antar_sendiri,antar_jemput',
            'nama_pemesan' => 'required|max:80', 'telepon' => 'required|max:20', 'catatan' => 'nullable|max:150',
            'alamat' => 'required_if:metode,antar_jemput|nullable|max:300', 'lat' => 'required_if:metode,antar_jemput|nullable|numeric', 'lng' => 'required_if:metode,antar_jemput|nullable|numeric',
        ], ['lat.required_if' => 'Tentukan lokasi jemputmu di peta.', 'alamat.required_if' => 'Alamat jemput wajib diisi.']);
        $l = Layanan::with('mitra.profile')->findOrFail($d['layanan_id']);
        abort_unless(MitraProfile::tersedia()->whereKey($l->mitra->profile?->id)->exists(), 422, 'Mitra sedang tidak tersedia.');
        $c = Biaya::hitung($l, (float) $d['berat'], $d['metode'], $d['lat'] ?? null, $d['lng'] ?? null, auth()->user());
        $o = Order::create([
            'kode' => 'CC-'.strtoupper(Str::random(6)), 'customer_id' => auth()->id(), 'mitra_id' => $l->mitra_id, 'layanan_id' => $l->id,
            'nama_pemesan' => $d['nama_pemesan'], 'telepon' => $d['telepon'], 'metode' => $d['metode'], 'alamat' => $d['alamat'] ?? null, 'lat' => $d['lat'] ?? null, 'lng' => $d['lng'] ?? null,
            'jarak_km' => $c['km'], 'tarif_kg' => $l->harga_per_kg, 'berat_estimasi' => $d['berat'], 'harga_layanan' => $c['harga'], 'ongkir' => $c['bayar'], 'ongkir_leg' => $c['leg'],
            'gratis_ongkir' => $c['gratis'], 'total' => $c['total'], 'catatan' => $d['catatan'] ?? null,
        ]);
        if ($d['metode'] === 'antar_jemput') auth()->user()->update(['lat' => $d['lat'], 'lng' => $d['lng']]);
        Notifikasi::kirim($o->mitra_id, 'Pesanan baru '.$o->kode, "{$o->nama_pemesan} · {$l->nama} · {$o->berat_estimasi} kg", route('orders.show', $o));
        Notifikasi::admin('Pesanan baru '.$o->kode, "{$o->nama_pemesan} → ".($l->mitra->profile?->nama_toko ?? $l->mitra->name)." · {$l->nama}", route('orders.show', $o));
        return redirect()->route('orders.show', $o)->with('ok', 'Pesanan terkirim. Menunggu konfirmasi mitra.');
    }
    public function aksi(Request $r, Order $order) {
        $u = auth()->user(); $a = $r->aksi; $s = $order->status; $aj = $order->metode === 'antar_jemput';
        if ($u->role === 'customer' && $order->customer_id === $u->id && $a === 'batal' && in_array($s, ['menunggu', 'diterima'], true)) {
            // Boleh batal selama belum ada kurir yang menjemput / cucian belum diserahkan.
            $ok = DB::transaction(function () use ($order, $aj) {
                $o = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
                if ($o->status === 'diterima' && $aj && !Delivery::where('order_id', $o->id)->where('tipe', 'jemput')->where('status', 'tersedia')->whereNull('kurir_id')->delete()) return false;
                if (!in_array($o->status, ['menunggu', 'diterima'], true)) return false;
                $o->update(['status' => 'dibatalkan']);
                return true;
            });
            if (!$ok) return back()->withErrors(['aksi' => 'Pesanan sudah diproses (kurir sudah menjemput) dan tidak bisa dibatalkan.']);
            Notifikasi::kirim($order->mitra_id, 'Pesanan dibatalkan '.$order->kode, 'Customer membatalkan pesanan.', route('orders.show', $order));
            Notifikasi::admin('Pesanan dibatalkan '.$order->kode, 'Customer membatalkan pesanan.', route('orders.show', $order));
            return back()->with('ok', 'Pesanan dibatalkan.');
        }
        abort_unless($u->role === 'mitra' && $order->mitra_id === $u->id, 403);
        $ok = DB::transaction(function () use ($r, $order, $a, $aj) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $s = $order->status;
            if ($a === 'terima' && $s === 'menunggu') {
                $order->update(['status' => 'diterima']);
                if ($aj) { Delivery::create(['order_id' => $order->id, 'tipe' => 'jemput', 'fee' => $order->ongkir_leg]); Notifikasi::kirimPeran('kurir', 'Tugas jemput baru', "Pesanan {$order->kode} · ongkos Rp ".number_format($order->ongkir_leg, 0, ',', '.'), route('tugas')); }
                Notifikasi::kirim($order->customer_id, 'Pesanan diterima '.$order->kode, $aj ? 'Mitra menerima pesananmu. Menunggu kurir menjemput cucian.' : 'Mitra menerima pesananmu. Silakan antar cucianmu ke toko.', route('orders.show', $order));
                return true;
            }
            if ($a === 'tolak' && $s === 'menunggu') {
                $order->update(['status' => 'ditolak']);
                Notifikasi::kirim($order->customer_id, 'Pesanan ditolak '.$order->kode, 'Maaf, mitra tidak bisa menerima pesananmu. Silakan pilih mitra lain.', route('orders.show', $order));
                Notifikasi::admin('Pesanan ditolak mitra '.$order->kode, 'Mitra menolak pesanan.', route('orders.show', $order));
                return true;
            }
            $siapCuci = (!$aj && $s === 'diterima') || ($aj && $s === 'dijemput' && $order->pickup?->status === 'selesai');
            if ($a === 'cuci' && $siapCuci) {
                $b = min(50, max(0.1, (float) ($r->berat ?: $order->berat_estimasi))); $h = (int) round($b * $order->tarif_kg);
                $order->update(['status' => 'dicuci', 'berat_final' => $b, 'harga_layanan' => $h, 'total' => $h + $order->ongkir]);
                Notifikasi::kirim($order->customer_id, 'Cucian sedang dicuci '.$order->kode, "Berat aktual {$b} kg, total Rp ".number_format($order->total, 0, ',', '.').'. Kamu sudah bisa membayarnya sekarang.', route('orders.show', $order));
                return true;
            }
            if ($a === 'siap' && $s === 'dicuci') {
                $order->update(['status' => 'siap']);
                $lunas = $order->lunas();
                // Kurir baru bisa melihat tugas antar setelah customer membayar.
                if ($aj) { Delivery::create(['order_id' => $order->id, 'tipe' => 'antar', 'fee' => $order->ongkir_leg, 'status' => $lunas ? 'tersedia' : 'tertunda']); if ($lunas) Notifikasi::kirimPeran('kurir', 'Tugas antar baru', "Pesanan {$order->kode} siap diantar ke customer", route('tugas')); }
                Notifikasi::kirim($order->customer_id, 'Cucian selesai '.$order->kode, $lunas ? ($aj ? 'Cucianmu sudah bersih. Menunggu kurir mengantar.' : 'Cucianmu sudah bersih. Silakan ambil di toko.') : 'Cucianmu sudah bersih. Silakan bayar agar '.($aj ? 'kurir bisa mengantarnya.' : 'bisa diambil di toko.'), route('orders.show', $order));
                return true;
            }
            if ($a === 'diambil' && !$aj && $s === 'siap' && $order->lunas()) { $order->selesaikan(); Notifikasi::kirim($order->customer_id, 'Pesanan selesai '.$order->kode, 'Terima kasih sudah memakai CleanCampus.', route('orders.show', $order)); Notifikasi::admin('Pesanan selesai '.$order->kode, 'Cucian diambil customer di toko.', route('orders.show', $order)); return true; }
            return false;
        });
        abort_unless($ok, 403);
        return back()->with('ok', 'Status pesanan diperbarui.');
    }
}
