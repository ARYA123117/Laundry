@extends('layouts.app')
@section('title','Katalog mitra')
@section('content')
@php($sort=request('sort','dekat'))
@include('_head',['t'=>'Katalog mitra laundry','s'=>'Pilih mitra, lihat harga, dan klik untuk langsung memesan di sana.'])
<form class="flex flex-wrap items-center justify-between gap-3 mb-6">
 <div class="flex gap-2 flex-wrap">@foreach(['dekat'=>'Terdekat','murah'=>'Termurah','populer'=>'Terpopuler'] as $k=>$l)<button name="sort" value="{{ $k }}" class="pill !text-sm !px-4 !py-2 {{ $sort===$k?'bg-[#0c2b3d] text-white':'bg-white border border-sky-200' }}">{{ $l }}</button>@endforeach</div>
 <div class="flex gap-2"><input class="inp !w-60 !py-2" name="q" value="{{ request('q') }}" placeholder="Cari nama atau area"><button class="btn btn-o text-sm !py-2">Cari</button></div></form>
@if(auth()->user()->lat===null)<p class="mb-4 text-sm muted">Jarak akan tampil setelah kamu memesan dengan jemput kurir dan menentukan lokasi.</p>@endif
<div class="mgrid">@forelse($items as $m)@include('katalog._card')@empty<div class="card col-span-full text-center py-14 muted">Belum ada mitra yang cocok.</div>@endforelse</div>
@endsection

