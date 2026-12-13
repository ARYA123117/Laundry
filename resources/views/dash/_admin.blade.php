<div class="grid xl:grid-cols-3 gap-4">
 <div class="xl:col-span-2">@include('dash._hero',['label'=>'Pendapatan bersih admin','total'=>$total,'bulan'=>$bulan,'series'=>$series])</div>
 <div class="card"><h2 class="font-bold text-lg">Sumber pendapatan</h2>
  @foreach(['komisi'=>['Komisi mitra','text-emerald-700'],'langganan'=>['Langganan premium','text-emerald-700'],'subsidi'=>['Subsidi ongkir premium','text-rose-600'],'subsidi_komplain'=>['Biaya komplain lama ditanggung admin','text-rose-600']] as $k=>$x)
  <div class="flex justify-between items-center py-3 border-b border-sky-100 last:border-0"><span class="text-sm">{{ $x[0] }}</span><b class="{{ $x[1] }}">{{ ($rinci[$k]??0)<0?'−':'' }}@rp(abs($rinci[$k]??0))</b></div>@endforeach
  <p class="text-xs muted mt-3">Ongkos kirim 100% untuk kurir. Subsidi hanya untuk pesanan premium.</p></div>
</div>
<div class="mt-4">@include('dash._stats',['items'=>[['Total pesanan',$stat['total'],'','M5 4h14v16H5zM9 9h6M9 13h6'],['Sedang berjalan',$stat['proses'],'','M12 7v5l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z'],['Mitra tampil',$stat['mitra'],'','M4 9l1.5-5h13L20 9M5 9v11h14V9'],['Menunggu verifikasi',$stat['pending'],'','M12 8v4l2 2M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z']]])</div>
<div class="grid lg:grid-cols-3 gap-4 mt-4">
 <div class="card"><div class="flex justify-between items-center"><h2 class="font-bold text-lg">Menunggu verifikasi</h2><a href="{{ route('pengguna.index') }}" class="text-xs ul">Kelola</a></div>
  @forelse($pending as $x)<div class="flex items-center gap-3 mt-4"><span class="av">{{ strtoupper(substr($x->name ?: 'U',0,1)) }}</span><div class="flex-1 min-w-0"><b class="text-sm truncate block">{{ $x->name }}</b><span class="pill bg-sky-100">{{ $x->role }}</span></div>
   <form method="post" action="{{ route('pengguna.aktif',$x) }}">@csrf<button class="btn text-xs !py-1">Aktifkan</button></form></div>
  @empty<p class="muted text-sm py-8 text-center">Semua akun sudah terverifikasi.</p>@endforelse</div>
 <div class="lg:col-span-2"><div class="flex justify-between items-center mb-3"><h2 class="font-bold text-lg">Pesanan terbaru</h2><a href="{{ route('orders.index') }}" class="text-xs ul">Lihat semua</a></div>@include('orders._list',['orders'=>$recent])</div>
</div>
