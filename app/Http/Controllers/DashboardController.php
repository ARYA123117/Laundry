<?php
namespace App\Http\Controllers;
use App\Models\{Order, Delivery, MitraProfile, Transaksi, User};
class DashboardController extends Controller {
    public function index() {
        $u = auth()->user(); $v = [];
        if ($u->role !== 'customer') {
            $q = Transaksi::untuk($u);
            $v += ['total' => (clone $q)->sum('jumlah'), 'bulan' => (clone $q)->where('created_at', '>=', now()->startOfMonth())->sum('jumlah'), 'series' => Transaksi::series($q)];
        }
        $with = ['layanan', 'customer', 'mitra.profile'];
        if ($u->role === 'admin') {
            $v += ['stat' => ['total' => Order::count(), 'proses' => Order::whereNotIn('status', ['selesai','ditolak','dibatalkan'])->count(), 'mitra' => MitraProfile::tersedia()->count(), 'pending' => User::where('aktif', false)->count()],
                'pending' => User::where('aktif', false)->latest()->take(5)->get(), 'recent' => Order::with($with)->latest()->take(6)->get(),
                'rinci' => Transaksi::where('peran', 'admin')->selectRaw('tipe, sum(jumlah) as n')->groupBy('tipe')->pluck('n', 'tipe')];
        } elseif ($u->role === 'customer') {
            $o = fn () => Order::where('customer_id', $u->id);
            $v += ['stat' => ['total' => $o()->count(), 'proses' => $o()->whereNotIn('status', ['selesai','ditolak','dibatalkan'])->count(), 'selesai' => $o()->where('status', 'selesai')->count(), 'belanja' => $o()->where('status', 'selesai')->sum('total')],
                'katalog' => KatalogController::items($u)->sortBy(fn ($m) => $m->km ?? 9999)->take(4)->values(), 'aktif' => $o()->with('layanan','mitra.profile')->whereNotIn('status', ['selesai','ditolak','dibatalkan'])->latest()->first(), 'recent' => $o()->with($with)->latest()->take(5)->get()];
        } elseif ($u->role === 'mitra') {
            $o = fn () => Order::where('mitra_id', $u->id);
            $v += ['stat' => ['total' => $o()->count(), 'proses' => $o()->whereNotIn('status', ['selesai','ditolak','dibatalkan'])->count(), 'selesai' => $o()->where('status', 'selesai')->count(), 'layanan' => $u->layanans()->count()],
                'bukti' => Delivery::with('order.customer', 'kurir')->whereIn('tipe', ['antar', 'tukar_antar'])->where('status', 'selesai')->whereNotNull('bukti')->whereHas('order', fn ($q) => $q->where('mitra_id', $u->id))->latest('selesai_at')->take(6)->get(),
                'profile' => $u->toko(), 'antrian' => $o()->with(array_merge($with, ['pickup']))->whereIn('status', ['menunggu','diterima','dijemput','dicuci','siap'])->oldest()->take(8)->get()];
        } else {
            $d = fn () => Delivery::where('kurir_id', $u->id);
            $aktif = $d()->with('order.customer', 'order.mitra.profile', 'order.layanan', 'komplain')->where('status', 'diambil')->first();
            $v += ['stat' => ['selesai' => $d()->where('status', 'selesai')->count(), 'hari' => Transaksi::untuk($u)->whereDate('created_at', today())->sum('jumlah'), 'tersedia' => Delivery::where('status', 'tersedia')->whereNull('kurir_id')->count()],
                'aktif' => $aktif, 'tersedia' => $aktif ? collect() : Delivery::with('order.customer', 'order.mitra.profile', 'order.layanan', 'komplain')->where('status', 'tersedia')->whereNull('kurir_id')->latest()->take(3)->get()];
        }
        return view('dashboard', $v);
    }
}
