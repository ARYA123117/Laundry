@extends('layouts.app')
@section('title','Layanan')
@section('content')
@include('_head',['t'=>'Layanan dan harga','s'=>'Customer memilih layanan ini saat memesan. Harga dihitung per kg.'])
<div class="grid lg:grid-cols-3 gap-5">
 <div class="card lg:col-span-2 !p-0 overflow-hidden"><table class="w-full text-sm"><thead class="text-left text-xs uppercase muted bg-sky-50"><tr><th class="p-4">Layanan</th><th>Harga per kg</th><th class="pr-4"></th></tr></thead><tbody>
 @forelse($items as $l)<tr class="border-t border-sky-100"><td class="p-4 font-bold">{{ $l->nama }}</td>
  <td><form method="post" action="{{ route('layanan.update',$l) }}" class="flex gap-2 items-center">@csrf @method('PUT')<input class="inp !w-32 !py-1.5" type="number" name="harga_per_kg" value="{{ $l->harga_per_kg }}" min="1000"><button class="btn btn-o text-xs !py-1">Simpan</button></form></td>
  <td class="pr-4 text-right"><form method="post" action="{{ route('layanan.destroy',$l) }}" onsubmit="return confirm('Hapus layanan ini?')">@csrf @method('DELETE')<button class="text-rose-600 text-xs font-bold">Hapus</button></form></td></tr>
 @empty<tr><td colspan="3" class="p-10 text-center muted">Belum ada layanan.</td></tr>@endforelse</tbody></table></div>
 <form method="post" action="{{ route('layanan.store') }}" class="card h-fit">@csrf<h2 class="font-bold text-lg">Tambah layanan</h2>
  <label class="l">Nama (mis. Cuci Kering, Cuci Basah)</label><input class="inp" name="nama" required><label class="l">Harga per kg (Rp)</label><input class="inp" type="number" name="harga_per_kg" min="1000" required><button class="btn btn-k w-full mt-5">Tambah</button></form>
</div>
@endsection
