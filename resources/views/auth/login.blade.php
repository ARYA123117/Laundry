@extends('layouts.auth')
@section('title','Masuk')
@section('content')
@php($I=["mail"=>"<path d=\"M4 6h16v12H4zM4 7l8 6 8-6\"/>","lock"=>"<path d=\"M6 11h12v9H6zM9 11V8a3 3 0 0 1 6 0v3\"/>","user"=>"<circle cx=\"12\" cy=\"8\" r=\"4\"/><path d=\"M4 21c0-4 4-6 8-6s8 2 8 6\"/>","phone"=>"<path d=\"M6 3h4l2 5-2.5 1.5a11 11 0 0 0 5 5L16 12l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 4 5a2 2 0 0 1 2-2z\"/>","pin"=>"<path d=\"M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11z\"/><circle cx=\"12\" cy=\"10\" r=\"2.5\"/>"])
<h1 class="text-4xl font-bold">Selamat datang kembali</h1><p class="muted mt-2">Masuk untuk memantau dan mengelola laundry.</p>
@include('auth._alerts')
<form method="post" action="{{ route('login') }}" class="mt-2">@csrf
 <label class="lb">Email</label><div class="relative"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! $I['mail'] !!}</svg><input class="fld !pl-11" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com"></div>
 <label class="lb">Password</label>
 <div class="relative"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! $I['lock'] !!}</svg><input id="pw" class="fld !pl-11 !pr-20" type="password" name="password" required placeholder="Password"><button type="button" onclick="const p=document.getElementById('pw');p.type=p.type==='password'?'text':'password';this.textContent=p.type==='password'?'Lihat':'Sembunyi'" class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold muted">Lihat</button></div>
 <div class="text-right mt-2"><a class="text-sm font-semibold" style="color:var(--aqua)" href="{{ route('password.request') }}">Lupa password?</a></div>
 <button class="go">Masuk</button>
</form>
<p class="text-sm text-center mt-6 muted">Belum punya akun? <a class="font-bold" style="color:var(--aqua)" href="{{ route('register') }}">Daftar</a></p>
@if(app()->isLocal())
<details class="mt-8 rounded-2xl border border-[#cfe3ec] bg-white text-sm"><summary class="cursor-pointer px-4 py-3 font-semibold flex justify-between items-center">Akun demo (mode lokal)<span class="muted text-xs font-normal">klik untuk isi otomatis</span></summary>
 <div class="border-t border-[#e3f0f5]">
 @foreach([['admin','Admin','Verifikasi akun, pantau semua pesanan'],['customer','Customer','Memesan laundry'],['mitra','Mitra laundry','Terima dan proses pesanan'],['kurir','Kurir','Jemput dan antar cucian']] as $a)
  <button type="button" onclick="document.querySelector('[name=email]').value='{{ $a[0] }}@laundry.test';document.getElementById('pw').value='password'" class="w-full text-left px-4 py-2.5 hover:bg-sky-50 flex justify-between gap-3"><span><b>{{ $a[1] }}</b><span class="block text-xs muted">{{ $a[2] }}</span></span><span class="text-xs muted self-center">{{ $a[0] }}@laundry.test</span></button>
 @endforeach
 <p class="px-4 py-2.5 text-xs muted border-t border-[#e3f0f5]">Password semua akun demo: <b>password</b></p></div></details>
@endif
@endsection
