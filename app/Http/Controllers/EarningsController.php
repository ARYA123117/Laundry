<?php
namespace App\Http\Controllers;
use App\Models\Transaksi;
class EarningsController extends Controller {
    public function index() {
        $q = Transaksi::untuk(auth()->user());
        return view('pendapatan', [
            'total' => (clone $q)->sum('jumlah'), 'bulan' => (clone $q)->where('created_at', '>=', now()->startOfMonth())->sum('jumlah'), 'jumlah' => (clone $q)->count(),
            'series' => Transaksi::series($q, 30), 'rinci' => (clone $q)->selectRaw('tipe, sum(jumlah) as n, count(*) as c')->groupBy('tipe')->get(),
            'riwayat' => (clone $q)->with('order')->latest()->paginate(15),
        ]);
    }
}
