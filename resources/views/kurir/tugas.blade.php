@extends('layouts.app')
@section('title','Tugas')
@section('content')
@include('_head',['t'=>'Tugas antar-jemput','s'=>'Satu kurir satu tugas. Selesaikan dan unggah bukti sebelum mengambil tugas berikutnya.'])
@if($aktif)<h2 class="font-bold text-xl mb-3">Tugas aktif</h2>@include('kurir._job',['d'=>$aktif,'aktif'=>true])@endif
<h2 class="font-bold text-xl mt-8 mb-3">Tugas tersedia <span class="pill bg-sky-100">{{ $tersedia->count() }}</span></h2>
<div class="grid lg:grid-cols-2 gap-4">@forelse($tersedia as $d)@include('kurir._job',['d'=>$d,'aktif'=>false,'blok'=>(bool)$aktif])@empty<div class="card lg:col-span-2 text-center py-12 muted">Belum ada tugas. Daftar ini diperbarui otomatis.</div>@endforelse</div>
<h2 class="font-bold text-xl mt-10 mb-3">Riwayat terakhir</h2>
<div class="card !p-0 overflow-hidden"><table class="w-full text-sm"><thead class="text-left text-xs uppercase muted bg-sky-50"><tr><th class="p-4">Pesanan</th><th>Jenis</th><th>Selesai</th><th class="pr-4 text-right">Ongkos</th></tr></thead><tbody>
@forelse($riwayat as $r)<tr class="border-t border-sky-100"><td class="p-4 font-bold">{{ $r->order?->kode ?? '-' }}</td><td>{{ \App\Http\Controllers\KurirController::TIPE[$r->tipe] ?? $r->tipe }}</td><td>{{ $r->selesai_at?->translatedFormat('d M Y H:i') }}</td><td class="pr-4 text-right font-semibold">@rp($r->fee)</td></tr>
@empty<tr><td colspan="4" class="p-10 text-center muted">Belum ada riwayat.</td></tr>@endforelse</tbody></table></div>
@endsection
