@extends('layouts.auth')
@section('title','Daftar')
@section('content')
@php($I=["mail"=>"<path d=\"M4 6h16v12H4zM4 7l8 6 8-6\"/>","lock"=>"<path d=\"M6 11h12v9H6zM9 11V8a3 3 0 0 1 6 0v3\"/>","user"=>"<circle cx=\"12\" cy=\"8\" r=\"4\"/><path d=\"M4 21c0-4 4-6 8-6s8 2 8 6\"/>","phone"=>"<path d=\"M6 3h4l2 5-2.5 1.5a11 11 0 0 0 5 5L16 12l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 4 5a2 2 0 0 1 2-2z\"/>","pin"=>"<path d=\"M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11z\"/><circle cx=\"12\" cy=\"10\" r=\"2.5\"/>"])
@php($sel=old('role',request('role','customer')))
@php($F='fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"')
<h1 class="text-4xl font-bold">Buat akun baru</h1><p class="muted mt-2">Pilih peranmu, lalu lengkapi data di bawah.</p>
@include('auth._alerts')
<form method="post" action="{{ route('register') }}">@csrf
 <div class="grid grid-cols-3 gap-2 mt-6">
 @foreach(['customer'=>['Customer','Pesan laundry'],'mitra'=>['Mitra','Usaha laundry'],'kurir'=>['Kurir','Antar jemput']] as $k=>$v)
  <label class="cursor-pointer"><input type="radio" name="role" value="{{ $k }}" class="peer sr-only" {{ $sel===$k?'checked':'' }}><div class="rounded-2xl border-2 border-[#cfe3ec] bg-white p-3 text-center transition peer-checked:border-[#1ba6c0] peer-checked:bg-[#e6f5fa] peer-checked:shadow-[0_6px_18px_rgba(27,166,192,.18)]"><b class="block text-sm">{{ $v[0] }}</b><span class="text-[11px] muted">{{ $v[1] }}</span></div></label>
 @endforeach</div>
 <p class="text-xs muted mt-2">Akun mitra dan kurir aktif setelah diverifikasi admin.</p>
 <div class="grid sm:grid-cols-2 gap-x-3">
  <div><label class="lb">Nama</label><div class="relative"><svg class="ic" viewBox="0 0 24 24" {!! $F !!}>{!! $I['user'] !!}</svg><input class="fld !pl-11" name="name" value="{{ old('name') }}" required></div></div>
  <div><label class="lb">No. HP</label><div class="relative"><svg class="ic" viewBox="0 0 24 24" {!! $F !!}>{!! $I['phone'] !!}</svg><input class="fld !pl-11" name="phone" value="{{ old('phone') }}" required></div></div>
 </div>
 <label class="lb">Email</label><div class="relative"><svg class="ic" viewBox="0 0 24 24" {!! $F !!}>{!! $I['mail'] !!}</svg><input class="fld !pl-11" type="email" name="email" value="{{ old('email') }}" required></div>
 <label class="lb">Alamat</label><div class="relative"><svg class="ic !top-6" viewBox="0 0 24 24" {!! $F !!}>{!! $I['pin'] !!}</svg><textarea class="fld !pl-11" name="alamat" rows="2" required>{{ old('alamat') }}</textarea></div>
 <div class="grid sm:grid-cols-2 gap-x-3">
  <div><label class="lb">Password</label><div class="relative"><svg class="ic" viewBox="0 0 24 24" {!! $F !!}>{!! $I['lock'] !!}</svg><input class="fld !pl-11" type="password" name="password" required></div></div>
  <div><label class="lb">Ulangi password</label><div class="relative"><svg class="ic" viewBox="0 0 24 24" {!! $F !!}>{!! $I['lock'] !!}</svg><input class="fld !pl-11" type="password" name="password_confirmation" required></div></div>
 </div>
 <button class="go">Daftar</button>
</form>
<p class="text-sm text-center mt-6 muted">Sudah punya akun? <a class="font-bold" style="color:var(--aqua)" href="{{ route('login') }}">Masuk</a></p>
@endsection
