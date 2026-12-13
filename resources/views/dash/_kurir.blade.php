<div class="grid xl:grid-cols-3 gap-4">
 <div class="xl:col-span-2">@include('dash._hero',['label'=>'Total pendapatan ongkir','total'=>$total,'bulan'=>$bulan,'series'=>$series])</div>
 <div class="card"><h2 class="font-bold text-lg">Hari ini</h2><div class="text-3xl font-extrabold mt-3">@rp($stat['hari'])</div><p class="text-sm muted">{{ $stat['selesai'] }} tugas selesai sepanjang waktu</p>
  <a href="{{ route('tugas') }}" class="btn btn-k text-sm mt-5">Buka daftar tugas</a></div>
</div>
<h2 class="font-bold text-xl mt-8 mb-3">{{ $aktif?'Tugas aktif':'Tugas tersedia' }}</h2>
@if($aktif)@include('kurir._job',['d'=>$aktif,'aktif'=>true])
@else<div class="grid lg:grid-cols-2 gap-4">@forelse($tersedia as $d)@include('kurir._job',['d'=>$d,'aktif'=>false])@empty<div class="card lg:col-span-2 text-center py-10 muted">Belum ada tugas. Halaman ini diperbarui otomatis saat ada cucian yang perlu dijemput atau diantar.</div>@endforelse</div>@endif
