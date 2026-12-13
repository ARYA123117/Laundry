@if(!$profile->lat)<div class="mb-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 px-5 py-4 text-sm">Lokasi tokomu belum diatur, jadi belum tampil ke customer. <a href="{{ route('toko') }}" class="font-bold underline">Atur sekarang</a></div>@endif
@if($profile->diblokir)<div class="mb-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 px-5 py-4 text-sm">Tokomu dinonaktifkan sementara oleh admin dan tidak tampil ke customer.</div>@endif
<div class="grid xl:grid-cols-3 gap-4">
 <div class="xl:col-span-2">@include('dash._hero',['label'=>'Total pendapatan (setelah komisi)','total'=>$total,'bulan'=>$bulan,'series'=>$series])</div>
 <div class="card"><h2 class="font-bold text-lg">Status toko</h2><p class="text-sm muted">{{ $profile->nama_toko }}</p>
  <div class="flex items-center justify-between mt-5 rounded-2xl bg-sky-50 p-4"><div><b>{{ $profile->status() }}</b><div class="text-xs muted">{{ $profile->buka?'Tampil ke customer':'Disembunyikan dari customer' }}</div></div>
   <form method="post" action="{{ route('toko.buka') }}">@csrf<button class="btn {{ $profile->buka?'btn-o':'' }} text-sm">{{ $profile->buka?'Tandai libur':'Buka toko' }}</button></form></div></div>
</div>
<div class="mt-4">@include('dash._stats',['items'=>[['Total pesanan',$stat['total'],'','M5 4h14v16H5zM9 9h6M9 13h6'],['Sedang diproses',$stat['proses'],'','M12 7v5l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z'],['Selesai',$stat['selesai'],'','M5 12l4 4 10-10'],['Layanan aktif',$stat['layanan'],'','M3 12l9-9h8v8l-9 9z']]])</div>
<div class="card mt-4"><h2 class="font-bold text-lg">Antrian pesanan</h2>
 @forelse($antrian as $o)<div class="mt-4 pb-4 border-b border-sky-100 last:border-0 last:pb-0"><div class="flex justify-between items-center gap-2"><a href="{{ route('orders.show',$o) }}" class="font-bold">{{ $o->kode }}</a>@include('_badge',['s'=>$o->status])</div>
  <div class="text-sm muted">{{ $o->layanan->nama }} · {{ $o->berat_final ?? $o->berat_estimasi }} kg · {{ $o->nama_pemesan }} · {{ $o->metode==='antar_jemput'?'Antar jemput':'Antar sendiri' }}</div>@include('orders._actions',['order'=>$o,'bare'=>true])</div>
 @empty<p class="muted text-center py-10">Belum ada pesanan masuk.</p>@endforelse</div>
<div class="card mt-4"><h2 class="font-bold text-lg">Bukti cucian sampai ke customer</h2><p class="text-sm muted">Foto dari kurir setelah cucian diantar. Klik untuk memperbesar.</p>
 <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
 @forelse($bukti as $b)<div class="rounded-2xl border border-sky-100 overflow-hidden"><a href="{{ asset('storage/'.$b->bukti) }}" target="_blank"><img src="{{ asset('storage/'.$b->bukti) }}" class="h-44 w-full object-cover" alt="Bukti"></a>
  <div class="p-3 text-sm"><a href="{{ route('orders.show',$b->order_id) }}" class="font-bold">{{ $b->order?->kode }}</a>@if($b->tipe==='tukar_antar')<span class="pill bg-rose-100 text-rose-800 ml-1">Komplain</span>@endif<div class="muted">{{ $b->order?->customer?->name ?? $b->order?->nama_pemesan }} · kurir {{ $b->kurir?->name ?? '-' }}</div><div class="text-xs muted">{{ $b->selesai_at?->translatedFormat('d M Y, H:i') }}</div></div></div>
 @empty<p class="muted lg:col-span-3 text-center py-8">Belum ada bukti pengantaran.</p>@endforelse</div></div>
