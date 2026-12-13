<?php
namespace App\Http\Controllers;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
class NotifikasiController extends Controller {
    private function milikku() { return Notifikasi::where('user_id', auth()->id()); }

    public function index(Request $r) {
        $filter = $r->query('f') === 'baru' ? 'baru' : 'semua';
        $q = $this->milikku();
        if ($filter === 'baru') $q->whereNull('dibaca_at');
        $items = $q->latest('id')->paginate(20)->withQueryString();
        $belum = $this->milikku()->whereNull('dibaca_at')->count();
        return view('notifikasi.index', compact('items', 'filter', 'belum'));
    }
    /** Dipanggil berkala oleh layout: jumlah belum dibaca + notifikasi baru sejak id terakhir yang diketahui browser (untuk toast). */
    public function count(Request $r) {
        $n = $this->milikku()->whereNull('dibaca_at')->count();
        $max = (int) ($this->milikku()->max('id') ?? 0);
        $after = max(0, (int) $r->query('after', 0));
        $baru = [];
        if ($r->has('after') && $max > $after) {
            $baru = $this->milikku()->where('id', '>', $after)->whereNull('dibaca_at')->orderBy('id')->limit(3)->get(['id', 'judul', 'isi'])
                ->map(fn ($x) => ['id' => $x->id, 'judul' => $x->judul, 'isi' => $x->isi, 'url' => route('notifikasi.buka', $x->id, false)])->all();
        }
        return response()->json(['n' => $n, 'max' => $max, 'baru' => $baru]);
    }
    /** Isi panel lonceng: 15 notifikasi terbaru, dikelompokkan per hari. */
    public function terbaru() {
        $items = $this->milikku()->latest('id')->limit(15)->get()->map(fn ($x) => [
            'id' => $x->id, 'judul' => $x->judul, 'isi' => $x->isi, 'jenis' => $x->jenis(), 'baru' => $x->dibaca_at === null,
            'waktu' => $x->created_at?->diffForHumans(), 'url' => route('notifikasi.buka', $x->id, false),
            'grup' => $x->created_at?->isToday() ? 'Hari ini' : ($x->created_at?->isYesterday() ? 'Kemarin' : 'Sebelumnya'),
        ]);
        return response()->json(['items' => $items]);
    }
    /** Tandai dibaca lalu arahkan ke halaman terkait. */
    public function buka(Notifikasi $notifikasi) {
        abort_unless($notifikasi->user_id === auth()->id(), 403);
        $notifikasi->update(['dibaca_at' => $notifikasi->dibaca_at ?? now()]);
        $tujuan = Notifikasi::path($notifikasi->url) ?: route('notifikasi.index', [], false);
        return redirect($tujuan);
    }
    public function bacaSemua(Request $r) {
        $this->milikku()->whereNull('dibaca_at')->update(['dibaca_at' => now()]);
        if ($r->expectsJson()) return response()->json(['ok' => true]);
        return back()->with('ok', 'Semua notifikasi ditandai sudah dibaca.');
    }
    public function hapus(Notifikasi $notifikasi) {
        abort_unless($notifikasi->user_id === auth()->id(), 403);
        $notifikasi->delete();
        return back()->with('ok', 'Notifikasi dihapus.');
    }
    public function hapusDibaca() {
        $n = $this->milikku()->whereNotNull('dibaca_at')->delete();
        return back()->with('ok', $n ? "{$n} notifikasi yang sudah dibaca dihapus." : 'Tidak ada notifikasi yang sudah dibaca.');
    }
}
