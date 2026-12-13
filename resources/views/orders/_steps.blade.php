@if(in_array($order->status,['ditolak','dibatalkan']))<p class="text-rose-600 font-semibold">Pesanan ini {{ $order->status==='ditolak'?'ditolak mitra':'dibatalkan' }}.</p>@else
@php($F=$order->steps())@php($i=array_search($order->status,$F))@php($L=['menunggu'=>'Pesan','diterima'=>'Diterima','dijemput'=>'Dijemput','dicuci'=>'Dicuci','siap'=>'Siap','diantar'=>'Diantar','selesai'=>'Selesai'])
<ol class="sp">@foreach($F as $n=>$st)<li class="{{ $n<=$i?'d':'' }} {{ $n==$i?'c':'' }}"><i></i><span>{{ $L[$st] }}</span></li>@endforeach</ol>@endif
