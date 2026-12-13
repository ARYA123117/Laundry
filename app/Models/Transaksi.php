<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Transaksi extends Model {
    protected $guarded = [];
    const LABEL = ['pendapatan_mitra' => 'Pendapatan laundry', 'komisi' => 'Komisi mitra', 'langganan' => 'Langganan premium', 'subsidi' => 'Subsidi ongkir premium', 'ongkir' => 'Ongkos kirim', 'potongan_komplain' => 'Potongan komplain', 'subsidi_komplain' => 'Biaya komplain (admin)'];
    public function order() { return $this->belongsTo(Order::class); }
    public static function untuk(User $u) { $q = static::where('peran', $u->role); return $u->role === 'admin' ? $q : $q->where('user_id', $u->id); }
    public static function series($q, int $days = 14) {
        $g = (clone $q)->where('created_at', '>=', now()->subDays($days - 1)->startOfDay())->get()->groupBy(fn ($t) => $t->created_at->format('Y-m-d'));
        return collect(range($days - 1, 0))->map(fn ($d) => ['l' => now()->subDays($d)->format('d/m'), 'n' => (int) $g->get(now()->subDays($d)->format('Y-m-d'), collect())->sum('jumlah')]);
    }
}
