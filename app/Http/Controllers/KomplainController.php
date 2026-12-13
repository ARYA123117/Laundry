<?php
namespace App\Http\Controllers;
use App\Models\{Komplain, Delivery, Order, Notifikasi};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class KomplainController extends Controller {
    public function index() {
        $u = auth()->user(); abort_if($u->role === 'kurir', 403);
        $q = Komplain::with('order', 'customer', 'mitra.profile', 'ambil', 'antar')->latest();
        if ($u->role === 'customer') $q->where('customer_id', $u->id);
        if ($u->role === 'mitra') $q->where('mitra_id', $u->id);
        return view('komplain.index', ['items' => $q->paginate(10)]);
    }
    public function create(Order $order) {
        abort_unless($order->customer_id === auth()->id() && $order->bisaKomplain(), 403);
        return view('komplain.create', compact('order'));
    }
    public function store(Request $r, Order $order) {
        abort_unless($order->customer_id === auth()->id() && $order->bisaKomplain(), 403);
        $kirim = Komplain::JENIS[$r->jenis]['kirim'] ?? false;
        $d = $r->validate([
            'jenis' => 'required|in:'.implode(',', array_keys(Komplain::JENIS)), 'deskripsi' => 'required|min:10|max:600', 'foto' => 'required|image|max:4096',
            'alamat' => [$kirim ? 'required' : 'nullable', 'max:300'], 'lat' => [$kirim ? 'required' : 'nullable', 'numeric'], 'lng' => [$kirim ? 'required' : 'nullable', 'numeric'],
        ], ['foto.required' => 'Foto bukti wajib diunggah.', 'lat.required' => 'Tentukan lokasi pengambilan di peta.', 'alamat.required' => 'Alamat pengambilan wajib diisi.']);
        $kp = Komplain::create(['order_id' => $order->id, 'customer_id' => auth()->id(), 'mitra_id' => $order->mitra_id, 'jenis' => $d['jenis'], 'deskripsi' => $d['deskripsi'],
            'foto' => $r->file('foto')->store('komplain', 'public'), 'alamat' => $d['alamat'] ?? null, 'lat' => $d['lat'] ?? null, 'lng' => $d['lng'] ?? null]);
        Notifikasi::kirim($order->mitra_id, 'Komplain baru '.$order->kode, $kp->label().' · mohon setujui atau tolak', route('komplain.index'));
        Notifikasi::admin('Komplain baru '.$order->kode, $kp->label().' · menunggu keputusan mitra', route('komplain.index'));
        return redirect()->route('komplain.index')->with('ok', 'Komplain terkirim. Mitra akan meninjau secepatnya.');
    }
    /** Mitra memutuskan komplain baru. Jika customer tidak puas dengan penolakan, ia bisa banding ke admin (sekali). */
    public function putuskan(Request $r, Komplain $komplain) {
        abort_unless($komplain->mitra_id === auth()->id() && $komplain->status === 'diajukan', 403);
        $d = $r->validate(['keputusan' => 'required|in:setuju,tolak', 'catatan' => 'nullable|max:300']);
        $this->proses($komplain, $d['keputusan'], $d['catatan'] ?? null, 'mitra');
        return back()->with('ok', $d['keputusan'] === 'setuju' ? 'Komplain disetujui. Ongkos kurir akan dipotong dari pendapatan tokomu.' : 'Komplain ditolak.');
    }
    /** Customer mengajukan banding atas komplain yang ditolak mitra. Hanya sekali per komplain. */
    public function banding(Request $r, Komplain $komplain) {
        abort_unless($komplain->customer_id === auth()->id() && $komplain->status === 'ditolak' && !$komplain->banding_alasan, 403);
        $d = $r->validate(['alasan' => 'required|min:10|max:500'], ['alasan.required' => 'Tuliskan alasan banding.', 'alasan.min' => 'Alasan banding minimal 10 karakter.']);
        $komplain->update(['status' => 'banding', 'banding_alasan' => $d['alasan']]);
        Notifikasi::admin('Banding komplain '.$komplain->order->kode, $d['alasan'], route('komplain.index'));
        Notifikasi::kirim($komplain->mitra_id, 'Customer mengajukan banding', "Komplain pesanan {$komplain->order->kode} ditinjau admin.", route('komplain.index'));
        return back()->with('ok', 'Banding terkirim. Admin akan meninjau komplainmu.');
    }
    /** Admin memutuskan banding. Keputusan admin final. Bila disetujui, ongkos kurir tetap ditanggung mitra. */
    public function putuskanAdmin(Request $r, Komplain $komplain) {
        abort_unless($komplain->status === 'banding', 403);
        $d = $r->validate(['keputusan' => 'required|in:setuju,tolak', 'catatan' => 'nullable|max:300']);
        $this->proses($komplain, $d['keputusan'], $d['catatan'] ?? null, 'admin');
        return back()->with('ok', $d['keputusan'] === 'setuju' ? 'Banding disetujui. Ongkos kurir dipotong dari mitra.' : 'Banding ditolak. Keputusan final.');
    }
    /** Inti keputusan: setuju untuk "tertukar"/"belum bersih" membuat tugas ambil dan antar ulang (gratis untuk customer, ongkos kurir dua perjalanan dipotong dari mitra). */
    private function proses(Komplain $komplain, string $keputusan, ?string $catatan, string $oleh): void {
        $kolom = $oleh === 'admin' ? 'catatan_admin' : 'catatan_mitra'; $kode = $komplain->order->kode;
        DB::transaction(function () use ($komplain, $keputusan, $catatan, $oleh, $kolom, $kode) {
            if ($keputusan === 'tolak') {
                $komplain->update(['status' => 'ditolak', $kolom => $catatan]);
                Notifikasi::kirim($komplain->customer_id, 'Komplain ditolak', ($catatan ?: ($oleh === 'admin' ? 'Admin menolak bandingmu. Keputusan ini final.' : 'Mitra menolak komplainmu. Kamu bisa mengajukan banding ke admin.')), route('komplain.index'));
                Notifikasi::admin('Komplain ditolak oleh '.$oleh, "Pesanan {$kode}", route('komplain.index'));
                if ($oleh === 'admin') Notifikasi::kirim($komplain->mitra_id, 'Banding ditolak admin', "Keputusan penolakan komplain pesanan {$kode} dikuatkan.", route('komplain.index'));
                return;
            }
            $kirim = $komplain->kirimUlang();
            $komplain->update(['status' => $kirim ? 'disetujui' : 'selesai', 'penanggung' => 'mitra', $kolom => $catatan]);
            if ($kirim) {
                $fee = $komplain->feePerJalan();
                Delivery::create(['order_id' => $komplain->order_id, 'komplain_id' => $komplain->id, 'tipe' => 'tukar_ambil', 'fee' => $fee]);
                Delivery::create(['order_id' => $komplain->order_id, 'komplain_id' => $komplain->id, 'tipe' => 'tukar_antar', 'fee' => $fee, 'status' => 'tertunda']);
                Notifikasi::kirimPeran('kurir', 'Tugas komplain baru', "Pesanan {$kode}: ambil barang dari customer", route('tugas'));
            }
            Notifikasi::admin('Komplain disetujui oleh '.$oleh, "Pesanan {$kode} · ongkos kurir ditalangi mitra", route('komplain.index'));
            if ($oleh === 'admin') Notifikasi::kirim($komplain->mitra_id, 'Admin menyetujui banding customer', "Komplain pesanan {$kode} disetujui. Ongkos kurir dipotong dari pendapatanmu.", route('komplain.index'));
            Notifikasi::kirim($komplain->customer_id, 'Komplain disetujui', $kirim ? 'Kurir akan mengambil barang dan mengantar yang benar, gratis untukmu.' : 'Komplainmu disetujui.', route('komplain.index'));
        });
    }
    /** Mitra menandai barang yang benar (atau hasil cuci ulang) sudah siap, setelah kurir mengambil barang lama. */
    public function siap(Komplain $komplain) {
        abort_unless($komplain->mitra_id === auth()->id() && $komplain->status === 'disetujui' && $komplain->ambil?->status === 'selesai', 403);
        $komplain->antar()->where('status', 'tertunda')->update(['status' => 'tersedia']);
        Notifikasi::kirimPeran('kurir', 'Tugas antar barang pengganti', "Pesanan {$komplain->order->kode} siap diantar ke customer", route('tugas'));
        Notifikasi::kirim($komplain->customer_id, 'Barang pengganti sudah siap', 'Kurir akan segera mengantarnya ke tempatmu.', route('komplain.index'));
        return back()->with('ok', 'Barang siap. Kurir akan mengantarnya ke customer.');
    }
}
