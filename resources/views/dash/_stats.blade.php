<div class="grid grid-cols-2 xl:grid-cols-4 gap-3">
@foreach($items as $i=>$x)
 <div class="card"><div class="ico {{ ['','t2','t3','t4'][$i%4] }}"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $x[3] }}"/></svg></div>
 <div class="text-2xl md:text-3xl font-extrabold mt-4" data-n="{{ (float) ($x[1] ?? 0) }}" data-pre="{{ $x[2] }}">{{ $x[2] }}{{ number_format((float) ($x[1] ?? 0),0,',','.') }}</div><div class="text-sm muted">{{ $x[0] }}</div></div>
@endforeach
</div>
