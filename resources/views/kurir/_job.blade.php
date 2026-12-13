@php
    $o = $d->order;
    $jem = in_array($d->tipe, ['jemput', 'tukar_ambil']);
    $kom = (bool) $d->komplain_id;
    $pf = $o?->mitra?->profile;
    $cu = [
        'Customer',
        $o?->nama_pemesan ?? '-',
        $kom ? ($d->komplain?->alamat ?: ($o?->alamat ?? '-')) : ($o?->alamat ?? '-'),
        $o?->telepon ?? '-',
        $kom ? ($d->komplain?->lat ?? $o?->lat) : $o?->lat,
        $kom ? ($d->komplain?->lng ?? $o?->lng) : $o?->lng,
    ];
    $mi = [
        'Mitra laundry',
        $pf?->nama_toko ?? $o?->mitra?->name ?? '-',
        $pf?->alamat ?? $o?->mitra?->alamat ?? '-',
        $o?->mitra?->phone ?? '-',
        $pf?->lat,
        $pf?->lng,
    ];
    $rute = $jem ? [$cu, $mi] : [$mi, $cu];
    $tipeLabel = [
        'jemput' => 'Jemput cucian kotor',
        'antar' => 'Antar cucian bersih',
        'tukar_ambil' => 'Komplain: ambil barang yang salah',
        'tukar_antar' => 'Komplain: antar barang yang benar',
    ][$d->tipe] ?? ucfirst((string) $d->tipe);
@endphp
<div class="card {{ $aktif ? 'ring-2 ring-[#1ba6c0]' : '' }}">
 <div class="flex justify-between items-start gap-3">
  <div>
   <span class="pill {{ $kom ? 'bg-rose-100 text-rose-800' : ($jem ? 'bg-amber-100 text-amber-800' : 'bg-sky-100 text-sky-900') }}">{{ $tipeLabel }}</span>
   @if($kom)
    <span class="pill bg-emerald-100 text-emerald-800 ml-1">Gratis untuk customer</span>
   @endif
   <div class="font-bold mt-2">{{ $o?->kode ?? '-' }}</div>
  </div>
  <div class="text-right">
   <div class="text-xs muted">Ongkos kamu</div>
   <div class="text-2xl font-extrabold">@rp($d->fee)</div>
  </div>
 </div>
 <div class="mt-4 grid sm:grid-cols-[1fr_auto_1fr] gap-3 items-stretch">
  @foreach($rute as $i => $p)
  <div class="rounded-2xl bg-sky-50 p-3 text-sm">
   <div class="text-[11px] uppercase tracking-wide muted">{{ $i === 0 ? 'Ambil dari' : 'Antar ke' }} · {{ $p[0] }}</div>
   <b class="block mt-1">{{ $p[1] }}</b>
   <div class="muted">{{ $p[2] }}</div>
   <div class="mt-1">{{ $p[3] }}</div>
   @if($p[4] !== null && $p[5] !== null)
    <a target="_blank" class="ul text-xs font-bold mt-2 inline-block" href="https://www.google.com/maps/dir/?api=1&destination={{ $p[4] }},{{ $p[5] }}">Buka navigasi →</a>
   @endif
  </div>
  @if($i === 0)
   <div class="hidden sm:grid place-items-center muted">→</div>
  @endif
  @endforeach
 </div>
 <div class="text-sm muted mt-3">
  {{ $o?->layanan?->nama ?? '-' }} · {{ $o?->berat_final ?? $o?->berat_estimasi ?? 0 }} kg · jarak {{ $o?->jarak_km ?? 0 }} km
  @if($o?->catatan) · Catatan: {{ $o->catatan }}@endif
 </div>
 @if($aktif)
 <form method="post" action="{{ route('tugas.selesai', $d) }}" enctype="multipart/form-data" class="mt-5 rounded-2xl border border-dashed border-[#9fcfe0] p-4">
  @csrf
  <label class="l !mt-0">{{ $jem ? 'Foto serah terima ke mitra (opsional)' : 'Foto bukti barang diterima customer (wajib)' }}</label>
  <input type="file" name="bukti" accept="image/*" capture="environment" class="text-sm block w-full" {{ $jem ? '' : 'required' }}>
  <button class="btn btn-k mt-3">{{ $jem ? 'Selesai, sudah diserahkan ke mitra' : 'Selesai, cucian sudah diterima customer' }}</button>
 </form>
 @else
 <form method="post" action="{{ route('tugas.ambil', $d) }}" class="mt-5">
  @csrf
  <button class="btn w-full !py-3 {{ ($blok ?? false) ? 'off' : '' }}">{{ ($blok ?? false) ? 'Selesaikan tugas aktif dulu' : 'Ambil tugas ini' }}</button>
 </form>
 @endif
</div>
