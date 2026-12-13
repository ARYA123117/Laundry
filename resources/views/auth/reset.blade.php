@extends('layouts.auth')
@section('title','Password baru')
@section('content')
<h1 class="text-4xl font-bold">Buat password baru</h1><p class="muted mt-2">Gunakan minimal 8 karakter.</p>
@include('auth._alerts')
<form method="post" action="{{ route('password.update') }}" class="mt-2">@csrf
 <input type="hidden" name="token" value="{{ $token }}">
 <label class="lb">Email</label><input class="fld" type="email" name="email" value="{{ old('email',$email) }}" required>
 <label class="lb">Password baru</label><input class="fld" type="password" name="password" required minlength="8" autocomplete="new-password">
 <label class="lb">Ulangi password baru</label><input class="fld" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
 <button class="go">Simpan password</button>
</form>
@endsection
