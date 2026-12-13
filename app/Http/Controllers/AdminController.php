<?php
namespace App\Http\Controllers;
use App\Models\Setting;
use Illuminate\Http\Request;
class AdminController extends Controller {
    public function pengaturan() { return view('admin.pengaturan', ['s' => collect(Setting::DEF)->map(fn ($v, $k) => Setting::g($k))]); }
    public function simpan(Request $r) {
        $d = $r->validate(['komisi_persen' => 'required|integer|min:0|max:100', 'tarif_km' => 'required|integer|min:0', 'ongkir_min' => 'required|integer|min:0', 'premium_harga' => 'required|integer|min:0', 'premium_kuota' => 'required|integer|min:0|max:100']);
        foreach ($d as $k => $v) Setting::updateOrCreate(['key' => $k], ['value' => (string) $v]);
        return back()->with('ok', 'Pengaturan disimpan.');
    }
}
