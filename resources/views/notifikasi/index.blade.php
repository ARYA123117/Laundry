@extends('layouts.app')
@section('title','Notifikasi')
@section('content')
@php($ik=['pesanan'=>'🧺','kurir'=>'🛵','komplain'=>'⚠️','uang'=>'💰','akun'=>'👤','info'=>'🔔'])
@php($aksi='<div class="flex flex-wrap gap-2"><form method="post" action="'.route('notifikasi.baca').'">'.csrf_field().'<button class="btn btn-o text-sm">Tandai semua dibaca</button></form><form method="post" action="'.route('notifikasi.hapusdibaca').'">'.csrf_field().'<button class="btn btn-o text-sm">Hapus yang sudah dibaca</button></form></div>')
@include('_head',['t'=>'Notifikasi','s'=>'Kabar terbaru tentang pesanan, tugas, dan komplain.','a'=>$aksi])
<div class="flex gap-2 mb-4">
 <a href="{{ route('notifikasi.index') }}" class="pill {{ $filter==='semua'?'bg-[#0c2b3d] text-white':'bg-white border border-[#dcecf3]' }} !text-sm !px-4 !py-1.5">Semua</a>
 <a href="{{ route('notifikasi.index',['f'=>'baru']) }}" class="pill {{ $filter==='baru'?'bg-[#0c2b3d] text-white':'bg-white border border-[#dcecf3]' }} !text-sm !px-4 !py-1.5">Belum dibaca @if($belum)<span class="ml-1 rounded-full bg-[#ffcf33] text-[#0c2b3d] px-2 text-xs font-extrabold">{{ $belum }}</span>@endif</a>
</div>
<div class="space-y-2">
@forelse($items as $n)
<div class="card !py-4 flex gap-4 items-start {{ $n->dibaca_at?'':'ring-2 ring-[#1ba6c0]/40' }}">
 <span class="h-10 w-10 rounded-xl bg-[#e3f4f9] grid place-items-center flex-none text-lg">{{ $ik[$n->jenis()] ?? $ik['info'] }}</span>
 <a href="{{ route('notifikasi.buka',$n) }}" class="min-w-0 flex-1 block">
  <b class="block">{{ $n->judul }}@unless($n->dibaca_at)<span class="ml-2 inline-block h-2 w-2 rounded-full bg-[#1ba6c0] align-middle"></span>@endunless</b>
  @if($n->isi)<span class="text-sm muted block mt-0.5">{{ $n->isi }}</span>@endif
  <span class="text-xs muted block mt-1">{{ $n->created_at->diffForHumans() }}</span>
 </a>
 <form method="post" action="{{ route('notifikasi.hapus',$n) }}">@csrf @method('DELETE')<button class="p-2 rounded-lg hover:bg-slate-100 muted" title="Hapus" aria-label="Hapus notifikasi">✕</button></form>
</div>
@empty<div class="card text-center py-14 muted">{{ $filter==='baru' ? 'Tidak ada notifikasi yang belum dibaca.' : 'Belum ada notifikasi.' }}</div>@endforelse
</div><div class="mt-5">{{ $items->links() }}</div>
@endsection
