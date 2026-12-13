@php($sisa=$u->kuotaSisa())@php($kuota=\App\Models\Setting::g('premium_kuota'))
<div class="grid xl:grid-cols-3 gap-4">
 <div class="xl:col-span-2 card !p-6" style="background:linear-gradient(100deg,rgba(8,44,70,.92),rgba(8,44,70,.45)),url(https://images.unsplash.com/photo-1617811449482-31093c8cee16?auto=format&fit=crop&w=1200&q=70) center/cover;color:#fff;border:0">
  <p class="text-sm opacity-80">Cucian numpuk?</p><h2 class="text-3xl font-extrabold mt-1 max-w-md leading-tight">Pilih mitra, kurir yang jemput.</h2>
  <a href="{{ route('orders.create') }}" class="btn mt-5">+ Pesan laundry</a></div>
 <div class="card"><div class="flex justify-between items-start"><div><h2 class="font-bold text-lg">Premium</h2><p class="text-sm muted">Antar jemput gratis</p></div><span class="pill {{ $u->premiumAktif()?'bg-emerald-100 text-emerald-800':'bg-slate-100 text-slate-600' }}">{{ $u->premiumAktif()?'Aktif':'Belum aktif' }}</span></div>
  <div class="flex items-center gap-4 mt-4"><svg width="86" height="86" viewBox="0 0 80 80"><circle cx="40" cy="40" r="34" fill="none" stroke="#d6e9f1" stroke-width="8"/><circle cx="40" cy="40" r="34" fill="none" stroke="#1ba6c0" stroke-width="8" stroke-linecap="round" stroke-dasharray="213.6" stroke-dashoffset="{{ 213.6*(1-($u->premiumAktif()&&$kuota?$sisa/$kuota:0)) }}" transform="rotate(-90 40 40)"/><text x="40" y="46" text-anchor="middle" font-size="22" font-weight="800" fill="#0c2b3d">{{ $sisa }}</text></svg>
   <div class="text-sm"><b>{{ $sisa }} dari {{ $kuota }}</b> kuota tersisa bulan ini.@if($u->premiumAktif())<div class="muted text-xs mt-1">Berlaku s.d. {{ $u->premium_until->translatedFormat('d M Y') }}</div>@endif</div></div>
  <a href="{{ route('premium') }}" class="btn btn-o text-sm mt-4">{{ $u->premiumAktif()?'Kelola premium':'Lihat paket premium' }}</a></div>
</div>
<div class="flex justify-between items-end mt-8 mb-3"><div><h2 class="font-bold text-xl">Katalog mitra laundry</h2><p class="text-sm muted">Klik mitra untuk langsung memesan di sana.</p></div><a href="{{ route('katalog') }}" class="text-sm ul">Lihat semua</a></div>
<div class="mgrid">@foreach($katalog as $m)@include('katalog._card')@endforeach</div>
<div class="mt-4">@include('dash._stats',['items'=>[['Total pesanan',$stat['total'],'','M5 4h14v16H5zM9 9h6M9 13h6'],['Sedang berjalan',$stat['proses'],'','M12 7v5l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z'],['Selesai',$stat['selesai'],'','M5 12l4 4 10-10'],['Total belanja',$stat['belanja'],'Rp ','M3 7h16a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2zM3 7l2-3h12']]])</div>
<div class="card mt-4"><h2 class="font-bold text-lg">Pesanan aktif</h2>
 @if($aktif)<div class="flex flex-wrap justify-between items-center gap-2 mt-4"><div><b>{{ $aktif->kode }}</b><div class="text-sm muted">{{ $aktif->mitra->profile->nama_toko }} · {{ $aktif->layanan->nama }} · {{ $aktif->berat_final ?? $aktif->berat_estimasi }} kg</div></div>@include('_badge',['s'=>$aktif->status])</div>
  <div class="mt-7">@include('orders._steps',['order'=>$aktif])</div><a href="{{ route('orders.show',$aktif) }}" class="btn btn-o text-sm mt-6">Lacak pesanan</a>
 @else<div class="text-center py-10"><p class="muted">Belum ada pesanan berjalan.</p><a href="{{ route('orders.create') }}" class="btn mt-4">Pesan laundry sekarang</a></div>@endif</div>
<div class="flex justify-between items-center mt-8 mb-3"><h2 class="font-bold text-xl">Riwayat terbaru</h2><a href="{{ route('orders.index') }}" class="text-sm ul">Lihat semua</a></div>
@include('orders._list',['orders'=>$recent])
