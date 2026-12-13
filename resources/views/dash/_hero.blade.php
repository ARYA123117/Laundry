<div class="card !p-6 md:!p-7" style="background:linear-gradient(135deg,#0c2b3d,#135f78);color:#fff;border:0">
 <div class="flex justify-between items-start gap-4"><div><div class="text-sm opacity-75">{{ $label }}</div><div class="text-4xl md:text-5xl font-extrabold mt-1" data-n="{{ $total }}" data-pre="Rp ">@rp($total)</div></div>
 <div class="text-right"><div class="text-xs opacity-70">Bulan ini</div><div class="font-bold text-lg">@rp($bulan)</div><a href="{{ route('pendapatan') }}" class="text-xs underline opacity-80">Riwayat lengkap →</a></div></div>
 <div class="mt-5">@include('dash._area',['series'=>$series,'c'=>'#7fe0f0','id'=>'h'])</div>
</div>
