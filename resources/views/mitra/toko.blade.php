@extends('layouts.app')
@section('title','Toko saya')
@section('content')
@include('_head',['t'=>'Toko saya','s'=>'Lokasi toko dipakai untuk menghitung jarak dan ongkir antar jemput.'])
<form method="post" action="{{ route('toko.update') }}" enctype="multipart/form-data" class="grid lg:grid-cols-2 gap-5">@csrf @method('PUT')
 <div class="card"><label class="l !mt-0">Nama toko</label><input class="inp" name="nama_toko" value="{{ old('nama_toko',$p->nama_toko) }}" required>
  <label class="l">Alamat toko</label><textarea class="inp" name="alamat" rows="3" required>{{ old('alamat',$p->alamat) }}</textarea>
  <label class="l">Foto toko (tampil di katalog customer)</label><div class="flex items-center gap-3"><div class="w-16 h-16 rounded-xl bg-cover bg-center shrink-0" style="background-image:url({{ $p->fotoUrl(200) }})"></div><input type="file" name="foto" accept="image/*" class="text-sm block w-full"></div>
  <input type="hidden" id="lat" name="lat" value="{{ old('lat',$p->lat) }}"><input type="hidden" id="lng" name="lng" value="{{ old('lng',$p->lng) }}">
  <div class="mt-5 flex items-center justify-between rounded-2xl bg-sky-50 p-4"><div><b>Status: {{ $p->status() }}</b><div class="text-xs muted">Ubah buka atau libur dari dashboard.</div></div></div>
  <button class="btn btn-k mt-5">Simpan perubahan</button></div>
 <div class="card"><label class="l !mt-0">Lokasi toko di peta</label>@include('_map',['id'=>'map','h'=>340])</div>
</form>
@endsection
@push('js')<script>makePicker('map','lat','lng')</script>@endpush
