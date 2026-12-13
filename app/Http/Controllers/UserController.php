<?php
namespace App\Http\Controllers;
use App\Models\{User, Order, Delivery, Komplain, Notifikasi};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
class UserController extends Controller {
    public function index(Request $r) {
        $q = User::where('role', '!=', 'admin')->with('profile')->latest();
        if (in_array($r->role, ['customer', 'mitra', 'kurir'])) $q->where('role', $r->role);
        if ($r->q) $q->where(fn ($x) => $x->where('name', 'like', "%{$r->q}%")->orWhere('email', 'like', "%{$r->q}%"));
        if ($r->status === 'menunggu') $q->where('aktif', false);
        // Filter paket: premium = customer aktif dengan premium berlaku; reguler = customer lainnya.
        if ($r->paket === 'premium') $q->where('role', 'customer')->where('aktif', true)->whereDate('premium_until', '>=', today());
        elseif ($r->paket === 'reguler') $q->where('role', 'customer')->where(fn ($x) => $x->where('aktif', false)->orWhereNull('premium_until')->orWhereDate('premium_until', '<', today()));
        $premium = User::where('role', 'customer')->where('aktif', true)->whereDate('premium_until', '>=', today())->count();
        $customer = User::where('role', 'customer')->count();
        $hitung = User::where('role', '!=', 'admin')->selectRaw('role, count(*) as n')->groupBy('role')->pluck('n', 'role');
        $menunggu = User::where('role', '!=', 'admin')->where('aktif', false)->count();
        return view('admin.users.index', ['users' => $q->paginate(12)->withQueryString(), 'jumlahPremium' => $premium, 'jumlahReguler' => $customer - $premium, 'hitung' => $hitung, 'menunggu' => $menunggu]);
    }
    public function create() { return view('admin.users.form', ['user' => new User(['role' => 'mitra', 'aktif' => true])]); }
    public function edit(User $user) { abort_if($user->role === 'admin', 403); $user->load('profile'); return view('admin.users.form', compact('user')); }
    private function data(Request $r, ?User $user = null): array {
        $r->validate([
            'name' => 'required|max:80', 'email' => ['required', 'email', Rule::unique('users')->ignore($user?->id)], 'phone' => 'nullable|max:20', 'alamat' => 'nullable|max:300',
            'password' => [$user ? 'nullable' : 'required', 'min:6'], 'role' => [$user ? 'nullable' : 'required', 'in:customer,mitra,kurir'],
            'nama_toko' => 'nullable|max:80', 'alamat_toko' => 'nullable|max:300', 'lat' => 'nullable|numeric', 'lng' => 'nullable|numeric',
        ]);
        $u = $r->only('name', 'email', 'phone', 'alamat') + ['aktif' => $r->boolean('aktif')];
        if ($r->password) $u['password'] = $r->password;
        if (!$user) $u['role'] = $r->role;
        return [$u, ['nama_toko' => $r->nama_toko ?: $r->name, 'alamat' => $r->alamat_toko, 'lat' => $r->lat, 'lng' => $r->lng]];
    }
    public function store(Request $r) {
        [$u, $p] = $this->data($r);
        DB::transaction(function () use ($u, $p) { $x = User::create($u); if ($x->role === 'mitra') $x->profile()->create($p); });
        return redirect()->route('pengguna.index')->with('ok', 'Pengguna ditambahkan.');
    }
    public function update(Request $r, User $user) {
        abort_if($user->role === 'admin', 403);
        [$u, $p] = $this->data($r, $user);
        $user->update($u); if ($user->role === 'mitra') $user->profile()->updateOrCreate([], $p);
        return redirect()->route('pengguna.index')->with('ok', 'Data pengguna diperbarui.');
    }
    public function destroy(User $user) {
        abort_if($user->role === 'admin', 403);
        if (Order::where('customer_id', $user->id)->orWhere('mitra_id', $user->id)->exists() || Delivery::where('kurir_id', $user->id)->exists() || Komplain::where('customer_id', $user->id)->orWhere('mitra_id', $user->id)->exists())
            return back()->withErrors(['hapus' => 'Pengguna punya riwayat pesanan. Gunakan Nonaktifkan agar data transaksi tetap utuh.']);
        $user->delete(); return back()->with('ok', 'Pengguna dihapus.');
    }
    public function aktif(User $user) {
        abort_if($user->role === 'admin', 403); $user->update(['aktif' => !$user->aktif]);
        $prem = $user->role === 'customer' && $user->premiumBerlaku(); // masih punya sisa hari premium
        $isi = $user->aktif
            ? 'Selamat datang di CleanCampus, kamu sudah bisa memakai semua fitur.'.($prem ? ' Premium-mu berlaku lagi sampai '.$user->premium_until->translatedFormat('d M Y').'.' : '')
            : 'Hubungi admin bila ada pertanyaan.'.($prem ? ' Premium-mu ikut dihentikan selama akun nonaktif.' : '');
        Notifikasi::kirim($user, $user->aktif ? 'Akunmu sudah aktif' : 'Akunmu dinonaktifkan admin', $isi, route('dashboard'));
        return back()->with('ok', 'Status akun diperbarui.'.($prem ? ($user->aktif ? ' Premium berlaku kembali.' : ' Premium ikut dihentikan.') : ''));
    }
    public function blokir(User $user) {
        abort_unless($user->role === 'mitra', 404);
        $p = $user->toko();
        $p->update(['diblokir' => !$p->diblokir]);
        Notifikasi::kirim($user, $p->diblokir ? 'Tokomu dinonaktifkan admin' : 'Tokomu tampil kembali', $p->diblokir ? 'Toko disembunyikan dari customer sementara waktu.' : 'Toko kembali terlihat oleh customer.', route('toko'));
        return back()->with('ok', $p->diblokir ? 'Mitra dinonaktifkan sementara dan disembunyikan dari customer.' : 'Mitra ditampilkan kembali.');
    }
}
