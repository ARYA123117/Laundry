@php
    $series = collect($series)->values();
    $cnt = $series->count();
    $mx = max(1, (int) $series->max('n'));
    $pts = [];
    foreach ($series as $i => $p) {
        $x = round($i * 600 / max(1, $cnt - 1));
        $y = min(150, max(10, round(150 - (max(0, (float) $p['n']) / $mx) * 125)));
        $pts[] = "$x,$y";
    }
@endphp
<svg viewBox="0 0 600 160" class="w-full" style="height:{{ $h ?? 120 }}px" preserveAspectRatio="none">
 <defs>
  <linearGradient id="g{{ $id }}" x1="0" x2="0" y1="0" y2="1">
   <stop offset="0" stop-color="{{ $c }}" stop-opacity=".4"/>
   <stop offset="1" stop-color="{{ $c }}" stop-opacity="0"/>
  </linearGradient>
 </defs>
 @if($cnt > 0)
  <polygon points="0,155 {{ implode(' ', $pts) }} 600,155" fill="url(#g{{ $id }})"/>
  <polyline points="{{ implode(' ', $pts) }}" fill="none" stroke="{{ $c }}" stroke-width="2.5" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
 @endif
</svg>
@if($cnt > 0)
<div class="flex justify-between text-[10px] opacity-70 mt-1">
 <span>{{ $series[0]['l'] }}</span>
 <span>{{ $series[intdiv($cnt, 2)]['l'] }}</span>
 <span>{{ $series[$cnt - 1]['l'] }}</span>
</div>
@endif
