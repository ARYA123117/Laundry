@php($c=['selesai'=>'bg-emerald-100 text-emerald-800','ditolak'=>'bg-rose-100 text-rose-800','dibatalkan'=>'bg-rose-100 text-rose-800','menunggu'=>'bg-amber-100 text-amber-800'][$s] ?? 'bg-sky-100 text-sky-900')
<span class="pill {{ $c }}">{{ \App\Models\Order::LABEL[$s] }}</span>
