<?php
namespace App\Http\Controllers;
use App\Models\{Layanan, Order};
use Illuminate\Http\Request;
class MitraController extends Controller {
    public function layanan() { return view('layanan.index', ['items' => Layanan::where('mitra_id', auth()->id())->orderBy('nama')->get()]); }
    public function simpanLayanan(Request $r) {
        $d = $r->validate(['nama' => 'required|max:60', 'harga_per_kg' => 'required|integer|min:1000']);
        Layanan::create($d + ['mitra_id' => auth()->id()]); return back()->with('ok', 'Layanan ditambahkan.');
    }
    public function updateLayanan(Request $r, Layanan $layanan) {
        abort_if($layanan->mitra_id !== auth()->id(), 403);
        $layanan->update($r->validate(['harga_per_kg' => 'required|integer|min:1000'])); return back()->with('ok', 'Harga diperbarui.');
    }
    public function hapusLayanan(Layanan $layanan) {
        abort_if($layanan->mitra_id !== auth()->id(), 403);
        if (Order::where('layanan_id', $layanan->id)->exists()) return back()->withErrors(['hapus' => 'Layanan sudah dipakai pesanan, tidak bisa dihapus.']);
        $layanan->delete(); return back()->with('ok', 'Layanan dihapus.');
    }
    public function toko() { return view('mitra.toko', ['p' => auth()->user()->toko()]); }
    public function updateToko(Request $r) {
        $d = $r->validate(['nama_toko' => 'required|max:80', 'alamat' => 'required|max:300', 'lat' => 'required|numeric', 'lng' => 'required|numeric', 'foto' => 'nullable|image|max:4096']);
        if ($r->hasFile('foto')) $d['foto'] = $r->file('foto')->store('toko', 'public'); else unset($d['foto']);
        auth()->user()->toko()->update($d);
        return back()->with('ok', 'Data toko diperbarui.');
    }
    public function buka() { $p = auth()->user()->toko(); $p->update(['buka' => !$p->buka]); return back()->with('ok', $p->buka ? 'Toko dibuka.' : 'Toko ditandai libur, tidak tampil ke customer.'); }
}
