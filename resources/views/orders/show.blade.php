@extends('layouts.app')
@section('title',$order->kode)
@section('content')
@php($aj=$order->metode==='antar_jemput')@php($s=$order->status)@php($pf=$order->mitra?->profile)
@php($hint=match(true){
 $s==='menunggu'=>'Menunggu mitra mengonfirmasi pesanan.',
 !$aj&&$s==='diterima'=>'Antar cucianmu sendiri ke toko: '.($pf?->alamat ?? $order->mitra?->alamat ?? '-'),
 $aj&&$s==='diterima'=>'Pesanan diterima. Menunggu kurir menjemput cucian.',
 $s==='dijemput'&&$order->pickup?->status==='selesai'=>'Cucian sudah tiba di mitra dan akan segera dicuci.',
 $s==='dijemput'=>'Kurir sedang membawa cucian ke mitra.',
 $s==='dicuci'=>'Cucian sedang dicuci.',
 !$aj&&$s==='siap'=>'Cucian selesai. Silakan ambil di toko.',
 $aj&&$s==='siap'=>'Cucian selesai. Menunggu kurir mengantar.',
 $s==='diantar'=>'Kurir sedang mengantar cucian ke alamatmu.',
 $s==='selesai'=>'Pesanan selesai.',
 default=>''})
<a href="{{ route('orders.index') }}" class="text-sm muted">← Kembali ke pesanan</a>
<div class="card mt-3">
 <div class="flex flex-wrap justify-between gap-2 items-start"><div><h1 class="text-3xl font-extrabold">{{ $order->kode }}</h1><p class="text-sm muted">Dibuat {{ $order->created_at->translatedFormat('d F Y, H:i') }} · {{ $aj?'Antar jemput':'Antar sendiri' }}</p></div>@include('_badge',['s'=>$s])</div>
 <div class="mt-8">@include('orders._steps')</div>
 @if($hint)<p class="mt-5 rounded-xl bg-sky-50 px-4 py-3 text-sm">{{ $hint }}</p>@endif
 @unless(in_array($s,['ditolak','dibatalkan']))
 @php($lunas=$order->pembayaranLunas())
 <div class="mt-5 rounded-2xl border p-4 {{ $lunas?'border-emerald-200 bg-emerald-50':'border-amber-200 bg-amber-50' }}">
  @if($lunas)<div class="flex flex-wrap items-center gap-2"><span class="pill bg-emerald-100 text-emerald-800">Lunas</span><b>@rp($lunas->jumlah)</b><span class="text-sm muted">via {{ strtoupper(str_replace('_',' ',$lunas->metode ?? 'Midtrans')) }} · {{ $lunas->dibayar_at?->translatedFormat('d M Y, H:i') }}</span></div>
  @elseif(in_array($s,['dicuci','siap']))
   @if($u->role==='customer'&&$order->customer_id===$u->id)
    <div class="flex flex-wrap items-center justify-between gap-3"><div><b>Total yang harus dibayar: @rp($order->total)</b><div class="text-sm muted">Laundry @rp($order->harga_layanan) + ongkir @rp($order->ongkir). {{ $aj?'Kurir baru mengantar cucianmu setelah pembayaran lunas.':'Cucian diserahkan di toko setelah pembayaran lunas.' }}</div></div>
     <button type="button" class="btn btn-k" onclick="bayar('{{ route('orders.bayar',$order) }}',this)">Bayar sekarang</button></div>
    <p class="text-xs muted mt-2">Mode uji (Midtrans Sandbox): tidak ada uang sungguhan yang dipindahkan.</p>
    @include('_snap')
   @else<b>Menunggu pembayaran customer</b><div class="text-sm muted">{{ $aj?'Kurir baru bisa mengantar setelah pembayaran lunas.':'Jangan serahkan cucian sebelum pembayaran lunas.' }}</div>@endif
  @else<div class="text-sm"><b>Belum waktunya membayar.</b> <span class="muted">Total final dihitung setelah cucian ditimbang mitra, lalu pembayaran dibuka.</span></div>@endif
 </div>
 @endunless
 @php($terkirim=$order->deliveries->first(fn($d)=>in_array($d->tipe,['antar','tukar_antar'])&&$d->status==='selesai'&&$d->bukti))
 @if($terkirim&&in_array($u->role,['mitra','admin']))<div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 flex flex-wrap gap-4 items-center"><a href="{{ asset('storage/'.$terkirim->bukti) }}" target="_blank"><img src="{{ asset('storage/'.$terkirim->bukti) }}" class="rounded-xl h-28 w-28 object-cover border border-emerald-200" alt="Bukti sampai"></a><div class="text-sm"><b class="text-emerald-900">Cucian sudah sampai ke customer</b><div class="muted mt-1">Diantar oleh {{ $terkirim->kurir?->name ?? 'kurir' }} · {{ $terkirim->selesai_at?->translatedFormat('d M Y, H:i') }}</div><div class="muted">Foto bukti dari kurir, klik untuk memperbesar.</div></div></div>@endif
 @include('orders._actions')
 @if($u->role==='customer'&&$order->bisaKomplain())<div class="mt-5 flex flex-wrap items-center gap-3 border-t border-sky-100 pt-5"><a href="{{ route('komplain.create',$order) }}" class="btn btn-o text-sm">Ada masalah? Ajukan komplain</a><span class="text-xs muted">Barang tertukar atau belum bersih: ambil dan antar ulang gratis (satu komplain per pesanan).</span></div>@endif
 @foreach($order->komplains as $kp)<a href="{{ route('komplain.index') }}" class="mt-4 block rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-sm"><b>Komplain: {{ $kp->label() }}</b> · {{ \App\Models\Komplain::STATUS[$kp->status] }} →</a>@endforeach
</div>
<div class="grid lg:grid-cols-3 gap-4 mt-4">
 <div class="card lg:col-span-2" style="view-transition-name:ord"><h2 class="font-bold text-lg mb-3">Rincian</h2>
  <dl class="grid grid-cols-2 gap-y-3 text-sm">
   <dt class="muted">Layanan</dt><dd>{{ $order->layanan?->nama ?? '-' }} · @rp($order->tarif_kg)/kg</dd>
   <dt class="muted">Berat</dt><dd>{{ $order->berat_final ?? $order->berat_estimasi }} kg @if(!$order->berat_final)<span class="muted">(estimasi)</span>@endif</dd>
   <dt class="muted">Harga laundry</dt><dd>@rp($order->harga_layanan)</dd>
   @if($aj)<dt class="muted">Ongkos antar jemput</dt><dd>@if($order->gratis_ongkir)<span class="pill bg-emerald-100 text-emerald-800">Gratis · Premium</span> <s class="muted">@rp(2*$order->ongkir_leg)</s>@else @rp($order->ongkir) @endif<span class="text-xs muted block">{{ $order->jarak_km }} km · @rp($order->ongkir_leg) × 2 perjalanan</span></dd>
   <dt class="muted">Alamat jemput</dt><dd>{{ $order->alamat }}</dd>@endif
   <dt class="muted">Catatan</dt><dd>{{ $order->catatan ?: '-' }}</dd>
   <dt class="font-bold pt-3 border-t border-sky-100">Total</dt><dd class="font-extrabold text-xl pt-3 border-t border-sky-100">@rp($order->total)</dd>
  </dl>
  @php($lbl=['jemput'=>'penjemputan cucian','antar'=>'pengantaran ke customer','tukar_ambil'=>'pengambilan barang komplain','tukar_antar'=>'pengantaran barang pengganti'])
  @foreach($order->deliveries->where('bukti') as $dv)<div class="mt-5"><div class="text-xs muted mb-2">Bukti {{ $lbl[$dv->tipe] ?? $dv->tipe }} · {{ $dv->kurir?->name }} · {{ $dv->selesai_at?->translatedFormat('d M Y H:i') }}</div><a href="{{ asset('storage/'.$dv->bukti) }}" target="_blank"><img src="{{ asset('storage/'.$dv->bukti) }}" class="rounded-2xl max-h-64 border border-sky-100" alt="Bukti"></a></div>@endforeach
 </div>
 <div class="card space-y-4"><h2 class="font-bold text-lg">Pihak terkait</h2>
  @foreach([['Pemesan',$order->nama_pemesan,$order->telepon],['Mitra',$pf?->nama_toko ?? $order->mitra?->name,$order->mitra?->phone],['Kurir jemput',$order->deliveries->firstWhere('tipe','jemput')?->kurir?->name,null],['Kurir antar',$order->deliveries->firstWhere('tipe','antar')?->kurir?->name,null]] as [$r,$n,$p])
  @if($r==='Pemesan'||$r==='Mitra'||$aj)<div class="flex items-center gap-3"><span class="av">{{ $n?strtoupper(substr($n,0,1)):'?' }}</span><div><div class="text-xs muted">{{ $r }}</div><b class="text-sm">{{ $n ?? 'Belum ada' }}</b>@if($p)<div class="text-xs muted">{{ $p }}</div>@endif</div></div>@endif
  @endforeach
 </div>
</div>
@endsection
