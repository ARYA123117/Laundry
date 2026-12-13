@php($s=$order->status)@php($aj=$order->metode==='antar_jemput')@php($acts=[])
@if($u->role==='mitra'&&$order->mitra_id===$u->id)
 @php($acts=match(true){
  $s==='menunggu'=>['terima'=>'Terima pesanan','tolak'=>'Tolak'],
  !$aj&&$s==='diterima'=>['cuci'=>'Cucian diterima, mulai cuci'],
  $aj&&$s==='dijemput'&&$order->pickup?->status==='selesai'=>['cuci'=>'Cucian tiba, mulai cuci'],
  $s==='dicuci'=>['siap'=>'Cucian selesai'],
  !$aj&&$s==='siap'&&$order->lunas()=>['diambil'=>'Sudah diambil customer'],
  default=>[]})
@elseif($u->role==='customer'&&$order->customer_id===$u->id&&($s==='menunggu'||($s==='diterima'&&(!$aj||$order->pickup?->status==='tersedia'))))
 @php($acts=['batal'=>'Batalkan pesanan'])
@endif
@if($u->role==='mitra'&&$order->mitra_id===$u->id&&!$aj&&$s==='siap'&&!$order->lunas())<p class="mt-4 text-sm rounded-xl bg-amber-50 border border-amber-200 px-4 py-3">Menunggu customer membayar. Tombol serah-terima muncul setelah pembayaran lunas.</p>@endif
@if($acts)<div class="{{ ($bare??false)?'flex flex-wrap gap-2 mt-3':'mt-6 flex flex-wrap gap-2 border-t border-sky-100 pt-5' }}">
@foreach($acts as $k=>$label)<form method="post" action="{{ route('orders.aksi',$order) }}" class="flex gap-2 items-center">@csrf<input type="hidden" name="aksi" value="{{ $k }}">
 @if($k==='cuci')<input class="inp !w-24 !py-1.5" type="number" step="0.1" min="0.1" name="berat" value="{{ $order->berat_estimasi }}" title="Berat aktual (kg)"><span class="text-xs muted">kg aktual</span>@endif
 <button class="btn text-sm {{ in_array($k,['tolak','batal'])?'btn-o':'' }}">{{ $label }}</button></form>@endforeach
</div>@endif
