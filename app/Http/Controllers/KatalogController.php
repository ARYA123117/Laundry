<?php
namespace App\Http\Controllers;
use App\Models\{MitraProfile, Order, User};
use App\Support\Biaya;
use Illuminate\Http\Request;
class KatalogController extends Controller {
    public static function items(User $u) {
        $selesai = Order::where('status', 'selesai')->selectRaw('mitra_id, count(*) c')->groupBy('mitra_id')->pluck('c', 'mitra_id');
        return MitraProfile::tersedia()->with('user.layanans')->get()->filter(fn ($p) => $p->user->layanans->count())->map(fn ($p) => (object) [
            'p' => $p, 'ls' => $p->user->layanans, 'min' => $p->user->layanans->min('harga_per_kg'), 'n' => (int) ($selesai[$p->user_id] ?? 0),
            'km' => $u->lat !== null && $p->lat !== null ? Biaya::km($u->lat, $u->lng, $p->lat, $p->lng) : null,
        ])->values();
    }
    public function index(Request $r) {
        $items = self::items(auth()->user());
        if ($r->q) $items = $items->filter(fn ($m) => str_contains(strtolower($m->p->nama_toko.' '.$m->p->alamat), strtolower($r->q)));
        $items = match ($r->sort) {
            'murah' => $items->sortBy('min'), 'populer' => $items->sortByDesc('n'),
            default => $items->sortBy(fn ($m) => $m->km ?? 9999),
        };
        return view('katalog', ['items' => $items->values()]);
    }
}
