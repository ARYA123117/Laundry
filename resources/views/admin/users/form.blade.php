@extends('layouts.app')
@section('title','Pengguna')
@section('content')
@php($edit=$user->exists)@php($pf=$user->profile)
@include('_head',['t'=>$edit?'Ubah pengguna':'Tambah pengguna'])
<form method="post" action="{{ $edit?route('pengguna.update',$user):route('pengguna.store') }}" class="grid lg:grid-cols-2 gap-5">@csrf @if($edit)@method('PUT')@endif
 <div class="card"><label class="l !mt-0">Peran</label>
  @if($edit)<div class="pill bg-sky-100 capitalize">{{ $user->role }}</div>@else<select name="role" id="role" class="inp">@foreach(['mitra','kurir','customer'] as $r)<option value="{{ $r }}" @selected(old('role',$user->role)===$r)>{{ ucfirst($r) }}</option>@endforeach</select>@endif
  <div class="grid sm:grid-cols-2 gap-x-3"><div><label class="l">Nama</label><input class="inp" name="name" value="{{ old('name',$user->name) }}" required></div><div><label class="l">No. HP</label><input class="inp" name="phone" value="{{ old('phone',$user->phone) }}"></div></div>
  <label class="l">Email</label><input class="inp" type="email" name="email" value="{{ old('email',$user->email) }}" required>
  <label class="l">Alamat</label><textarea class="inp" name="alamat" rows="2">{{ old('alamat',$user->alamat) }}</textarea>
  <label class="l">Password {{ $edit?'(kosongkan jika tidak diubah)':'' }}</label><input class="inp" type="password" name="password" {{ $edit?'':'required' }}>
  <label class="flex items-center gap-2 mt-5 text-sm font-semibold"><input type="checkbox" name="aktif" value="1" {{ old('aktif',$user->aktif)?'checked':'' }}> Akun aktif</label>
  <button class="btn btn-k mt-5">Simpan</button> <a href="{{ route('pengguna.index') }}" class="btn btn-o ml-2">Batal</a></div>
 <div id="toko" class="card {{ $user->role==='mitra'?'':'hidden' }}"><h2 class="font-bold text-lg">Data toko (mitra)</h2>
  <label class="l">Nama toko</label><input class="inp" name="nama_toko" value="{{ old('nama_toko',$pf?->nama_toko) }}"><label class="l">Alamat toko</label><input class="inp" name="alamat_toko" value="{{ old('alamat_toko',$pf?->alamat) }}">
  <input type="hidden" id="lat" name="lat" value="{{ old('lat',$pf?->lat) }}"><input type="hidden" id="lng" name="lng" value="{{ old('lng',$pf?->lng) }}">
  <label class="l">Lokasi di peta</label>@include('_map',['id'=>'map','h'=>280])</div>
</form>
@endsection
@push('js')<script>(()=>{let pk=null;const t=document.getElementById('toko'),r=document.getElementById('role'),isMitra=@json($user->role==='mitra');function sh(){const m=r?r.value==='mitra':isMitra;t.classList.toggle('hidden',!m);if(m){if(!pk)pk=makePicker('map','lat','lng');setTimeout(()=>pk.m.invalidateSize(),60)}}r&&r.addEventListener('change',sh);sh()})()</script>@endpush
