@extends('layouts.app')
@section('title','Komplain')
@section('content')
@include('_head',['t'=>'Komplain','s'=>match($u->role){'customer'=>'Masalah dengan pesananmu dan statusnya.','mitra'=>'Setujui atau tolak komplain pada pesanan tokomu.','admin'=>'Pantau komplain. Admin memutuskan hanya bila customer banding atas penolakan mitra.'}])
<div class="space-y-5">
@forelse($items as $k)
@php($st=['diajukan'=>'bg-amber-100 text-amber-800','banding'=>'bg-violet-100 text-violet-800','disetujui'=>'bg-sky-100 text-sky-900','ditolak'=>'bg-rose-100 text-rose-800','selesai'=>'bg-emerald-100 text-emerald-800'][$k->status])
<div class="card !p-0 overflow-hidden">
 {{-- Kepala: jenis masalah, status, waktu --}}
 <div class="flex flex-wrap items-center justify-between gap-2 px-6 pt-5">
  <div class="flex items-center gap-2 flex-wrap"><b class="text-lg">{{ $k->label() }}</b><span class="pill {{ $st }}">{{ \App\Models\Komplain::STATUS[$k->status] }}</span></div>
  <span class="text-xs muted">{{ $k->created_at?->diffForHumans() }}</span>
 </div>
 {{-- Identitas: tiga kolom jelas --}}
 <dl class="grid sm:grid-cols-3 gap-x-6 gap-y-2 px-6 mt-4 text-sm">
  <div><dt class="text-[11px] uppercase tracking-wide muted">Pesanan</dt><dd><a class="ul font-bold" style="color:var(--ink)" href="{{ route('orders.show',$k->order_id) }}">{{ $k->order?->kode ?? '-' }}</a></dd></div>
  <div><dt class="text-[11px] uppercase tracking-wide muted">Customer</dt><dd class="font-semibold">{{ $k->customer?->name ?? '-' }}</dd></div>
  <div><dt class="text-[11px] uppercase tracking-wide muted">Mitra</dt><dd class="font-semibold">{{ $k->mitra?->profile?->nama_toko ?? $k->mitra?->name ?? '-' }}</dd></div>
 </dl>
 {{-- Isi keluhan + foto --}}
 <div class="grid md:grid-cols-[1fr_200px] gap-5 px-6 mt-4">
  <p class="text-sm leading-relaxed rounded-2xl bg-slate-50 px-4 py-3">{{ $k->deskripsi }}</p>
  @if($k->foto)<img src="{{ asset('storage/'.$k->foto) }}" class="rounded-2xl w-full max-h-40 object-cover border border-sky-100" alt="Bukti">@endif
 </div>
 {{-- Tanggapan para pihak --}}
 @if($k->catatan_mitra||$k->banding_alasan||$k->catatan_admin)
 <div class="px-6 mt-4 grid gap-2">
  @if($k->catatan_mitra)<div class="rounded-xl border-l-4 border-sky-400 bg-sky-50 px-4 py-2.5 text-sm"><b>Catatan mitra:</b> {{ $k->catatan_mitra }}</div>@endif
  @if($k->banding_alasan)<div class="rounded-xl border-l-4 border-violet-400 bg-violet-50 px-4 py-2.5 text-sm"><b>Alasan banding customer:</b> {{ $k->banding_alasan }}</div>@endif
  @if($k->catatan_admin)<div class="rounded-xl border-l-4 border-emerald-400 bg-emerald-50 px-4 py-2.5 text-sm"><b>Catatan admin:</b> {{ $k->catatan_admin }}</div>@endif
 </div>
 @endif
 <div class="px-6 pb-6">
 @if($k->kirimUlang()&&in_array($k->status,['disetujui','selesai']))
 @php($a=$k->ambil?->status)@php($b=$k->antar?->status)
 <ol class="sp mt-6">@foreach([['Disetujui',true],['Barang diambil',$a==='selesai'],['Barang benar siap',in_array($b,['tersedia','diambil','selesai'])],['Diantar ke customer',$b==='selesai']] as $i=>[$l,$on])<li class="{{ $on?'d':'' }}"><i></i><span>{{ $l }}</span></li>@endforeach</ol>
 <p class="text-xs muted mt-3">Ongkos kurir (ambil dan antar ulang) ditalangi mitra dan dipotong dari pendapatan toko. Customer tidak dikenai biaya.</p>@endif
 @if($u->role==='mitra'&&$k->mitra_id===$u->id&&$k->status==='diajukan')
 <form method="post" action="{{ route('komplain.putuskan',$k) }}" class="mt-5 rounded-2xl border border-dashed border-[#9fcfe0] p-4 grid md:grid-cols-[1fr_3fr_auto] gap-3 items-end">@csrf
  <div><label class="l !mt-0">Keputusan</label><select name="keputusan" class="inp"><option value="setuju">Setujui</option><option value="tolak">Tolak</option></select></div>
  <div><label class="l !mt-0">Catatan untuk customer</label><input name="catatan" class="inp" placeholder="Opsional"></div><button class="btn btn-k">Simpan</button>
  @if($k->kirimUlang())<p class="text-xs muted md:col-span-3">Jika disetujui, kurir mengambil lalu mengantar ulang barang. Ongkos kurir dua perjalanan (± @rp(2*$k->feePerJalan())) ditalangi dan dipotong dari pendapatan tokomu.</p>@endif</form>@endif
@if($u->role==='customer'&&$k->customer_id===$u->id&&$k->status==='ditolak'&&!$k->banding_alasan)
 <form method="post" action="{{ route('komplain.banding',$k) }}" class="mt-5 rounded-2xl border border-dashed border-violet-300 p-4 grid md:grid-cols-[1fr_auto] gap-3 items-end">@csrf
  <div><label class="l !mt-0">Tidak setuju dengan keputusan mitra? Ajukan banding ke admin (sekali)</label><input name="alasan" class="inp" minlength="10" maxlength="500" required placeholder="Jelaskan alasan bandingmu"></div><button class="btn btn-o">Ajukan banding</button></form>@endif
 @if($u->role==='admin'&&$k->status==='banding')
 <form method="post" action="{{ route('komplain.admin',$k) }}" class="mt-5 rounded-2xl border border-dashed border-violet-300 p-4 grid md:grid-cols-[1fr_3fr_auto] gap-3 items-end">@csrf
  <div><label class="l !mt-0">Keputusan admin (final)</label><select name="keputusan" class="inp"><option value="setuju">Setujui banding</option><option value="tolak">Tolak banding</option></select></div>
  <div><label class="l !mt-0">Catatan</label><input name="catatan" class="inp" placeholder="Opsional"></div><button class="btn btn-k">Putuskan</button>
  <p class="text-xs muted md:col-span-3">Jika disetujui, ongkos kurir tetap dipotong dari pendapatan mitra.</p></form>@endif
 @if($u->role==='mitra'&&$k->mitra_id===$u->id&&$k->status==='banding')<p class="mt-4 text-sm rounded-xl bg-violet-50 border border-violet-200 px-4 py-3">Customer mengajukan banding. Admin sedang meninjau.</p>@endif
 @if($u->role==='mitra'&&$k->status==='disetujui'&&$k->ambil?->status==='selesai'&&$k->antar?->status==='tertunda')
 <form method="post" action="{{ route('komplain.siap',$k) }}" class="mt-5">@csrf<button class="btn">Barang benar sudah siap diantar</button></form>@endif
 </div>
</div>
@empty<div class="card text-center py-14 muted">Belum ada komplain.</div>@endforelse
</div><div class="mt-5">{{ $items->links() }}</div>
@endsection
