<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','CleanCampus')</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Gilda+Display&family=Urbanist:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--ink:#0c2b3d;--mut:#4f6b7a;--sky:#eaf6fb;--aqua:#1ba6c0;--sun:#ffcf33;--ease:cubic-bezier(.65,0,.35,1);--out:cubic-bezier(.16,1,.3,1)}
@view-transition{navigation:auto}
html{scroll-behavior:smooth;background:var(--sky)}
body{font-family:Urbanist,sans-serif;color:var(--ink);min-height:100vh;background:var(--sky);overflow-x:hidden;-webkit-font-smoothing:antialiased}
.wrap{padding-inline:clamp(20px,9.5vw,170px)}.muted{color:var(--mut)}
.nv{display:grid;grid-template-columns:1fr auto;align-items:center;height:64px;padding:0 12px 0 18px;border-radius:20px;background:rgba(255,255,255,.86);backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.8);box-shadow:0 8px 30px rgba(12,60,90,.12)}
@media(min-width:768px){.nv{grid-template-columns:1fr auto 1fr}}
.brand{font:300 25px Urbanist;letter-spacing:-.01em;display:flex;align-items:center;gap:10px;color:var(--ink)}.brand b{font-weight:700}
.mk{width:34px;height:34px;border-radius:11px;background:linear-gradient(135deg,#3cc6dc,#0e86a6);display:grid;place-items:center;box-shadow:0 4px 12px rgba(14,134,166,.35);flex:none}
.av{width:34px;height:34px;border-radius:50%;background:var(--aqua);color:#fff;display:grid;place-items:center;font-weight:700;font-size:14px;flex:none}
.ul{position:relative}.ul::after{content:'';position:absolute;left:0;right:0;bottom:-5px;height:1.5px;background:currentColor;transform:scaleX(0);transform-origin:right;transition:transform .45s var(--ease)}.ul:hover::after,.ul.act::after{transform:scaleX(1);transform-origin:left}.ul.act{font-weight:700}
.rv{opacity:0;transform:translate3d(0,28px,0);transition:opacity .7s var(--out),transform .7s var(--out)}.rv.in{opacity:1;transform:none}
a.card{display:block;transition:transform .35s var(--out),box-shadow .3s}a.card:hover{transform:translateY(-4px);box-shadow:0 18px 40px rgba(12,70,100,.14)}
@media(prefers-reduced-motion:reduce){.rv{opacity:1;transform:none;transition:none}}
.card{background:#fff;border:1px solid #dcecf3;border-radius:1.25rem;padding:1.3rem;box-shadow:0 8px 28px rgba(12,70,100,.05)}
.inp{width:100%;border-radius:.9rem;padding:.7rem 1rem;background:#f5fafc;border:1.5px solid #cfe3ec;color:var(--ink);outline:none}.inp:focus{border-color:var(--aqua);box-shadow:0 0 0 3px rgba(27,166,192,.2)}
.btn{display:inline-block;background:var(--sun);color:var(--ink);font-weight:700;border-radius:999px;padding:.55rem 1.3rem;transition:.25s}.btn:hover{filter:brightness(1.05);transform:translateY(-1px)}.btn:disabled,.btn.off{opacity:.45;pointer-events:none}
.btn-o{background:transparent;color:inherit;border:1.5px solid currentColor;font-weight:600}.btn-o:hover{background:var(--ink);color:#fff;border-color:var(--ink)}
.btn-k{background:var(--ink);color:#fff}.btn-k:hover{background:#0e5d78}
label.l{font-size:.82rem;color:var(--mut);display:block;margin:.9rem 0 .3rem;font-weight:600}
.pill{display:inline-block;border-radius:999px;font-size:.72rem;font-weight:700;padding:.2rem .7rem}
.ico{width:42px;height:42px;border-radius:12px;display:grid;place-items:center;background:#d6eef6;color:#0c6f8a}.ico.t2{background:#fff1c9;color:#8a6200}.ico.t3{background:#d9f5e6;color:#116a3d}.ico.t4{background:#ece4ff;color:#5b3fb0}
.sp{display:flex}.sp li{flex:1;position:relative;text-align:center;font-size:11px;color:#7c97a5}
.sp li::before{content:'';position:absolute;top:9px;right:50%;width:100%;height:3px;background:#d6e9f1}.sp li:first-child::before{display:none}
.sp i{position:relative;display:block;width:21px;height:21px;border-radius:50%;margin:0 auto 6px;background:#fff;border:3px solid #d6e9f1;z-index:1}
.sp li.d{color:var(--ink);font-weight:600}.sp li.d::before{background:var(--aqua)}.sp li.d i{background:var(--aqua);border-color:var(--aqua)}.sp li.c i{box-shadow:0 0 0 5px rgba(27,166,192,.25)}
/* app shell */
.shell{display:grid;grid-template-columns:268px 1fr;min-height:100vh;background:#f2f9fc}
.side{position:sticky;top:0;height:100vh;background:linear-gradient(180deg,#0c2b3d,#0a2231);color:#a9c4d3;padding:24px 16px;display:flex;flex-direction:column}
.side .brand{color:#fff;padding:0 10px 26px}
.si{display:flex;align-items:center;gap:12px;padding:11px 14px;border-radius:12px;font-weight:600;font-size:14.5px;color:#a9c4d3;transition:.2s;margin-bottom:4px}
.si:hover{background:rgba(255,255,255,.07);color:#fff}.si.act{background:rgba(60,198,220,.16);color:#fff;box-shadow:inset 3px 0 0 var(--aqua)}
.nbadge{background:var(--sun);color:var(--ink);border-radius:999px;font-size:11px;font-weight:800;padding:1px 8px;margin-left:auto}
.content{padding:clamp(18px,3vw,40px);max-width:1320px}
.topm,.btab{display:none}
@media(max-width:900px){.shell{grid-template-columns:1fr}.side{display:none}.topm{display:flex;position:sticky;top:0;z-index:20;background:rgba(255,255,255,.9);backdrop-filter:blur(10px);justify-content:space-between;align-items:center;padding:12px 16px;border-bottom:1px solid #dcecf3}
.btab{display:flex;position:fixed;bottom:10px;left:10px;right:10px;z-index:20;background:rgba(255,255,255,.96);border:1px solid #dcecf3;border-radius:18px;box-shadow:0 10px 30px rgba(12,60,90,.18);padding:6px;justify-content:space-around}
.btab a{display:flex;flex-direction:column;align-items:center;gap:2px;font-size:10.5px;font-weight:600;padding:6px 8px;border-radius:12px;color:#6b8794;position:relative}.btab a.act{color:#0f8fa8;background:#e6f5fa}.content{padding-bottom:96px}}
.mc{position:relative;display:block;aspect-ratio:4/4.7;border-radius:20px;overflow:hidden;color:#fff;box-shadow:0 14px 34px rgba(12,70,100,.18);transition:transform .45s var(--out),box-shadow .45s}.mc:hover{transform:translateY(-6px);box-shadow:0 26px 50px rgba(12,70,100,.3)}
.mc-img{position:absolute;inset:0;background-size:cover;background-position:center;transition:transform 1.2s var(--out)}.mc:hover .mc-img{transform:scale(1.08)}
.mc-sh{position:absolute;inset:0;background:linear-gradient(180deg,rgba(8,44,70,.05) 25%,rgba(8,44,70,.92))}
.mc-go{font-size:12px;font-weight:700;background:var(--sun);color:var(--ink);padding:7px 13px;border-radius:999px;transition:.3s}.mc:hover .mc-go{transform:translateX(3px)}
.mgrid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:18px}
#toasts{position:fixed;right:16px;top:16px;z-index:99;display:flex;flex-direction:column;gap:10px;max-width:min(340px,calc(100vw - 32px))}
.toast{display:block;background:#0c2b3d;color:#fff;padding:13px 16px;border-radius:14px;box-shadow:0 14px 40px rgba(0,0,0,.3);font-size:14px;animation:tin .45s var(--out)}
.toast b{display:block;font-weight:700}.toast span{display:block;font-size:12.5px;opacity:.78;margin-top:2px}
@keyframes tin{from{opacity:0;transform:translateX(24px)}to{opacity:1;transform:none}}
#nbk{position:fixed;inset:0;z-index:70;background:rgba(7,28,41,.42);backdrop-filter:blur(3px);-webkit-backdrop-filter:blur(3px);opacity:0;pointer-events:none;transition:opacity .3s}
#nbk.on{opacity:1;pointer-events:auto}
#np{position:fixed;z-index:71;top:12px;right:12px;bottom:12px;width:min(420px,calc(100vw - 24px));display:flex;flex-direction:column;background:#f6fbfd;border:1px solid #d6e9f1;border-radius:26px;box-shadow:0 30px 90px rgba(7,28,41,.4);overflow:hidden;transform:translateX(calc(100% + 28px));visibility:hidden;transition:transform .38s cubic-bezier(.22,1,.36,1),visibility 0s linear .38s}
#np.on{transform:none;visibility:visible;transition:transform .38s cubic-bezier(.22,1,.36,1),visibility 0s}
#np .nh{position:relative;padding:22px 22px 18px;background:radial-gradient(120% 140% at 100% 0,#1ba6c0 0,#0f5f78 45%,#0c2b3d 100%);color:#fff}
#np .nh h2{font-size:20px;font-weight:800;letter-spacing:-.01em;display:flex;align-items:center;gap:10px}
#np .nh p{font-size:13px;opacity:.8;margin-top:3px}
#np .nx{position:absolute;top:16px;right:16px;width:34px;height:34px;border-radius:12px;background:rgba(255,255,255,.14);color:#fff;font-size:15px;display:grid;place-items:center;transition:background .2s}
#np .nx:hover{background:rgba(255,255,255,.26)}
#np .nct{background:#ffcf33;color:#0c2b3d;border-radius:999px;font-size:12px;font-weight:800;padding:2px 9px}
#np .nt{display:flex;gap:6px;padding:12px 16px 4px;background:#f6fbfd}
#np .ntab{padding:7px 14px;border-radius:999px;font-size:13px;font-weight:700;color:#4b6b7c;background:transparent;border:1px solid transparent;transition:all .2s}
#np .ntab.on{background:#0c2b3d;color:#fff}
#np .ntab:not(.on):hover{background:#e6f1f6}
#np .nl{flex:1;overflow:auto;padding:6px 12px 12px;overscroll-behavior:contain}
#np .ngh{font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#7b97a6;padding:14px 8px 6px}
#np .ni{position:relative;display:flex;gap:12px;align-items:flex-start;padding:12px;margin-bottom:6px;border-radius:18px;background:#fff;border:1px solid #e4f0f5;color:var(--ink);transition:transform .2s,box-shadow .2s,border-color .2s}
#np .ni:hover{transform:translateY(-1px);box-shadow:0 10px 26px rgba(12,60,90,.1);border-color:#bfe0ec}
#np .ni.b{background:linear-gradient(180deg,#f0fbfe,#fff);border-color:#b8e3ee}
#np .ni .t{font-weight:700;font-size:14px;line-height:1.3;padding-right:14px}
#np .ni .s{font-size:12.5px;color:var(--mut);margin-top:3px;line-height:1.4}
#np .ni .w{font-size:11px;color:#8aa3b0;margin-top:5px;font-weight:600}
#np .ni .nd{position:absolute;top:14px;right:14px;width:9px;height:9px;border-radius:50%;background:#1ba6c0;box-shadow:0 0 0 4px rgba(27,166,192,.18)}
#np .nic{width:40px;height:40px;border-radius:13px;display:grid;place-items:center;flex:none;font-size:18px}
#np .nem{display:flex;flex-direction:column;align-items:center;text-align:center;padding:48px 24px;color:#4b6b7c}
#np .nem svg{width:120px;height:120px;margin-bottom:12px}
#np .nem b{display:block;color:var(--ink);font-size:16px}
#np .nem span{font-size:13px;margin-top:4px}
#np .nsk{height:68px;border-radius:18px;margin-bottom:8px;background:linear-gradient(90deg,#e6f1f6,#f3f9fb,#e6f1f6);background-size:200% 100%;animation:nsk 1.2s linear infinite}
@keyframes nsk{to{background-position:-200% 0}}
#np .nf{display:flex;gap:10px;padding:14px 16px;border-top:1px solid #e0eef4;background:#fff}
#np .nf button,#np .nf a{flex:1;text-align:center;padding:11px 12px;border-radius:14px;font-size:13px;font-weight:700;transition:all .2s}
#np .nf .nb1{background:#e6f1f6;color:#0c2b3d}#np .nf .nb1:hover{background:#d6e9f1}
#np .nf .nb2{background:#0c2b3d;color:#fff}#np .nf .nb2:hover{background:#12435c}
@media(max-width:900px){#np{top:auto;left:8px;right:8px;bottom:8px;width:auto;max-height:86vh;transform:translateY(calc(100% + 24px))}#np.on{transform:none}}
@media(prefers-reduced-motion:reduce){#np,#nbk{transition:none}#np .nsk{animation:none}}
</style>
@stack('head')
</head>
<body>
@php($landing=$__env->hasSection('bare'))
@php($shell=auth()->check()&&!$landing)
@if($shell)
@php($I=['home'=>'M3 11l9-8 9 8v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z','list'=>'M5 4h14v16H5zM9 9h6M9 13h6M9 17h3','users'=>'M16 8a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM4 21c0-4 4-6 8-6s8 2 8 6','wallet'=>'M3 7h16a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2zM3 7l2-3h12M16 13h2','sliders'=>'M4 7h10M18 7h2M4 17h2M10 17h10M14 4v6M6 14v6','plus'=>'M12 5v14M5 12h14','star'=>'M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z','tag'=>'M3 12l9-9h8v8l-9 9zM16 8h.01','store'=>'M4 9l1.5-5h13L20 9M5 9v11h14V9M9 20v-6h6v6','pin'=>'M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11zM12 11h.01','alert'=>'M12 3l10 18H2zM12 10v5M12 18h.01'])
@php($nav=match($u->role){
 'admin'=>[['dashboard','Dashboard','home','dashboard'],['orders.index','Pesanan','list','orders.*'],['pengguna.index','Pengguna','users','pengguna.*'],['komplain.index','Komplain','alert','komplain.*'],['pendapatan','Pendapatan','wallet','pendapatan'],['pengaturan','Pengaturan','sliders','pengaturan']],
 'customer'=>[['dashboard','Dashboard','home','dashboard'],['katalog','Katalog','store','katalog'],['orders.create','Pesan','plus','orders.create'],['orders.index','Pesanan','list',['orders.index','orders.show']],['komplain.index','Komplain','alert','komplain.*'],['premium','Premium','star','premium']],
 'mitra'=>[['dashboard','Dashboard','home','dashboard'],['orders.index','Pesanan','list','orders.*'],['layanan.index','Layanan','tag','layanan.*'],['komplain.index','Komplain','alert','komplain.*'],['toko','Toko','store','toko*'],['pendapatan','Pendapatan','wallet','pendapatan']],
 'kurir'=>[['dashboard','Dashboard','home','dashboard'],['tugas','Tugas','pin','tugas'],['pendapatan','Pendapatan','wallet','pendapatan']],
 default=>[]})
<div class="shell">
 <aside class="side">
  <a href="{{ route('dashboard') }}" class="brand"><span class="mk"><svg width="18" height="18" viewBox="0 0 24 24"><path d="M12 2S5.5 9.5 5.5 14a6.5 6.5 0 0 0 13 0C18.5 9.5 12 2 12 2z" fill="#fff"/></svg></span><span>Clean<b>Campus</b></span></a>
  <nav class="flex-1">@foreach($nav as $n)<a href="{{ route($n[0]) }}" class="si {{ request()->routeIs(...(array)$n[3])?'act':'' }}"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $I[$n[2]] }}"/></svg>{{ $n[1] }}@if($n[0]==='tugas')<span class="nbadge hidden">0</span>@endif</a>@endforeach</nav>
  <a href="{{ route('notifikasi.index') }}" class="nbtn si mb-2 {{ request()->routeIs('notifikasi.*')?'act':'' }}"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 1 1 12 0c0 7 3 8 3 8H3s3-1 3-8M10 20a2 2 0 0 0 4 0"/></svg>Notifikasi<span class="nbadge nbell hidden">0</span></a>
  <div class="rounded-2xl bg-white/5 p-3 flex items-center gap-3"><span class="av">{{ strtoupper(substr($u->name,0,1)) }}</span><div class="min-w-0 flex-1 leading-tight"><b class="text-white text-sm block truncate">{{ $u->name }}</b><small class="text-xs opacity-70 capitalize">{{ $u->role }}@if($u->role==='customer'&&$u->premiumAktif()) · Premium @endif</small></div>
   <form method="post" action="{{ route('logout') }}">@csrf<button title="Keluar" class="p-2 rounded-lg hover:bg-white/10"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9"/></svg></button></form></div>
 </aside>
 <div>
  <header class="topm"><a href="{{ route('dashboard') }}" class="brand"><span class="mk"><svg width="18" height="18" viewBox="0 0 24 24"><path d="M12 2S5.5 9.5 5.5 14a6.5 6.5 0 0 0 13 0C18.5 9.5 12 2 12 2z" fill="#fff"/></svg></span><span>Clean<b>Campus</b></span></a>
   <div class="flex items-center gap-2"><a href="{{ route('notifikasi.index') }}" class="nbtn relative p-2 rounded-lg" title="Notifikasi"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 1 1 12 0c0 7 3 8 3 8H3s3-1 3-8M10 20a2 2 0 0 0 4 0"/></svg><span class="nbadge nbell hidden absolute -top-0.5 -right-0.5 !ml-0">0</span></a><form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-o text-sm !py-1.5">Keluar</button></form></div></header>
  <main class="content">
   @if(session('ok'))<div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 text-sm">{{ session('ok') }}</div>@endif
   @if($errors->any())<div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 px-4 py-3 text-sm">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
   @yield('content')
  </main>
 </div>
</div>
<nav class="btab">@foreach($nav as $n)<a href="{{ route($n[0]) }}" class="{{ request()->routeIs(...(array)$n[3])?'act':'' }}"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $I[$n[2]] }}"/></svg>{{ $n[1] }}@if($n[0]==='tugas')<span class="nbadge hidden absolute -top-1 right-0">0</span>@endif</a>@endforeach</nav>
@else
<header id="nav" class="fixed top-3 inset-x-0 z-30" style="padding-inline:clamp(12px,4vw,72px)">
 <div class="nv">
  <a href="{{ route('home') }}" class="brand"><span class="mk"><svg width="18" height="18" viewBox="0 0 24 24"><path d="M12 2S5.5 9.5 5.5 14a6.5 6.5 0 0 0 13 0C18.5 9.5 12 2 12 2z" fill="#fff"/></svg></span><span>Clean<b>Campus</b></span></a>
  <nav class="hidden md:flex gap-9 text-[14.5px]"><a class="ul" href="{{ route('home') }}#cards">Mitra</a><a class="ul" href="{{ route('home') }}#cara">Cara kerja</a><a class="ul" href="{{ route('home') }}#why">Keunggulan</a><a class="ul" href="{{ route('home') }}#faq">FAQ</a></nav>
  <div class="flex justify-end items-center gap-3">
  @auth<a href="{{ route('dashboard') }}" class="btn text-sm">Buka dashboard</a>@else
   <a href="{{ route('login') }}" class="btn btn-o text-sm">Masuk</a><a href="{{ route('register') }}" class="btn text-sm">Daftar</a>@endauth
  </div>
 </div>
</header>
@yield('bare')
@endif
@if($shell)
<div id="nbk" aria-hidden="true"></div>
<aside id="np" role="dialog" aria-modal="true" aria-labelledby="nptl" aria-hidden="true">
 <div class="nh"><h2 id="nptl">Notifikasi <span class="nct" id="npn" hidden></span></h2><p id="npsub">Kabar terbaru untukmu</p><button type="button" class="nx" id="npx" aria-label="Tutup">✕</button></div>
 <div class="nt"><button type="button" class="ntab on" data-t="semua">Semua</button><button type="button" class="ntab" data-t="baru">Belum dibaca</button></div>
 <div class="nl" id="npl"></div>
 <div class="nf"><button type="button" class="nb1" id="npr">Tandai semua dibaca</button><a href="{{ route('notifikasi.index') }}" class="nb2">Lihat semua →</a></div>
</aside>
@endif
<script>
const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);setTimeout(()=>e.target.style.transitionDelay='',900)}}),{threshold:.08});
document.querySelectorAll('.content .card,.rvc').forEach((el,i)=>{el.classList.add('rv');el.style.transitionDelay=Math.min(i%6,5)*70+'ms';io.observe(el)});
document.querySelectorAll('[data-n]').forEach(el=>{const n=+el.dataset.n,p=el.dataset.pre||'',t0=performance.now();(function f(t){const k=Math.min(1,(t-t0)/900),v=Math.round(n*(1-Math.pow(1-k,3)));el.textContent=p+v.toLocaleString('id-ID');if(k<1)requestAnimationFrame(f)})(t0)});
function toast(t,href,sub){let box=document.getElementById('toasts');if(!box){box=document.createElement('div');box.id='toasts';document.body.append(box)}const d=document.createElement(href?'a':'div');d.className='toast';if(href)d.href=href;const b=document.createElement('b');b.textContent=t;d.append(b);if(sub){const x=document.createElement('span');x.textContent=sub;d.append(x)}box.append(d);setTimeout(()=>d.remove(),7000)}
@if(auth()->check()&&$shell)
const NOTIF={count:'{{ route('notifikasi.count') }}',terbaru:'{{ route('notifikasi.terbaru') }}',baca:'{{ route('notifikasi.baca') }}'},JUDUL0=document.title,IK={pesanan:'🧺',kurir:'🛵',komplain:'⚠️',uang:'💰',akun:'👤',info:'🔔'};
let lastNid=null,nsib=false;
function setBadge(n){document.querySelectorAll('.nbell').forEach(b=>{b.textContent=n>99?'99+':n;b.classList.toggle('hidden',!n)});document.title=n?'('+n+') '+JUDUL0:JUDUL0}
async function pollNotif(){if(document.hidden||nsib)return;nsib=true;try{const r=await fetch(NOTIF.count+(lastNid!==null?'?after='+lastNid:''),{headers:{Accept:'application/json','X-Requested-With':'XMLHttpRequest'}});if(!r.ok)throw new Error(r.status);const j=await r.json();setBadge(j.n);if(lastNid!==null){(j.baru||[]).forEach(x=>toast(x.judul,x.url,x.isi));if((j.baru||[]).length&&np.classList.contains('on'))npMuatData(true)}lastNid=j.max}catch(e){}nsib=false}
pollNotif();setInterval(pollNotif,15000);document.addEventListener('visibilitychange',()=>{if(!document.hidden)pollNotif()});
const np=document.getElementById('np'),npl=document.getElementById('npl'),nbk=document.getElementById('nbk'),npn=document.getElementById('npn'),npsub=document.getElementById('npsub');
const NW={pesanan:['#e3f4f9','#0b7a90'],kurir:['#fff3d6','#9a6a07'],komplain:['#ffe4e6','#be123c'],uang:['#dcfce7','#15803d'],akun:['#ede9fe','#6d28d9'],info:['#e8eef2','#475569']};
let npData=[],npTab='semua',npMuat=false;
const KOSONG='<svg viewBox="0 0 120 120" fill="none" aria-hidden="true"><circle cx="60" cy="60" r="54" fill="#e3f4f9"/><path d="M60 28c-13 0-22 10-22 23v14l-6 9h56l-6-9V51c0-13-9-23-22-23z" fill="#fff" stroke="#1ba6c0" stroke-width="3" stroke-linejoin="round"/><path d="M52 78a8 8 0 0 0 16 0" stroke="#1ba6c0" stroke-width="3" stroke-linecap="round"/><circle cx="86" cy="34" r="7" fill="#ffcf33"/></svg>';
function npKosong(judul,sub){npl.textContent='';const w=document.createElement('div');w.className='nem';w.innerHTML=KOSONG;const b=document.createElement('b');b.textContent=judul;const x=document.createElement('span');x.textContent=sub;w.append(b,x);npl.append(w)}
function npRender(){const baru=npData.filter(x=>x.baru).length;npn.hidden=!baru;npn.textContent=baru;npsub.textContent=baru?baru+' belum dibaca':'Semua sudah dibaca';
 const list=npTab==='baru'?npData.filter(x=>x.baru):npData;
 if(!list.length){npKosong(npTab==='baru'?'Semua sudah dibaca':'Belum ada notifikasi',npTab==='baru'?'Tidak ada kabar baru untuk saat ini.':'Kabar tentang pesanan dan tugas akan muncul di sini.');return}
 npl.textContent='';let g=null;
 list.forEach(x=>{if(x.grup!==g){g=x.grup;const h=document.createElement('div');h.className='ngh';h.textContent=g;npl.append(h)}
  const a=document.createElement('a');a.href=x.url;a.className='ni'+(x.baru?' b':'');
  const c=NW[x.jenis]||NW.info,ic=document.createElement('span');ic.className='nic';ic.style.background=c[0];ic.style.color=c[1];ic.textContent=IK[x.jenis]||IK.info;
  const w=document.createElement('div');w.className='min-w-0 flex-1';const t=document.createElement('div');t.className='t';t.textContent=x.judul;w.append(t);
  if(x.isi){const s=document.createElement('div');s.className='s';s.textContent=x.isi.length>110?x.isi.slice(0,110)+'…':x.isi;w.append(s)}
  const m=document.createElement('div');m.className='w';m.textContent=x.waktu;w.append(m);a.append(ic,w);
  if(x.baru){const d=document.createElement('i');d.className='nd';a.append(d)}
  npl.append(a)})}
function npSkeleton(){npl.textContent='';for(let i=0;i<4;i++){const d=document.createElement('div');d.className='nsk';npl.append(d)}}
async function npMuatData(diam){if(npMuat)return;npMuat=true;if(!diam)npSkeleton();
 try{const r=await fetch(NOTIF.terbaru,{headers:{Accept:'application/json'}});if(!r.ok)throw new Error(r.status);npData=(await r.json()).items;npRender()}
 catch(e){if(!diam)npKosong('Belum bisa dimuat','Periksa koneksi lalu buka lagi panel ini.')}
 npMuat=false}
function npBuka(){np.classList.add('on');nbk.classList.add('on');np.setAttribute('aria-hidden','false');npMuatData(false);document.getElementById('npx').focus()}
function npTutup(){np.classList.remove('on');nbk.classList.remove('on');np.setAttribute('aria-hidden','true')}
document.querySelectorAll('.nbtn').forEach(a=>a.addEventListener('click',e=>{if(e.ctrlKey||e.metaKey||e.shiftKey||e.button!==0)return;e.preventDefault();e.stopPropagation();np.classList.contains('on')?npTutup():npBuka()}));
nbk.addEventListener('click',npTutup);document.getElementById('npx').addEventListener('click',npTutup);
document.addEventListener('keydown',e=>{if(e.key==='Escape')npTutup()});
document.querySelectorAll('#np .ntab').forEach(b=>b.addEventListener('click',()=>{npTab=b.dataset.t;document.querySelectorAll('#np .ntab').forEach(x=>x.classList.toggle('on',x===b));npRender()}));
document.getElementById('npr').addEventListener('click',async()=>{try{await fetch(NOTIF.baca,{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,Accept:'application/json'}})}catch(e){}npData.forEach(x=>x.baru=false);setBadge(0);npRender()});
@endif
@if(auth()->check()&&$u->role==='kurir')
let lastN=null;async function poll(){try{const r=await fetch('{{ route('kurir.count') }}',{headers:{Accept:'application/json'}});const j=await r.json();document.querySelectorAll('.nbadge:not(.nbell)').forEach(b=>{b.textContent=j.n;b.classList.toggle('hidden',!j.n)});if(lastN!==null&&j.n>lastN)toast('Tugas baru: ada cucian yang perlu dijemput atau diantar');lastN=j.n}catch(e){}}
poll();setInterval(poll,15000);
@endif
</script>
@stack('js')
</body></html>
