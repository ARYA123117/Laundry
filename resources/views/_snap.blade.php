{{-- Midtrans Snap (SANDBOX). Dipakai di halaman pesanan dan premium. --}}
@if(filled(config('midtrans.client_key')))<script src="{{ \App\Services\Midtrans::snapJs() }}" data-client-key="{{ config('midtrans.client_key') }}"></script>@endif
<script>
async function bayar(url, btn){
  const tok=document.querySelector('meta[name=csrf-token]').content, h={'X-CSRF-TOKEN':tok,'Accept':'application/json'};
  const awal=btn.textContent; btn.disabled=true; btn.textContent='Menyiapkan pembayaran...';
  const selesai=async(u)=>{try{await fetch(u,{method:'POST',headers:h})}catch(e){} location.reload()};
  try{
    const r=await fetch(url,{method:'POST',headers:h}); const j=await r.json();
    if(!r.ok){toast(j.message||'Pembayaran belum bisa dimulai.');if(j.lunas){setTimeout(()=>location.reload(),1500);return}btn.disabled=false;btn.textContent=awal;return}
    if(typeof snap==='undefined'){toast('Midtrans gagal dimuat. Periksa koneksi internet.');btn.disabled=false;btn.textContent=awal;return}
    snap.pay(j.token,{onSuccess:()=>selesai(j.sinkron),onPending:()=>selesai(j.sinkron),onClose:()=>selesai(j.sinkron),onError:()=>{toast('Pembayaran gagal. Coba lagi.');btn.disabled=false;btn.textContent=awal}});
  }catch(e){toast('Terjadi kesalahan jaringan.');btn.disabled=false;btn.textContent=awal}
}
</script>
