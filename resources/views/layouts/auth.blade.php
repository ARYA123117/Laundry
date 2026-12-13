<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','Masuk') · CleanCampus</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--ink:#0c2b3d;--mut:#4f6b7a;--aqua:#1ba6c0;--sun:#ffcf33;--out:cubic-bezier(.16,1,.3,1)}
body{font-family:Urbanist,sans-serif;color:var(--ink);background:#fff;-webkit-font-smoothing:antialiased}.muted{color:var(--mut)}
.brand{font:300 25px Urbanist;display:flex;align-items:center;gap:10px}.brand b{font-weight:700}
.mk{width:34px;height:34px;border-radius:11px;background:linear-gradient(135deg,#3cc6dc,#0e86a6);display:grid;place-items:center;box-shadow:0 4px 12px rgba(14,134,166,.35)}
.ic{position:absolute;left:15px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:#7c97a5;pointer-events:none}.fld{width:100%;border:1.5px solid #cfe3ec;border-radius:14px;padding:.85rem 1rem;background:#f7fbfd;outline:none;transition:.2s}.fld:focus{border-color:var(--aqua);background:#fff;box-shadow:0 0 0 4px rgba(27,166,192,.15)}
.lb{display:block;font-size:.8rem;font-weight:600;margin:1.1rem 0 .35rem}
.go{width:100%;margin-top:1.6rem;background:var(--ink);color:#fff;font-weight:700;border-radius:14px;padding:.95rem;transition:.25s}.go:hover{background:#0e5d78;transform:translateY(-1px)}
.fade{animation:fu .8s var(--out) both}@keyframes fu{from{opacity:0;transform:translateY(16px)}}
</style></head>
<body class="min-h-screen grid lg:grid-cols-[1.05fr_1fr]">
<aside class="hidden lg:flex flex-col justify-between p-12 text-white" style="background:linear-gradient(180deg,rgba(8,44,70,.3),rgba(8,44,70,.9)),url(https://images.unsplash.com/photo-1783066070372-a1b0fffb7c53?auto=format&fit=crop&w=1400&q=70) center/cover">
 <a href="{{ route('home') }}" class="brand"><span class="mk"><svg width="18" height="18" viewBox="0 0 24 24"><path d="M12 2S5.5 9.5 5.5 14a6.5 6.5 0 0 0 13 0C18.5 9.5 12 2 12 2z" fill="#fff"/></svg></span><span>Clean<b>Campus</b></span></a>
 <div><h2 class="text-5xl font-bold leading-[1.05]">Cucian bersih,<br>kos tetap tenang.</h2>
  <ul class="mt-8 grid gap-3 text-[15px] opacity-95">@foreach(['Antar jemput langsung ke kos','Harga per kg yang transparan','Status cucian terpantau tiap tahap'] as $t)<li class="flex items-center gap-3"><span class="w-6 h-6 rounded-full bg-white/20 grid place-items-center text-xs">✓</span>{{ $t }}</li>@endforeach</ul></div>
 <div class="rounded-2xl bg-white/10 backdrop-blur border border-white/20 p-5 max-w-sm"><div class="flex justify-between text-xs opacity-80"><span>Status cucian</span><span>Sedang dicuci</span></div>
  <div class="h-1.5 rounded-full bg-white/20 mt-3 overflow-hidden"><div class="h-full w-3/5 rounded-full" style="background:var(--sun)"></div></div>
  <div class="flex justify-between text-[11px] opacity-70 mt-2"><span>Dijemput</span><span>Dicuci</span><span>Diantar</span></div></div>
</aside>
<main class="relative flex flex-col justify-center px-6 sm:px-14 py-10" style="background:linear-gradient(180deg,#fff,#f3fafd)"><a href="{{ route('home') }}" class="hidden lg:block absolute top-8 right-10 text-sm font-semibold muted">← Beranda</a><div class="w-full max-w-md mx-auto fade">
 <a href="{{ route('home') }}" class="brand lg:hidden mb-8"><span class="mk"><svg width="18" height="18" viewBox="0 0 24 24"><path d="M12 2S5.5 9.5 5.5 14a6.5 6.5 0 0 0 13 0C18.5 9.5 12 2 12 2z" fill="#fff"/></svg></span><span>Clean<b>Campus</b></span></a>
 @yield('content')
</div></main>
</body></html>
