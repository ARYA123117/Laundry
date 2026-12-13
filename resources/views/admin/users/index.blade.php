@extends('layouts.app')
@section('title','Pengguna')
@section('content')
@php($f=request('role','semua'))@php($pk=request('paket'))@php($stt=request('status'))
@php($qs=fn(array $o=[])=>array_filter(array_merge(['role'=>request('role'),'paket'=>request('paket'),'status'=>request('status'),'q'=>request('q')],$o)))
@include('_head',['t'=>'Kelola pengguna','s'=>'Tambah, ubah, atau nonaktifkan akun customer, mitra, dan kurir.','a'=>'<a href="'.route('pengguna.create').'" class="btn btn-k text-sm">+ Tambah pengguna</a>'])

{{-- Filter: peran, pencarian, lalu saringan tambahan --}}
<div class="flex flex-wrap items-center justify-between gap-3">
 <div class="inline-flex gap-1 rounded-full bg-white border border-sky-200 p-1">
  @foreach(['semua'=>['Semua',$hitung->sum()],'customer'=>['Customer',$hitung['customer']??0],'mitra'=>['Mitra',$hitung['mitra']??0],'kurir'=>['Kurir',$hitung['kurir']??0]] as $k=>[$l,$n])
   <a href="{{ route('pengguna.index',$qs(['role'=>$k==='semua'?null:$k])) }}" class="rounded-full px-4 py-1.5 text-sm font-bold transition {{ $f===$k?'bg-[#0c2b3d] text-white':'text-slate-600 hover:bg-sky-50' }}">{{ $l }} <span class="opacity-60 font-semibold">{{ $n }}</span></a>
  @endforeach
 </div>
 <form class="flex gap-2">@foreach(['role','paket','status'] as $h)<input type="hidden" name="{{ $h }}" value="{{ request($h) }}">@endforeach
  <input class="inp !w-60 !py-2" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email"><button class="btn btn-o text-sm !py-2">Cari</button></form>
</div>
<div class="flex flex-wrap items-center gap-2 mt-3 mb-4 text-sm">
 <span class="text-xs font-bold uppercase tracking-wide muted mr-1">Saring</span>
 <a href="{{ route('pengguna.index',$qs(['paket'=>null,'status'=>null])) }}" class="pill !text-xs !px-3 !py-1.5 {{ !$pk&&!$stt?'bg-slate-200 text-slate-800':'bg-white border border-sky-200 text-slate-600' }}">Semua</a>
 @if(in_array($f,['semua','customer']))
 <a href="{{ route('pengguna.index',$qs(['paket'=>'premium','status'=>null])) }}" class="pill !text-xs !px-3 !py-1.5 {{ $pk==='premium'?'bg-amber-400 text-amber-950':'bg-amber-50 text-amber-900 border border-amber-200' }}">★ Premium {{ $jumlahPremium }}</a>
 <a href="{{ route('pengguna.index',$qs(['paket'=>'reguler','status'=>null])) }}" class="pill !text-xs !px-3 !py-1.5 {{ $pk==='reguler'?'bg-slate-200 text-slate-800':'bg-white border border-sky-200 text-slate-600' }}">Reguler {{ $jumlahReguler }}</a>
 @endif
 <a href="{{ route('pengguna.index',$qs(['status'=>'menunggu','paket'=>null])) }}" class="pill !text-xs !px-3 !py-1.5 {{ $stt==='menunggu'?'bg-rose-500 text-white':'bg-white border border-sky-200 text-slate-600' }}">Nonaktif / menunggu {{ $menunggu }}</a>
</div>

<div class="card !p-0">
 <div class="hidden md:grid grid-cols-[minmax(0,1.7fr)_110px_minmax(0,1.2fr)_150px] gap-4 px-5 py-3 text-[11px] font-bold uppercase tracking-wider muted bg-sky-50 rounded-t-[1.25rem]"><span>Pengguna</span><span>Peran</span><span>Status</span><span class="text-right">Aksi</span></div>
 <div class="divide-y divide-sky-100">
 @forelse($users as $x)
  @php($ps=$x->role==='customer'?$x->premiumStatus():'bukan')
  @php($nama=$x->role==='mitra'&&$x->profile?$x->profile->nama_toko:$x->name)
  <div class="grid grid-cols-[minmax(0,1fr)_auto] md:grid-cols-[minmax(0,1.7fr)_110px_minmax(0,1.2fr)_150px] gap-x-4 gap-y-2 items-center px-5 py-4 border-l-4 {{ $ps==='aktif'?'border-amber-400':($ps==='dihentikan'?'border-rose-300':'border-transparent') }}">
   <div class="flex items-center gap-3 min-w-0">
    <span class="relative flex-none"><span class="av !w-11 !h-11 {{ $ps==='dihentikan'?'opacity-50':'' }}">{{ strtoupper(substr($nama,0,1)) }}</span>@if($ps==='aktif')<span class="absolute -top-1 -right-1 h-5 w-5 rounded-full bg-amber-400 text-white text-[11px] grid place-items-center shadow" title="Premium aktif">★</span>@endif</span>
    <div class="min-w-0"><b class="block truncate">{{ $nama }}</b><span class="block text-sm muted truncate">{{ $x->email }}@if($x->phone) · {{ $x->phone }}@endif</span></div>
   </div>
   <div class="hidden md:block"><span class="pill bg-sky-100 text-sky-900 capitalize">{{ $x->role }}</span></div>
   <div class="col-span-2 md:col-span-1 order-3 md:order-none text-sm">
    <span class="inline-flex items-center gap-2 font-semibold"><i class="h-2 w-2 rounded-full {{ $x->aktif?'bg-emerald-500':'bg-amber-500' }}"></i>{{ $x->aktif?'Aktif':'Nonaktif' }}<span class="md:hidden pill bg-sky-100 text-sky-900 capitalize !font-semibold">{{ $x->role }}</span></span>
    @if($x->role==='customer')
     @if($ps==='aktif')<span class="block text-xs text-amber-700 font-semibold mt-0.5" title="Premium berlaku sampai {{ $x->premium_until->translatedFormat('d M Y') }}">★ Premium · s.d. {{ $x->premium_until->translatedFormat('d M Y') }} · sisa {{ $x->kuotaSisa() }} gratis</span>
     @elseif($ps==='dihentikan')<span class="block text-xs text-rose-700 font-semibold mt-0.5" title="Akun nonaktif, jadi premium berhenti. Berlaku lagi bila akun diaktifkan sebelum {{ $x->premium_until->translatedFormat('d M Y') }}.">⏸ Premium dihentikan</span>
     @elseif($ps==='berakhir')<span class="block text-xs muted mt-0.5">Premium berakhir {{ $x->premium_until->translatedFormat('d M Y') }}</span>
     @else<span class="block text-xs muted mt-0.5">Reguler</span>@endif
    @elseif($x->role==='mitra'&&$x->profile)<span class="block text-xs muted mt-0.5">Toko: {{ $x->profile->status() }}</span>@endif
   </div>
   <div class="flex items-center justify-end gap-2">
    <a href="{{ route('pengguna.edit',$x) }}" class="btn btn-o text-xs !py-1.5">Ubah</a>
    <details class="mn relative">
     <summary class="list-none cursor-pointer h-9 w-9 grid place-items-center rounded-full border border-sky-200 bg-white hover:bg-sky-50 text-lg leading-none select-none" aria-label="Aksi lainnya">⋯</summary>
     <div class="absolute right-0 top-full mt-2 z-30 w-56 rounded-2xl bg-white border border-sky-100 shadow-xl p-1.5">
      <form method="post" action="{{ route('pengguna.aktif',$x) }}">@csrf<button class="w-full text-left px-3 py-2 rounded-xl text-sm hover:bg-sky-50">{{ $x->aktif?'Nonaktifkan akun':'Aktifkan akun' }}</button></form>
      @if($x->role==='mitra'&&$x->profile)<form method="post" action="{{ route('pengguna.blokir',$x) }}">@csrf<button class="w-full text-left px-3 py-2 rounded-xl text-sm hover:bg-sky-50">{{ $x->profile->diblokir?'Tampilkan toko':'Sembunyikan toko' }}</button></form>@endif
      <div class="my-1 border-t border-sky-100"></div>
      <form method="post" action="{{ route('pengguna.destroy',$x) }}" onsubmit="return confirm('Hapus {{ $x->name }}? Tindakan ini permanen.')">@csrf @method('DELETE')<button class="w-full text-left px-3 py-2 rounded-xl text-sm text-rose-600 font-semibold hover:bg-rose-50">Hapus pengguna</button></form>
     </div>
    </details>
   </div>
  </div>
 @empty<p class="p-14 text-center muted">Tidak ada pengguna yang cocok dengan saringan ini.</p>@endforelse
 </div>
</div>
<div class="mt-5">{{ $users->links() }}</div>
@push('js')<script>document.addEventListener('click',e=>document.querySelectorAll('details.mn[open]').forEach(d=>{if(!d.contains(e.target))d.open=false}));document.addEventListener('keydown',e=>{if(e.key==='Escape')document.querySelectorAll('details.mn[open]').forEach(d=>d.open=false)})</script>@endpush
@endsection
