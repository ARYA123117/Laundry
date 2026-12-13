<a href="{{ route('orders.create',['mitra'=>$m->p->id]) }}" class="mc rvc group">
 <div class="mc-img" style="background-image:url({{ $m->p->fotoUrl(800) }})"></div><div class="mc-sh"></div>
 <div class="absolute top-3 left-3 flex gap-2"><span class="pill bg-emerald-400 text-emerald-950">Buka</span>@if($m->km!==null)<span class="pill bg-white/90 text-[#0c2b3d]">{{ number_format($m->km,1,',','.') }} km</span>@endif</div>
 <div class="absolute inset-x-0 bottom-0 p-4 text-white">
  <div class="font-bold text-lg leading-tight">{{ $m->p->nama_toko }}</div><div class="text-xs opacity-85 mt-0.5 truncate">{{ $m->p->alamat }}</div>
  <div class="flex flex-wrap gap-1.5 mt-3">@foreach($m->ls->take(3) as $l)<span class="text-[11px] bg-white/20 backdrop-blur rounded-full px-2.5 py-0.5">{{ $l->nama }}</span>@endforeach</div>
  <div class="flex justify-between items-end mt-3"><div><div class="text-[11px] opacity-75">Mulai dari</div><div class="font-extrabold text-xl">@rp($m->min)<span class="text-xs font-medium opacity-80">/kg</span></div></div>
   <span class="mc-go">Pesan di sini →</span></div>
  @if($m->n)<div class="text-[11px] opacity-75 mt-2">{{ $m->n }} pesanan selesai</div>@endif
 </div>
</a>
