@extends('layouts.app')
@section('content')
<h1 class="text-3xl font-bold">Kelola pengguna</h1><p class="muted mb-5">Aktifkan akun mitra dan kurir setelah diverifikasi.</p>
<div class="grid md:grid-cols-2 gap-3">
@foreach($users as $x)
 <div class="card flex items-center gap-4"><span class="av !w-11 !h-11">{{ strtoupper(substr($x->name,0,1)) }}</span>
  <div class="flex-1 min-w-0"><div class="flex items-center gap-2 flex-wrap"><b class="truncate">{{ $x->name }}</b><span class="pill bg-sky-100">{{ $x->role }}</span><span class="pill {{ $x->aktif?'bg-emerald-100 text-emerald-800':'bg-amber-100 text-amber-800' }}">{{ $x->aktif?'Aktif':'Menunggu' }}</span></div><div class="text-sm muted truncate">{{ $x->email }} · {{ $x->phone }}</div></div>
  <form method="post" action="{{ route('users.toggle',$x) }}">@csrf<button class="btn text-sm !py-1.5 {{ $x->aktif?'btn-o':'' }}">{{ $x->aktif?'Nonaktifkan':'Aktifkan' }}</button></form></div>
@endforeach
</div>
@endsection
