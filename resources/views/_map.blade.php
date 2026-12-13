@push('head')<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">@endpush
<div id="{{ $id??'map' }}" class="rounded-2xl overflow-hidden border border-sky-100" style="height:{{ $h??280 }}px;z-index:0"></div>
<div class="flex flex-wrap items-center gap-2 mt-2"><button type="button" id="{{ $id??'map' }}-gps" class="btn btn-o text-xs !py-1.5">Gunakan lokasi saya</button><span class="text-xs muted">atau klik peta untuk menaruh pin</span></div>
@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
window.makePicker=(id,la,lo,cb)=>{const A=document.getElementById(la),B=document.getElementById(lo),m=L.map(document.getElementById(id)).setView([+A.value||-7.1239,+B.value||112.7226],14);
 L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'© OpenStreetMap'}).addTo(m);let pin=null,oth=null;
 const set=(a,b,fly)=>{A.value=a.toFixed(6);B.value=b.toFixed(6);pin?pin.setLatLng([a,b]):pin=L.marker([a,b]).addTo(m);if(fly)m.setView([a,b],16);cb&&cb(a,b)};
 m.on('click',e=>set(e.latlng.lat,e.latlng.lng));
 document.getElementById(id+'-gps').onclick=()=>navigator.geolocation?navigator.geolocation.getCurrentPosition(p=>set(p.coords.latitude,p.coords.longitude,true),()=>alert('Lokasi tidak bisa diakses. Klik peta untuk menaruh pin.')):alert('Browser tidak mendukung lokasi.');
 if(A.value&&B.value)set(+A.value,+B.value);
 return{m,other:(a,b)=>{oth?oth.setLatLng([a,b]):oth=L.circleMarker([a,b],{radius:9,color:'#0c2b3d',fillColor:'#ffcf33',fillOpacity:1}).addTo(m)}}};
</script>
@endpush
