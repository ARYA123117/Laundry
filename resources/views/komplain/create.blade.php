@extends('layouts.app')
@section('title','Ajukan komplain')
@section('content')
@php($pf=$order->mitra->profile)
@include('_head',['t'=>'Ajukan komplain','s'=>'Pesanan '.$order->kode.' · '.$pf->nama_toko])
<form method="post" action="{{ route('komplain.store',$order) }}" enctype="multipart/form-data" class="grid lg:grid-cols-2 gap-5 items-start">@csrf
 <div class="card"><h2 class="font-bold text-lg">Apa masalahnya?</h2>
  <div class="grid gap-2 mt-3">@foreach(\App\Models\Komplain::JENIS as $k=>$v)
   <label class="cursor-pointer"><input type="radio" name="jenis" value="{{ $k }}" data-kirim="{{ $v['kirim']?1:0 }}" class="peer sr-only" {{ old('jenis','tertukar')===$k?'checked':'' }}>
    <div class="rounded-xl border-2 border-[#cfe3ec] p-3 flex justify-between items-center transition peer-checked:border-[#1ba6c0] peer-checked:bg-[#e6f5fa]"><b class="text-sm">{{ $v[0] }}</b>@if($v['kirim'])<span class="pill bg-emerald-100 text-emerald-800">Kirim ulang gratis</span>@endif</div></label>@endforeach</div>
  <label class="l">Ceritakan singkat</label><textarea class="inp" name="deskripsi" rows="4" placeholder="Contoh: kemeja biru saya tertukar dengan milik orang lain" required>{{ old('deskripsi') }}</textarea>
  <label class="l">Foto bukti (wajib)</label><input type="file" name="foto" accept="image/*" capture="environment" class="text-sm block w-full" required>
  <div class="mt-5 rounded-2xl bg-sky-50 p-4 text-sm leading-relaxed"><b>Barang tertukar atau belum bersih?</b> Komplain akan ditinjau oleh mitra laundry. Kalau disetujui, kurir mengambil barang yang salah dari tempatmu lalu mengantar yang benar. <b>Gratis, tanpa biaya untukmu.</b> Komplain bisa diajukan maksimal 7 hari setelah pesanan selesai.</div>
  <button class="btn btn-k w-full mt-5 !py-3">Kirim komplain</button></div>
 <div id="lok" class="card"><h2 class="font-bold text-lg">Lokasi pengambilan dan pengantaran</h2><p class="text-sm muted">Dipakai kurir untuk mengambil dan mengantar ulang barang.</p>
  <label class="l">Alamat</label><textarea class="inp" name="alamat" rows="2">{{ old('alamat',$order->alamat ?: $u->alamat) }}</textarea>
  <label class="l">Pin di peta</label>@include('_map',['id'=>'map','h'=>300])
  <input type="hidden" id="lat" name="lat" value="{{ old('lat',$order->lat ?? $u->lat) }}"><input type="hidden" id="lng" name="lng" value="{{ old('lng',$order->lng ?? $u->lng) }}"></div>
</form>
@endsection
@push('js')<script>(()=>{let pk=null;const box=document.getElementById('lok');function sh(){const k=document.querySelector('[name=jenis]:checked').dataset.kirim==='1';box.classList.toggle('hidden',!k);if(k){if(!pk)pk=makePicker('map','lat','lng');setTimeout(()=>pk.m.invalidateSize(),60)}}
document.querySelectorAll('[name=jenis]').forEach(r=>r.addEventListener('change',sh));sh()})()</script>@endpush
