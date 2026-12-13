@extends('layouts.app')
@section('title','Pendapatan')
@section('content')
@include('_head',['t'=>'Pendapatan','s'=>match($u->role){'admin'=>'Komisi, langganan premium, dan subsidi ongkir.','mitra'=>'Pendapatan laundry setelah komisi admin.','kurir'=>'Ongkos kirim dari setiap perjalanan yang selesai.'}])
<div class="grid lg:grid-cols-3 gap-4">
 <div class="lg:col-span-2">@include('dash._hero',['label'=>'Total pendapatan','total'=>$total,'bulan'=>$bulan,'series'=>$series])</div>
 <div class="card"><h2 class="font-bold text-lg">Rincian</h2>@forelse($rinci as $r)<div class="flex justify-between py-3 border-b border-sky-100 last:border-0 text-sm"><span>{{ \App\Models\Transaksi::LABEL[$r->tipe] ?? $r->tipe }} <span class="muted">({{ $r->c }}×)</span></span><b class="{{ $r->n<0?'text-rose-600':'' }}">{{ $r->n<0?'−':'' }}@rp(abs($r->n))</b></div>@empty<p class="muted text-sm py-8 text-center">Belum ada transaksi.</p>@endforelse</div>
</div>
<h2 class="font-bold text-xl mt-8 mb-3">Riwayat transaksi</h2>
<div class="card !p-0 overflow-hidden"><div class="overflow-x-auto"><table class="w-full text-sm min-w-[560px]"><thead class="text-left text-xs uppercase muted bg-sky-50"><tr><th class="p-4">Tanggal</th><th>Jenis</th><th>Keterangan</th><th class="pr-4 text-right">Jumlah</th></tr></thead><tbody>
@forelse($riwayat as $t)<tr class="border-t border-sky-100"><td class="p-4 whitespace-nowrap">{{ $t->created_at->translatedFormat('d M Y, H:i') }}</td><td><span class="pill bg-sky-100">{{ \App\Models\Transaksi::LABEL[$t->tipe] ?? $t->tipe }}</span></td>
 <td class="muted">@if($t->order_id&&$u->role!=='kurir')<a class="ul" href="{{ route('orders.show',$t->order_id) }}">{{ $t->keterangan }}</a>@else{{ $t->keterangan }}@endif</td><td class="pr-4 text-right font-bold {{ $t->jumlah<0?'text-rose-600':'text-emerald-700' }}">{{ $t->jumlah<0?'−':'+' }}@rp(abs($t->jumlah))</td></tr>
@empty<tr><td colspan="4" class="p-12 text-center muted">Belum ada riwayat.</td></tr>@endforelse</tbody></table></div></div>
<div class="mt-5">{{ $riwayat->links() }}</div>
@endsection
