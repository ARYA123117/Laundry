@extends('layouts.app')
@section('title','Premium')
@section('content')
@php($h=\App\Models\Setting::g('premium_harga'))@php($k=\App\Models\Setting::g('premium_kuota'))
@include('_head',['t'=>'CleanCampus Premium','s'=>'Antar jemput gratis untuk cucianmu.'])
<div class="grid lg:grid-cols-2 gap-5">
 <div class="card !p-8" style="background:linear-gradient(135deg,#0c2b3d,#135f78);color:#fff;border:0"><span class="pill bg-[#ffcf33] text-[#0c2b3d]">Paket bulanan</span>
  <div class="text-5xl font-extrabold mt-4">@rp($h)<span class="text-lg font-medium opacity-70"> / 30 hari</span></div>
  <ul class="mt-6 space-y-3 text-[15px]">@foreach(["Gratis antar jemput $k pesanan di setiap pembayaran","Ongkir jemput dan antar ditanggung CleanCampus","Berlaku di semua mitra yang tersedia","Perpanjang sebelum habis: jatah bertambah $k pesanan lagi"] as $t)<li class="flex gap-3"><span class="w-6 h-6 rounded-full bg-white/15 grid place-items-center text-xs">✓</span>{{ $t }}</li>@endforeach</ul></div>
 <div class="card"><h2 class="font-bold text-lg">Status langgananmu</h2>
  @if($u->premiumAktif())<p class="mt-3"><span class="pill bg-emerald-100 text-emerald-800">Aktif</span> sampai <b>{{ $u->premium_until->translatedFormat('d F Y') }}</b></p><p class="mt-2 text-sm muted">Jatah antar jemput gratis terpakai: <b>{{ $u->kuotaTerpakai() }}</b> dari {{ $u->kuotaTotal() }} (sisa <b>{{ $u->kuotaSisa() }}</b>).</p>
  @else<p class="mt-3 muted text-sm">Kamu belum berlangganan. Pesanan antar jemput dikenai ongkir sesuai jarak.</p>@endif
  <button type="button" class="btn btn-k w-full mt-6 !py-3" onclick="bayar('{{ route('premium.bayar') }}',this)">{{ $u->premiumAktif()?'Perpanjang 30 hari (+'.$k.' antar jemput gratis)':'Bayar dan aktifkan premium' }}</button>
  <p class="text-xs muted mt-3">Pembayaran lewat Midtrans (mode uji Sandbox, tanpa uang sungguhan). Premium aktif otomatis setelah pembayaran lunas.</p>@include('_snap')</div>
</div>
@endsection
