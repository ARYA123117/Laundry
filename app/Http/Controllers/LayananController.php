<?php
namespace App\Http\Controllers;
use App\Models\Layanan;
use Illuminate\Http\Request;
class LayananController extends Controller {
    public function index() { return view('layanan.index', ['items' => Layanan::where('mitra_id', auth()->id())->get()]); }
    public function store(Request $r) {
        $d = $r->validate(['nama' => 'required|max:60', 'harga_per_kg' => 'required|integer|min:1000']);
        Layanan::create($d + ['mitra_id' => auth()->id()]);
        return back()->with('ok', 'Layanan ditambahkan.');
    }
    public function destroy(Layanan $layanan) {
        abort_if($layanan->mitra_id !== auth()->id(), 403);
        $layanan->delete();
        return back()->with('ok', 'Layanan dihapus.');
    }
}
