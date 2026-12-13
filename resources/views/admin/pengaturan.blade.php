@extends('layouts.app')
@section('title','Pengaturan')
@section('content')
@include('_head',['t'=>'Pengaturan bisnis','s'=>'Aturan tarif dan bagi hasil yang berlaku untuk semua pesanan baru.'])
<div class="grid lg:grid-cols-2 gap-5">
<form method="post" action="{{ route('pengaturan.simpan') }}" class="card">@csrf @method('PUT')
 @foreach(['komisi_persen'=>['Komisi admin dari mitra (%)','Dipotong dari harga laundry'],'tarif_km'=>['Tarif per km (Rp)','Jarak dibulatkan ke atas'],'ongkir_min'=>['Ongkir minimum per perjalanan (Rp)',''],'premium_harga'=>['Harga premium per 30 hari (Rp)',''],'premium_kuota'=>['Jatah antar jemput gratis per pembayaran premium','Ditambahkan setiap customer membeli atau memperpanjang']] as $k=>$v)
 <label class="l {{ $loop->first?'!mt-0':'' }}">{{ $v[0] }}</label><input class="inp" type="number" min="0" name="{{ $k }}" value="{{ old($k,$s[$k]) }}" required>@if($v[1])<div class="text-xs muted mt-1">{{ $v[1] }}</div>@endif
 @endforeach<button class="btn btn-k mt-6">Simpan pengaturan</button></form>
<div class="card h-fit"><h2 class="font-bold text-lg">Cara pembagian pendapatan</h2>
 <ul class="mt-4 space-y-3 text-sm leading-relaxed">
  <li><b>Harga laundry</b> = berat final × harga per kg mitra. Admin mengambil <b>{{ $s['komisi_persen'] }}%</b>, mitra menerima sisanya.</li>
  <li><b>Ongkir</b> = max(minimum, jarak km dibulatkan ke atas × tarif per km), untuk <b>2 perjalanan</b> (jemput dan antar). <b>100% untuk kurir</b>, per perjalanan yang diselesaikan.</li>
  <li><b>Premium</b>: ongkir customer Rp 0 untuk {{ $s['premium_kuota'] }} pesanan antar jemput di setiap pembelian atau perpanjangan premium (jatah menumpuk bila diperpanjang sebelum habis). Kurir <b>tetap menerima ongkir penuh</b>, dibayar admin dari uang langganan (dicatat sebagai subsidi ongkir). Langganan dibayar lewat Midtrans, jadi pastikan harga premium lebih besar dari subsidi terburuk (kuota × 2 × ongkir minimum).</li>
  <li>Pendapatan bersih admin = komisi + langganan premium − subsidi ongkir.</li></ul></div></div>
@endsection
