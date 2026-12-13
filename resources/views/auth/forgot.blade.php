@extends('layouts.auth')
@section('title','Lupa password')
@section('content')
<h1 class="text-4xl font-bold">Lupa password?</h1><p class="muted mt-2">Masukkan email akunmu. Kami kirim tautan untuk membuat password baru.</p>
@include('auth._alerts')
<form method="post" action="{{ route('password.email') }}" class="mt-2">@csrf
 <label class="lb">Email</label><input class="fld" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com">
 <button class="go">Kirim tautan reset</button>
</form>
<p class="text-sm text-center mt-6 muted"><a class="font-bold" style="color:var(--aqua)" href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
@endsection
