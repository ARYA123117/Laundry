<div class="card !p-0 overflow-hidden hidden md:block"><table class="w-full text-sm">
 <thead class="text-left text-[11px] uppercase tracking-wider muted bg-sky-50"><tr><th class="p-4">Pesanan</th><th>Mitra · Layanan</th><th>Total</th><th class="pr-4">Status</th></tr></thead>
 <tbody>@forelse($orders as $o)
 <tr class="border-t border-sky-100 hover:bg-sky-50/70 transition cursor-pointer" onclick="location='{{ route('orders.show',$o) }}'">
  <td class="p-4"><a href="{{ route('orders.show',$o) }}" class="font-bold">{{ $o->kode }}</a><div class="text-xs muted">{{ $o->nama_pemesan }} · {{ $o->created_at?->diffForHumans() }}</div></td>
  <td>{{ $o->mitra?->profile?->nama_toko ?? $o->mitra?->name ?? '-' }}<div class="text-xs muted">{{ $o->layanan?->nama ?? '-' }} · {{ $o->berat_final ?? $o->berat_estimasi }} kg · {{ $o->metode==='antar_jemput'?'Antar jemput':'Antar sendiri' }}</div></td>
  <td class="font-semibold whitespace-nowrap">@rp($o->total)</td>
  <td class="pr-4">@include('_badge',['s'=>$o->status])</td></tr>
 @empty<tr><td colspan="4" class="p-12 text-center muted">Belum ada pesanan.</td></tr>@endforelse</tbody></table></div>
<div class="md:hidden grid gap-3">
@forelse($orders as $o)
<a href="{{ route('orders.show',$o) }}" class="card">
 <div class="flex justify-between items-start gap-2"><div><b>{{ $o->kode }}</b><div class="text-xs muted">{{ $o->nama_pemesan }} · {{ $o->created_at?->diffForHumans() }}</div></div>@include('_badge',['s'=>$o->status])</div>
 <div class="text-sm mt-3">{{ $o->mitra?->profile?->nama_toko ?? $o->mitra?->name ?? '' }} · {{ $o->layanan?->nama ?? '-' }} · {{ $o->berat_final ?? $o->berat_estimasi }} kg · <b>@rp($o->total)</b></div>
</a>
@empty<div class="card text-center py-10 muted">Belum ada pesanan.</div>@endforelse
</div>
