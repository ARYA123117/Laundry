<?php
namespace App\Http\Controllers;
use App\Models\{Order, Setting, Transaksi};
class EarningsController extends Controller {
    public function index() {
        $u = auth()->user();
        $q = Transaksi::untuk($u);
        // Mitra: pesanan yang sudah dibayar customer tetapi belum selesai. Pendapatannya baru dicatat saat pesanan selesai.
        $tertahan = $u->role === 'mitra'
            ? Order::where('mitra_id', $u->id)->whereNotIn('status', ['selesai', 'dibatalkan', 'ditolak'])->whereHas('pembayarans', fn ($x) => $x->where('status', 'lunas'))->latest()->get()
            : collect();
        $komisi = Setting::g('komisi_persen');
        return view('pendapatan', [
            'total' => (clone $q)->sum('jumlah'), 'bulan' => (clone $q)->where('created_at', '>=', now()->startOfMonth())->sum('jumlah'), 'jumlah' => (clone $q)->count(),
            'series' => Transaksi::series($q, 30), 'rinci' => (clone $q)->selectRaw('tipe, sum(jumlah) as n, count(*) as c')->groupBy('tipe')->get(),
            'riwayat' => (clone $q)->with('order')->latest()->paginate(15), 'tertahan' => $tertahan, 'komisi' => $komisi,
        ]);
    }
}
