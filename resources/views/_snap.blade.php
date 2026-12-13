{{-- Midtrans Snap (SANDBOX). Dipakai di halaman pesanan dan premium. --}}
@if(filled(config('midtrans.client_key')))<script src="{{ \App\Services\Midtrans::snapJs() }}" data-client-key="{{ config('midtrans.client_key') }}"></script>@endif
<style>
.bs-ov{position:fixed;inset:0;z-index:200;display:grid;place-items:center;background:rgba(7,28,41,.55);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px);animation:bsin .3s ease}
.bs-card{background:#fff;border-radius:26px;padding:34px 40px;text-align:center;width:min(340px,calc(100vw - 48px));box-sizing:border-box;box-shadow:0 30px 80px rgba(7,28,41,.4);animation:bspop .5s cubic-bezier(.22,1,.36,1)}
.bs-card b{display:block;font-size:20px;font-weight:800;color:#0c2b3d;margin-top:14px}.bs-card span{display:block;font-size:14px;color:#4b6b7c;margin-top:6px}
.bs-ic{display:grid;place-items:center;width:100%}.bs-ic svg{display:block;width:84px;height:84px;flex:none}.bs-c{stroke-dasharray:166;stroke-dashoffset:166;animation:bsdraw .6s .15s ease forwards}.bs-k{stroke-dasharray:48;stroke-dashoffset:48;animation:bsdraw .4s .6s ease forwards}
@keyframes bsin{from{opacity:0}to{opacity:1}}@keyframes bspop{from{opacity:0;transform:scale(.88) translateY(12px)}to{opacity:1;transform:none}}@keyframes bsdraw{to{stroke-dashoffset:0}}
@media(prefers-reduced-motion:reduce){.bs-ov,.bs-card,.bs-c,.bs-k{animation:none;stroke-dashoffset:0}}
</style>
<script>
let bayarTimer=null;
function tampilSukses(){
  const o=document.createElement('div');o.className='bs-ov';o.setAttribute('role','status');
  o.innerHTML='<div class="bs-card"><div class="bs-ic"><svg viewBox="0 0 56 56" fill="none"><circle class="bs-c" cx="28" cy="28" r="26" stroke="#22c55e" stroke-width="3"/><path class="bs-k" d="M16 29l8 8 16-17" stroke="#22c55e" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg></div><b>Pembayaran berhasil</b><span>Terima kasih! Memperbarui halaman...</span></div>';
  document.body.append(o);
}
async function bayar(url, btn){
  const tok=document.querySelector('meta[name=csrf-token]').content, h={'X-CSRF-TOKEN':tok,'Accept':'application/json'};
  const awal=btn.textContent; btn.disabled=true; btn.textContent='Menyiapkan pembayaran...';
  const pulih=()=>{btn.disabled=false;btn.textContent=awal};
  const berhenti=()=>{if(bayarTimer){clearInterval(bayarTimer);bayarTimer=null}};
  berhenti();
  try{
    const r=await fetch(url,{method:'POST',headers:h}); const j=await r.json();
    if(!r.ok){toast(j.message||'Pembayaran belum bisa dimulai.');if(j.lunas){setTimeout(()=>location.reload(),1500);return}pulih();return}
    if(typeof snap==='undefined'){toast('Midtrans gagal dimuat. Periksa koneksi internet.');pulih();return}
    let usai=false;const mulai=Date.now();
    // Tanya status ke server (yang menanyakan ke Midtrans). Dipanggil berkala karena pembayaran bisa dilakukan di tab lain (mis. simulator) tanpa memberi kabar ke popup ini.
    const proses=async()=>{
      if(usai)return null;
      let s=null;try{const x=await fetch(j.sinkron,{method:'POST',headers:h});if(x.ok)s=(await x.json()).status}catch(e){}
      if(s==='lunas'){usai=true;berhenti();try{snap.hide()}catch(e){}tampilSukses();setTimeout(()=>location.reload(),2200)}
      else if(s==='kadaluarsa'||s==='gagal'){usai=true;berhenti();try{snap.hide()}catch(e){}toast(s==='gagal'?'Pembayaran gagal. Silakan coba lagi.':'Pembayaran kedaluwarsa. Silakan mulai lagi.');pulih()}
      else if(Date.now()-mulai>15*60*1000){berhenti();pulih()}
      return s;
    };
    bayarTimer=setInterval(proses,4000);
    snap.pay(j.token,{
      onSuccess:()=>proses(),
      onPending:()=>proses(),
      onClose:async()=>{const s=await proses();if(s!=='lunas')pulih()},
      onError:()=>{berhenti();toast('Pembayaran gagal. Coba lagi.');pulih()}
    });
  }catch(e){berhenti();toast('Terjadi kesalahan jaringan.');pulih()}
}
</script>
