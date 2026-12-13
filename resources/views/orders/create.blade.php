@extends('layouts.app')
@section('title','Pesan laundry')
@section('content')
@include('_head',['t'=>'Pesan laundry','s'=>'Pilih mitra, isi data, dan total dihitung otomatis.'])
@if($mitras->isEmpty())<div class="card text-center py-12 muted">Belum ada mitra yang tersedia saat ini.</div>
@else
<form id="of" method="post" action="{{ route('orders.store') }}" class="grid xl:grid-cols-[1fr_390px] gap-5 items-start">@csrf
 <div class="space-y-5">
  <section class="card"><h2 class="font-bold text-lg">1. Pilih mitra dan layanan</h2><p class="text-sm muted">Harga setiap mitra berbeda.</p>
   @foreach($mitras as $p)<div id="m{{ $p->id }}" class="mt-4 rounded-2xl border p-4 {{ $p->id===$pilih?'border-[#1ba6c0] ring-2 ring-[#1ba6c0]/25 bg-[#f3fbfd]':'border-sky-100' }}">
    <div class="flex justify-between gap-3"><div class="flex gap-3"><div class="w-14 h-14 rounded-xl bg-cover bg-center shrink-0" style="background-image:url({{ $p->fotoUrl(200) }})"></div><div><b>{{ $p->nama_toko }}</b><div class="text-xs muted">{{ $p->alamat }}</div></div></div><span class="pill bg-emerald-100 text-emerald-800 h-fit">Buka</span></div>
    <div class="grid sm:grid-cols-2 gap-2 mt-3">@foreach($p->user->layanans as $l)
     <label class="cursor-pointer"><input type="radio" name="layanan_id" value="{{ $l->id }}" data-lat="{{ $p->lat }}" data-lng="{{ $p->lng }}" class="peer sr-only" required @checked(old('layanan_id')==$l->id||(!old('layanan_id')&&$p->id===$pilih&&$loop->first))>
      <div class="rounded-xl border-2 border-[#cfe3ec] p-3 transition peer-checked:border-[#1ba6c0] peer-checked:bg-[#e6f5fa]"><b class="text-sm">{{ $l->nama }}</b><div class="text-sm muted">@rp($l->harga_per_kg)/kg</div></div></label>@endforeach</div></div>@endforeach</section>
  <section class="card"><h2 class="font-bold text-lg">2. Data pemesan</h2><div class="grid sm:grid-cols-2 gap-x-3">
   <div><label class="l">Nama</label><input class="inp" name="nama_pemesan" value="{{ old('nama_pemesan',$u->name) }}" required></div>
   <div><label class="l">No. HP</label><input class="inp" name="telepon" value="{{ old('telepon',$u->phone) }}" required></div></div></section>
  <section class="card"><h2 class="font-bold text-lg">3. Berat cucian</h2><p class="text-sm muted">Estimasi saja. Mitra menimbang ulang dan total menyesuaikan.</p>
   <div class="flex items-center gap-3 mt-3"><button type="button" data-d="-0.5" class="w-11 h-11 rounded-full border-2 border-[#cfe3ec] text-xl">−</button><input id="berat" class="inp !w-28 text-center text-xl font-bold" type="number" step="0.5" min="0.5" max="50" name="berat" value="{{ old('berat',3) }}" required><button type="button" data-d="0.5" class="w-11 h-11 rounded-full border-2 border-[#cfe3ec] text-xl">+</button><span class="muted">kg</span></div></section>
  <section class="card"><h2 class="font-bold text-lg">4. Antar atau jemput</h2><div class="grid sm:grid-cols-2 gap-3 mt-3">
   @foreach(['antar_sendiri'=>['Antar sendiri','Kamu bawa cucian ke toko dan ambil sendiri. Tanpa ongkir.'],'antar_jemput'=>['Jemput dan antar kurir','Kurir menjemput lalu mengantar kembali. Ongkir dihitung dari jarak.']] as $k=>$v)
   <label class="cursor-pointer"><input type="radio" name="metode" value="{{ $k }}" class="peer sr-only" {{ old('metode','antar_sendiri')===$k?'checked':'' }}><div class="rounded-2xl border-2 border-[#cfe3ec] p-4 h-full transition peer-checked:border-[#1ba6c0] peer-checked:bg-[#e6f5fa]"><b>{{ $v[0] }}</b><p class="text-sm muted mt-1">{{ $v[1] }}</p></div></label>@endforeach</div>
   <div id="jemput-box" class="hidden mt-5"><label class="l">Alamat jemput dan antar</label><textarea class="inp" name="alamat" rows="2" placeholder="Nama kos, nomor kamar, patokan">{{ old('alamat',$u->alamat) }}</textarea>
    <label class="l">Lokasi di peta <span class="font-normal">(titik kuning: lokasi mitra)</span></label>@include('_map',['id'=>'map','h'=>300])
    <input type="hidden" id="lat" name="lat" value="{{ old('lat',$u->lat) }}"><input type="hidden" id="lng" name="lng" value="{{ old('lng',$u->lng) }}">
    <label class="l">Catatan untuk kurir (opsional)</label><input class="inp" name="catatan" value="{{ old('catatan') }}"></div></section>
 </div>
 <aside class="card xl:sticky xl:top-6"><h2 class="font-bold text-lg">Ringkasan</h2>
  <div class="mt-4 space-y-3 text-sm"><div class="flex justify-between"><span class="muted">Harga laundry</span><b id="s-harga">Rp 0</b></div>
   <div id="row-ongkir" class="hidden"><div class="flex justify-between"><span class="muted">Ongkos antar jemput</span><b id="s-ongkir">Rp 0</b></div><div class="text-xs muted mt-1" id="s-km"></div></div>
   <div class="flex justify-between border-t border-sky-100 pt-3 text-base"><b>Total</b><b class="text-2xl" id="s-total">Rp 0</b></div><p class="text-xs text-emerald-700" id="s-note"></p></div>
  <button class="btn btn-k w-full mt-5 !py-3">Pesan sekarang</button><p class="text-xs muted mt-3">Pesanan dikonfirmasi oleh mitra terlebih dahulu.</p></aside>
</form>
@endif
@endsection
@push('js')
<script>
(()=>{const f=document.getElementById('of');if(!f)return;const q=s=>f.querySelector(s),fmt=n=>'Rp '+Math.round(n).toLocaleString('id-ID'),jb=document.getElementById('jemput-box');let pk=null,tm;
const metode=()=>q('[name=metode]:checked').value,sched=()=>{clearTimeout(tm);tm=setTimeout(calc,200)};
function sync(){const r=q('[name=layanan_id]:checked');if(r&&pk)pk.other(+r.dataset.lat,+r.dataset.lng)}
function toggle(){const aj=metode()==='antar_jemput';jb.classList.toggle('hidden',!aj);if(aj){if(!pk)pk=makePicker('map','lat','lng',sched);sync();setTimeout(()=>pk.m.invalidateSize(),60)}sched()}
async function calc(){const fd=new FormData(f);if(!fd.get('layanan_id'))return;const aj=metode()==='antar_jemput';
 const r=await fetch('{{ route('orders.hitung') }}',{method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}',Accept:'application/json'},body:new URLSearchParams({layanan_id:fd.get('layanan_id'),berat:fd.get('berat')||1,metode:fd.get('metode'),lat:fd.get('lat')||'',lng:fd.get('lng')||''})});const j=await r.json();if(!j.ok)return;
 q('#s-harga').textContent=fmt(j.harga);document.getElementById('row-ongkir').classList.toggle('hidden',!aj);document.getElementById('s-ongkir').textContent=j.gratis?'Gratis (Premium)':fmt(j.ongkir);
 document.getElementById('s-km').textContent=j.km?j.km.toFixed(1)+' km · '+fmt(j.leg)+' × 2 perjalanan (jemput dan antar)':'Tentukan lokasimu di peta';
 document.getElementById('s-total').textContent=fmt(j.total);document.getElementById('s-note').textContent=aj&&j.gratis?'Memakai kuota premium. Sisa '+(j.kuota-1)+' setelah pesanan ini.':''}
f.addEventListener('change',e=>{if(e.target.name==='metode')toggle();else{if(e.target.name==='layanan_id')sync();sched()}});
f.addEventListener('input',e=>{if(e.target.name==='berat')sched()});
f.querySelectorAll('[data-d]').forEach(b=>b.onclick=()=>{const i=document.getElementById('berat');i.value=Math.min(50,Math.max(.5,(+i.value||1)+ +b.dataset.d));sched()});
toggle();@if($pilih)document.getElementById('m{{ $pilih }}')?.scrollIntoView({block:'center'});@endif})();
</script>
@endpush
