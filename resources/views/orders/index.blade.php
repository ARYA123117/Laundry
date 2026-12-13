@extends('layouts.app')
@section('title','Pesanan')
@section('content')
@php($f=request('s','semua'))
@php($tabs='<div class="flex gap-2">')
@foreach(['semua'=>'Semua','proses'=>'Berjalan','selesai'=>'Selesai'] as $k=>$l)
@php($tabs.='<a href="'.route('orders.index',['s'=>$k]).'" class="pill !text-sm !px-4 !py-2 '.($f===$k?'bg-[#0c2b3d] text-white':'bg-white border border-sky-200').'">'.$l.'</a>')
@endforeach
@php($tabs.='</div>')
@include('_head',['t'=>$u->role==='customer'?'Pesanan saya':'Pesanan','a'=>$tabs])
@include('orders._list')
<div class="mt-5">{{ $orders->links() }}</div>
@endsection
