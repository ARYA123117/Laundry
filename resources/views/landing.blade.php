@extends('layouts.app')
@section('bare')
@php
$P=fn($id,$w=900)=>"https://images.unsplash.com/photo-$id?auto=format&fit=crop&w=$w&q=82";
$sl=[['1749318475359-800b8318ee7f','center 55%','BERSIH SEGAR|TANPA REPOT','Pesan dari kos','Pilih mitra laundry terdekat kampus, kurir jemput ke pintumu.'],
['1757233265640-8f0fe5799ff8','center 50%','CUCI BERSIH|DAN WANGI','Dicuci mitra','Ditimbang, dicuci, dan disetrika rapi oleh mitra terverifikasi.'],
['1695654396543-408321fecb35','center 45%','ANTAR JEMPUT|KE KOS','Diantar kurir','Pantau tiap tahap sampai cucian kembali ke tanganmu.']];
$cta=auth()->check()?(auth()->user()->role==='customer'?route('orders.create'):route('dashboard')):route('register');
$demo=[['Kilat Kampus','Gerbang Barat',9000],['Wangi Laundry','Jl. Mawar',7000],['Kos Fresh','Belakang Fakultas',6500],['Mama Setrika','Jl. Kenanga',8000],['Bubble Wash','Dekat Asrama',7500],['Laundry 24 Jam','Pusat Kampus',12000],['Si Putih','Jl. Melati',6000],['Express Mhs','Kantin Utama',11000]];
$cards=[];foreach($m as $ls){$pf=$ls->first()->mitra->profile;$cards[]=[$pf->nama_toko,$pf->alamat?:'Kawasan kampus',$ls->min('harga_per_kg'),$pf->fotoUrl(800)];}
$cards=array_slice(array_merge($cards,$demo),0,8);
$ph=['1626806819282-2c1dc01a5e0c','1749318475359-800b8318ee7f','1766727923650-951353d8255f','1617811449482-31093c8cee16','1783066070372-a1b0fffb7c53','1521656693074-0ef32e80a5d5','1760722974657-f64bce2f9cc5','1757233265640-8f0fe5799ff8'];
$ic=['<path d="M4 4h10l6 6v10H4z"/><circle cx="9" cy="9" r="1.4"/>','<circle cx="6" cy="17" r="3"/><circle cx="18" cy="17" r="3"/><path d="M9 17h6l2-8h-4M6 10h5"/>','<path d="M3 8h18l-2 11H5z"/><path d="M6 13q1.5-2 3 0t3 0 3 0"/>','<path d="M3 11l9-7 9 7v9H3z"/><path d="M9 20v-6h6v6"/>'];
@endphp
<style>
.slide{position:absolute;inset:0}.slide:not(:first-child){display:none}
.ph{position:absolute;inset:-6%;background-color:#2c5565;background-size:cover;transform:scale(1.04)}.kenb{animation:kenb 12s linear forwards}@keyframes kenb{to{transform:scale(1.08)}}
.ov{position:absolute;inset:0;background:linear-gradient(180deg,rgba(8,44,70,.58),rgba(8,44,70,.16) 32%,rgba(8,44,70,.35) 100%),radial-gradient(ellipse 60% 48% at 22% 26%,rgba(8,44,70,.55),transparent 72%),radial-gradient(ellipse 50% 45% at 72% 62%,rgba(8,44,70,.55),transparent 75%)}
.t{position:absolute;left:2.6vw;top:calc(74px + 3.2vh);margin:0;font:700 7vw/.92 Urbanist,sans-serif;text-transform:uppercase;white-space:nowrap;color:#fff;filter:drop-shadow(0 6px 22px rgba(8,44,70,.35))}
.t .l{display:block;padding-bottom:.08em}.t .w{display:inline-block;overflow:hidden;vertical-align:top;margin-right:.25em}
.t i{display:inline-block;font-style:normal;transform:translateY(105%);transition:transform 1.15s var(--out);background:linear-gradient(180deg,rgba(255,255,255,.98),rgba(255,255,255,.93) 40%,rgba(255,255,255,.66));-webkit-background-clip:text;background-clip:text;color:transparent}
body.in .t i{transform:none}
#mist{position:absolute;top:0;bottom:0;width:34vw;background:radial-gradient(ellipse at center,rgba(240,250,255,.8),transparent 70%);filter:blur(10px);opacity:0;pointer-events:none;z-index:3}
#hero{contain:paint;height:100vh;height:100svh;min-height:680px}#slides,#rail{will-change:transform}
#foam,#foamt{position:absolute;left:-4%;right:-4%;pointer-events:none;will-change:transform}
#foam{bottom:-36%;aspect-ratio:2400/760;z-index:7;transform-origin:50% 100%}#foamt{top:-6%;aspect-ratio:2400/620;z-index:7;opacity:0}
.cv{position:absolute;inset:0;display:block;width:100%;height:100%;will-change:transform}
.d1{animation:d1 26s ease-in-out infinite alternate}.d2{opacity:.85;animation:d2 34s ease-in-out infinite alternate}
@keyframes d1{from{transform:translate3d(-2.5%,0,0)}to{transform:translate3d(2.5%,0,0)}}
@keyframes d2{from{transform:scaleX(-1) translate3d(3%,0,0)}to{transform:scaleX(-1) translate3d(-3%,4%,0)}}
.off *{animation-play-state:paused!important}
#foam::after{content:'';position:absolute;left:0;right:0;top:100%;height:150vh;background:linear-gradient(#f4fafd,#eaf6fb 35%)}
#fade{position:absolute;left:0;right:0;bottom:-2px;height:14%;z-index:8;pointer-events:none;background:linear-gradient(180deg,rgba(234,246,251,0),rgba(234,246,251,.35) 55%,rgba(234,246,251,.9) 88%,#eaf6fb)}
#rail{position:absolute;inset:0;z-index:10;pointer-events:none}
.th{position:absolute;pointer-events:auto;border-radius:50%;border:3px solid rgba(255,255,255,.92);background-size:cover;background-position:center;box-shadow:0 10px 26px rgba(8,44,70,.35);transition:top .9s var(--ease),left .9s var(--ease),width .9s var(--ease),height .9s var(--ease),box-shadow .3s,transform .3s;animation:pop .7s var(--out) backwards}
.th:hover{transform:scale(1.07)}.th.on{box-shadow:0 0 0 9px rgba(255,255,255,.55),0 10px 26px rgba(8,44,70,.35)}
@keyframes pop{from{transform:scale(0)}}
.rg{position:absolute;border-radius:50%;border:1.6px solid rgba(255,255,255,.55);transition:all .9s var(--ease);animation:fi 1.2s 1s backwards}@keyframes fi{from{opacity:0}}
.con{position:absolute;height:3px;border-radius:3px;background:#fff;transform-origin:right;transform:scaleX(0);transition:transform .6s var(--out)}.con.show{transform:none}
.rg,.con{display:none!important}
.cap{position:absolute;display:flex;gap:14px;transform:translateY(-50%);text-align:left;max-width:300px;color:#fff;text-shadow:0 2px 14px rgba(8,40,60,.55)}
.cap .bar{width:3px;border-radius:3px;background:#fff;transform-origin:top;transform:scaleY(0);transition:transform .6s var(--out)}.cap.show .bar{transform:none}
.cap .tx{clip-path:inset(0 100% 0 0);transition:clip-path .9s var(--out)}.cap.show .tx{clip-path:inset(0)}
.cap h3{font:300 clamp(26px,2.75vw,40px) Urbanist;margin:0}.cap p{font-size:clamp(12px,1vw,14.5px);opacity:.92;max-width:250px;margin:6px 0 0}
.sbw{position:absolute;left:0;right:0;bottom:calc(8vh + 2px);display:flex;justify-content:center;padding:0 20px;z-index:20}
.sb{width:min(900px,100%);min-height:90px;border-radius:26px;background:rgba(255,255,255,.94);display:flex;align-items:center;padding:0 12px;gap:4px;box-shadow:0 18px 60px rgba(10,70,100,.2);animation:up 1s var(--out) .6s backwards}
@keyframes up{from{opacity:0;transform:translateY(30px)}}
.f{position:relative;flex:1;padding:12px 16px;border-radius:14px;transition:all .3s var(--out)}.f.k{flex:1.35}.f:hover,.f.on{background:#fff;box-shadow:0 8px 24px rgba(10,80,110,.14);padding:16px}
.f b{display:block;font:500 21px Urbanist}.f small{color:#6b8794;font-size:13px}
.pop{position:absolute;top:calc(100% + 12px);left:0;min-width:230px;background:#fff;border-radius:18px;padding:10px;box-shadow:0 20px 60px rgba(10,70,100,.22);opacity:0;visibility:hidden;transform:translateY(-8px);transition:.3s var(--out);z-index:5}.f.on .pop{opacity:1;visibility:visible;transform:none}
.pop div.o{padding:9px 12px;border-radius:10px}.pop div.o:hover{background:#e6f5fa}
.pop .st{display:flex;align-items:center;gap:14px;justify-content:space-between;padding:6px 8px}.pop .st button{width:34px;height:34px;border-radius:50%;border:1.5px solid #b9dbe6;font-size:18px}
.go{width:40px;height:40px;border-radius:11px;background:#0c2b3d;color:#fff;display:grid;place-items:center;transition:.3s var(--out);flex:none}.go:hover{transform:scale(1.1) rotate(-8deg)}
.sec{padding:0 clamp(20px,9.5vw,170px)}.h2{font:400 clamp(26px,2.9vw,42px)/1.12 'Gilda Display',serif;margin:0}
.pcs{display:grid;grid-template-columns:repeat(4,1fr);gap:clamp(14px,2.2vw,30px)}
.pc{position:relative;display:block;aspect-ratio:203/268;border-radius:12px;overflow:hidden;color:#fff;box-shadow:0 12px 30px rgba(10,70,100,.18);transition:transform .4s var(--out),box-shadow .4s}.pc:hover{transform:translateY(-6px);box-shadow:0 22px 44px rgba(10,70,100,.3)}
.pc .im{position:absolute;inset:0;background-size:cover;background-position:center;transition:transform 1.2s var(--out)}.pc:hover .im{transform:scale(1.07)}
.pc .sh{position:absolute;inset:0;background:linear-gradient(transparent 42%,rgba(8,44,70,.85))}
.pp{position:absolute;top:10px;left:10px;background:rgba(255,255,255,.88);backdrop-filter:blur(6px);color:#0c2b3d;border-radius:6px;padding:3px 9px 3px 7px;font-size:11.5px;font-weight:700}.pp s{text-decoration:none;opacity:.6;font-weight:400}
.pp::before{content:'';display:inline-block;width:6px;height:6px;border-radius:50%;border:1.5px solid #0c2b3d;margin-right:6px;vertical-align:1px}
.hr{position:absolute;top:10px;right:10px;width:30px;height:30px;border-radius:50%;background:#fff;color:#ff4d5e;display:grid;place-items:center;transition:transform .3s var(--out)}.hr.on{transform:scale(1.35)}
.stp{border-top:2px dashed #9fcfe0;padding-top:20px}.stp .ci{width:54px;height:54px;border-radius:50%;background:#d6eef6;display:grid;place-items:center;color:#0c6f8a}
.cta{border-radius:28px;background:var(--sun);padding:clamp(32px,5vw,64px);text-align:center}
@media(max-width:1000px){.pcs{grid-template-columns:repeat(2,1fr)}}
@media(max-width:640px){.t{font-size:13vw;white-space:normal;width:80vw}.cap,.con{display:none}.sb{flex-wrap:wrap;padding:10px;gap:6px}.f{flex:1 1 45%}.go{width:100%}.sbw{bottom:7vh}#cards{margin-top:2vh!important}}
.jn{position:relative;display:flex;flex-direction:column;justify-content:flex-end;min-height:300px;border-radius:24px;padding:32px;color:#fff;background-size:cover;background-position:center;overflow:hidden}
.faq{border-bottom:1px solid #cfe3ec;padding:20px 0}.faq summary{font-weight:700;font-size:18px;cursor:pointer;list-style:none;display:flex;justify-content:space-between;gap:16px}.faq summary::-webkit-details-marker{display:none}.faq summary::after{content:'+';font-size:24px;line-height:1}.faq[open] summary::after{content:'–'}.faq p{margin-top:10px;color:var(--mut);line-height:1.65}
</style>
<section id="hero" class="relative h-screen min-h-[680px] overflow-hidden">
 <div id="stage" class="absolute inset-0">
  <div id="slides" class="absolute inset-0">
   @foreach($sl as $s)<div class="slide"><div class="ph" style="background-image:url({{$P($s[0],2600)}});background-position:{{$s[1]}}"></div><div class="ov"></div><h1 class="t" data-t="{{$s[2]}}"></h1></div>@endforeach
  </div><div id="mist"></div>
 </div>
 <div id="foamt"><img class="cv d1" src="{{ asset('img/cloud-top.webp') }}" alt=""></div><div id="foam"><img class="cv d2" src="{{ asset('img/cloud-bank.webp') }}" alt=""><img class="cv d1" src="{{ asset('img/cloud-bank.webp') }}" alt=""></div><div id="fade"></div>
 <div id="rail">
  <div class="rg" id="r1"></div><div class="rg" id="r2"></div>
  @foreach($sl as $i=>$s)<button class="th" data-i="{{$i}}" aria-label="{{$s[3]}}" style="background-image:url({{$P($s[0],400)}});animation-delay:{{.35+(2-$i)*.14}}s"></button>@endforeach
  <div class="con" id="con"></div>
  <div class="cap" id="cap"><div class="bar" id="bar"></div><div class="tx"><h3 id="ch"></h3><p id="cp"></p></div></div>
 </div>
 <div class="sbw"><div class="sb">
  <div class="f k"><b data-v>Cuci + Setrika</b><small>Pilih layanan</small>
   <div class="pop">@foreach(['Cuci + Setrika','Cuci Kering','Express 6 Jam'] as $o)<div class="o" data-set="{{$o}}">{{$o}}</div>@endforeach</div></div>
  <div class="f"><b><span id="kg">3</span> kg</b><small>Estimasi berat</small>
   <div class="pop"><div class="st"><button data-d="-1">−</button><span>Berat (kg)</span><button data-d="1">+</button></div></div></div>
  <div class="f"><b data-v>Pagi</b><small>Jadwal jemput</small>
   <div class="pop">@foreach(['Pagi','Siang','Sore'] as $o)<div class="o" data-set="{{$o}}">{{$o}}</div>@endforeach</div></div>
  <a href="{{$cta}}" class="go" aria-label="Pesan"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.6"><path d="M22 2 11 13M22 2l-7 20-4-9-9-4z"/></svg></a>
 </div></div>
</section>
<section id="cards" class="sec relative z-10" style="margin-top:2vh;padding-bottom:100px">
 <div class="flex justify-between items-end mb-7"><h2 class="h2">Mitra Laundry Pilihan</h2><a href="{{ route('register') }}" class="btn btn-o text-sm">Gabung jadi mitra</a></div>
 <div class="pcs">
 @foreach($cards as $n=>$c)
  <a href="{{$cta}}" class="pc rvc"><div class="im" style="background-image:url({{ $c[3] ?? $P($ph[$n]) }})"></div><div class="sh"></div>
   <div class="pp">Rp {{number_format($c[2],0,',','.')}}<s>/kg</s></div><span class="hr" data-heart>♡</span>
   <div class="absolute left-3 bottom-3 right-3"><div class="font-semibold text-[15.5px]">{{$c[0]}}</div><div class="text-xs opacity-85">{{$c[1]}}</div><div class="text-xs mt-1"><span style="color:#f7c325">★★★★★</span> 4,8</div></div></a>
 @endforeach
 </div>
</section>
<section id="cara" class="sec" style="padding-bottom:100px">
 <h2 class="h2 mb-10">Dari kos ke kos lagi,<br>empat langkah</h2>
 <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
 @foreach([['Pesan','Pilih mitra, layanan, dan estimasi berat dari HP.'],['Dijemput','Kurir kampus menjemput cucian ke tempatmu.'],['Dicuci','Mitra menimbang, mencuci, dan menyetrika.'],['Diantar','Cucian bersih kembali, status terpantau tiap tahap.']] as $i=>$x)
  <div class="stp rvc"><div class="ci"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">{!!$ic[$i]!!}</svg></div><h3 class="text-xl font-bold mt-4">{{$x[0]}}</h3><p class="mt-1 text-sm leading-relaxed" style="color:var(--mut)">{{$x[1]}}</p></div>
 @endforeach
 </div>
</section>
<section id="why" class="sec" style="padding-bottom:100px">
 <div class="grid lg:grid-cols-2 gap-10 items-center">
  <div class="rvc rounded-[28px] overflow-hidden aspect-[4/3]" style="background:url({{$P('1766727923650-951353d8255f',1200)}}) center/cover"></div>
  <div><h2 class="h2">Laundry yang tertata,<br>dari pesan sampai antar</h2>
   <div class="mt-8 grid sm:grid-cols-2 gap-7">
   @foreach([['Harga transparan','Tarif per kg jelas, total menyesuaikan berat final.','M3 12l9-9h8v8l-9 9z'],['Status real-time','Pantau tiap tahap dari dijemput sampai diantar.','M3 12h4l3-7 4 14 3-7h4'],['Mitra terverifikasi','Setiap mitra dan kurir diverifikasi admin dulu.','M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6zM9 12l2 2 4-4'],['Dekat kampus','Antar jemput langsung ke kos atau asrama.','M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11zM12 12h.01']] as $x)
    <div class="rvc"><div class="ico"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{$x[2]}}"/></svg></div><h3 class="font-bold mt-3">{{$x[0]}}</h3><p class="text-sm muted mt-1 leading-relaxed">{{$x[1]}}</p></div>
   @endforeach
   </div></div>
 </div>
</section>
<section id="gabung" class="sec" style="padding-bottom:100px"><div class="grid md:grid-cols-2 gap-5">
@foreach([['Punya usaha laundry?','Jadi mitra CleanCampus dan jangkau lebih banyak mahasiswa tanpa repot promosi.','1626806819282-2c1dc01a5e0c','Daftar sebagai mitra','mitra'],['Cari penghasilan tambahan?','Jadi kurir kampus: ambil tugas jemput dan antar sesuai waktumu.','1617347454431-f49d7ff5c3b1','Daftar sebagai kurir','kurir']] as $x)
 <a href="{{ route('register',['role'=>$x[4]]) }}" class="jn rvc" style="background-image:linear-gradient(180deg,rgba(8,44,70,.15),rgba(8,44,70,.88)),url({{$P($x[2],1000)}})"><h3 class="text-3xl font-bold">{{$x[0]}}</h3><p class="opacity-90 mt-2 max-w-sm">{{$x[1]}}</p><span class="btn mt-5 self-start">{{$x[3]}} →</span></a>
@endforeach
</div></section>
<section id="faq" class="sec" style="padding-bottom:100px"><div class="grid lg:grid-cols-[1fr_1.5fr] gap-10"><h2 class="h2">Pertanyaan<br>yang sering muncul</h2>
 <div>@foreach([['Bagaimana harga dihitung?','Setiap mitra menetapkan harga per kg. Berat final ditimbang mitra, lalu total dihitung ulang.'],['Apakah mitra terpercaya?','Mitra dan kurir baru baru bisa aktif setelah diverifikasi oleh admin CleanCampus.'],['Bagaimana memantau cucian?','Status diperbarui di tiap tahap: diterima, dijemput, dicuci, siap, diantar, dan selesai.'],['Siapa yang mengantar cucian?','Kurir kampus menjemput ke tempatmu, lalu mengantarnya kembali setelah selesai dicuci.']] as $x)
 <details class="faq rvc"><summary>{{$x[0]}}</summary><p>{{$x[1]}}</p></details>@endforeach</div></div></section>
<section class="sec" style="padding-bottom:40px"><div class="cta"><h2 class="h2">Siap bikin cucianmu beres?</h2><a href="{{$cta}}" class="btn mt-6 !px-8 !py-3" style="background:#0c2b3d;color:#fff">Mulai sekarang</a></div></section>
<footer class="sec" style="padding-bottom:36px"><div class="grid md:grid-cols-3 gap-8 pt-10 border-t" style="border-color:#cfe3ec">
 <div><div class="brand"><span class="mk"><svg width="18" height="18" viewBox="0 0 24 24"><path d="M12 2S5.5 9.5 5.5 14a6.5 6.5 0 0 0 13 0C18.5 9.5 12 2 12 2z" fill="#fff"/></svg></span><span>Clean<b>Campus</b></span></div><p class="text-sm muted mt-3 max-w-xs">Digitalisasi layanan laundry berbasis kawasan kampus.</p></div>
 <div class="text-sm"><b>Jelajahi</b><div class="mt-3 grid gap-2 muted"><a href="#cards">Mitra</a><a href="#cara">Cara kerja</a><a href="#faq">FAQ</a></div></div>
 <div class="text-sm"><b>Akun</b><div class="mt-3 grid gap-2 muted"><a href="{{route('login')}}">Masuk</a><a href="{{route('register')}}">Daftar</a><a href="{{route('register',['role'=>'mitra'])}}">Jadi mitra</a></div></div>
</div><p class="text-xs muted mt-8">© {{date('Y')}} CleanCampus. Semua hak dilindungi.</p></footer>
@endsection
@push('js')
<script>
(()=>{const D=@json(array_map(fn($s)=>[$s[3],$s[4]],$sl)),$=q=>document.querySelector(q),sl=[...document.querySelectorAll('.slide')],ph=sl.map(s=>s.querySelector('.ph')),th=[...document.querySelectorAll('.th')],hero=$('#hero');
let cur=0,busy=false,tm,z=2;
document.querySelectorAll('.t').forEach(t=>{let n=0;t.innerHTML=t.dataset.t.split('|').map(l=>'<span class="l">'+l.split(' ').map(w=>`<span class="w"><i style="transition-delay:${(n++)*90}ms">${w}</i></span>`).join('')+'</span>').join('')});
const foam=$('#foam'),foamt=$('#foamt');
function fit(cl,vw){const ts=document.querySelectorAll('.t');if(innerWidth<=640){ts.forEach(t=>t.style.fontSize='');return}const mx=cl-16-330-2.6*vw;ts.forEach(t=>t.style.fontSize=Math.min(8.25*vw,Math.max(4.5*vw,mx/7.6))+'px')}
function lay(){const vw=innerWidth/100,H=hero.offsetHeight,A=Math.min(190,Math.max(96,11.3*vw)),I=Math.min(92,Math.max(46,5.4*vw)),G=Math.max(8,.9*vw),cx=85.5*vw;let y=74+.085*H,c=0;
 [2,1,0].forEach(k=>{const e=th[k],s=k==cur?A:I;Object.assign(e.style,{top:y+'px',left:cx-s/2+'px',width:s+'px',height:s+'px'});e.classList.toggle('on',k==cur);if(k==cur)c=y+s/2;y+=s+G});
 [[A/2+5*vw,'#r1'],[A/2+10.8*vw,'#r2']].forEach(([r,q])=>Object.assign($(q).style,{width:2*r+'px',height:2*r+'px',left:cx-r+'px',top:c-r+'px'}));
 const cw=Math.max(40,4.7*vw),cl=cx-A/2-.8*vw-cw;Object.assign($('#con').style,{width:cw+'px',left:cl+'px',top:c-1.5+'px'});
 Object.assign($('#cap').style,{right:Math.max(16,innerWidth-cl+16)+'px',top:c+'px'});$('#bar').style.height=Math.max(84,6.5*vw)+'px';fit(cl,vw)}
function cap(){$('#ch').textContent=D[cur][0];$('#cp').textContent=D[cur][1];$('#cap').classList.add('show');$('#con').classList.add('show')}
const ez=t=>t<.5?4*t*t*t:1-Math.pow(-2*t+2,3)/2;
function go(n){if(busy||n==cur)return;clearInterval(tm);busy=true;const o=sl[cur],i=sl[n],po=ph[cur],pi=ph[n],mist=$('#mist');
 po.classList.remove('kenb');pi.classList.remove('kenb');i.style.cssText='display:block;z-index:'+(++z);cur=n;lay();
 $('#cap').classList.remove('show');$('#con').classList.remove('show');setTimeout(cap,650);const t0=performance.now();
 (function f(now){const t=Math.min(1,(now-t0)/1250),p=ez(t),a=p*135-35,b=p*135,m=`linear-gradient(to left,#000 ${a}%,rgba(0,0,0,.6) ${(a+b)/2}%,transparent ${b}%)`;
  i.style.webkitMaskImage=i.style.maskImage=m;pi.style.transform=`scale(${1.12-.08*p}) translateX(${2*(1-p)}%)`;po.style.transform=`scale(${1.04+.05*p}) translateX(${-2*p}%)`;
  mist.style.left=`calc(${100-(a+b)/2}% - 17vw)`;mist.style.opacity=Math.min(.95,Math.sin(Math.PI*t));
  if(t<1)requestAnimationFrame(f);else{o.style.display='none';i.style.webkitMaskImage=i.style.maskImage='none';pi.style.transform='';pi.classList.add('kenb');busy=false;auto()}})(t0)}
const auto=()=>{clearInterval(tm);tm=setInterval(()=>{if(!hero.classList.contains('off'))go((cur+1)%3)},5200)};
th.forEach(b=>b.onclick=()=>go(+b.dataset.i));
lay();addEventListener('resize',lay);setTimeout(()=>{document.body.classList.add('in');ph[0].classList.add('kenb');setTimeout(cap,900);auto()},250);
const rail=$('#rail'),st=$('#slides');let tk=false;
function sc2(){tk=false;const y=scrollY,h=innerHeight;if(y>h*1.6)return;st.style.transform=`translate3d(0,${.42*y}px,0)`;foam.style.transform=`translate3d(0,${-.38*y}px,0) scale(${1+.35*y/h})`;foamt.style.opacity=Math.min(1,y/(.45*h));foamt.style.transform=`translate3d(0,${-.2*y}px,0)`;rail.style.transform=`translate3d(0,${.2*y}px,0)`;rail.style.opacity=Math.max(0,1-y/(h*.5))}
addEventListener('scroll',()=>{if(!tk){tk=true;requestAnimationFrame(sc2)}},{passive:true});
new IntersectionObserver(([e])=>hero.classList.toggle('off',!e.isIntersecting)).observe(hero);
document.querySelectorAll('.f').forEach(f=>f.addEventListener('click',e=>{const on=f.classList.contains('on');document.querySelectorAll('.f').forEach(x=>x.classList.remove('on'));if(!on)f.classList.add('on');
 const o=e.target.closest('[data-set]');if(o){f.querySelector('[data-v]').textContent=o.dataset.set;f.classList.remove('on')}
 const d=e.target.closest('[data-d]');if(d){const k=$('#kg');k.textContent=Math.min(30,Math.max(1,+k.textContent+ +d.dataset.d));f.classList.add('on')}e.stopPropagation()}));
addEventListener('click',()=>document.querySelectorAll('.f').forEach(x=>x.classList.remove('on')));
document.querySelectorAll('[data-heart]').forEach(h=>h.addEventListener('click',e=>{e.preventDefault();e.stopPropagation();h.classList.toggle('on');h.textContent=h.classList.contains('on')?'♥':'♡'}));
})();
</script>
@endpush