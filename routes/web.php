<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{PembayaranController, PasswordController, NotifikasiController, AuthController, DashboardController, OrderController, EarningsController, CustomerController, MitraController, KurirController, UserController, AdminController, KatalogController, KomplainController};

Route::get('/', function () {
    $m = \App\Models\Layanan::with('mitra.profile')->whereHas('mitra.profile', fn ($q) => $q->tersedia())->get()->groupBy('mitra_id')->take(8);
    return view('landing', compact('m'));
})->name('home');
Route::post('midtrans/notifikasi', [PembayaranController::class, 'notifikasi'])->name('midtrans.notifikasi'); // webhook, tanpa login
Route::middleware('guest')->group(function () {
    Route::get('lupa-password', [PasswordController::class, 'forgot'])->name('password.request');
    Route::post('lupa-password', [PasswordController::class, 'kirim'])->name('password.email')->middleware('throttle:5,1');
    Route::get('reset-password/{token}', [PasswordController::class, 'resetForm'])->name('password.reset');
    Route::post('reset-password', [PasswordController::class, 'reset'])->name('password.update')->middleware('throttle:5,1');
    Route::get('login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::get('register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});
Route::middleware(['auth', \App\Http\Middleware\Aktif::class])->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::get('notifikasi/count', [NotifikasiController::class, 'count'])->name('notifikasi.count');
    Route::post('notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca');
    Route::get('notifikasi/terbaru', [NotifikasiController::class, 'terbaru'])->name('notifikasi.terbaru');
    Route::post('notifikasi/hapus-dibaca', [NotifikasiController::class, 'hapusDibaca'])->name('notifikasi.hapusdibaca');
    Route::get('notifikasi/{notifikasi}', [NotifikasiController::class, 'buka'])->name('notifikasi.buka')->whereNumber('notifikasi');
    Route::delete('notifikasi/{notifikasi}', [NotifikasiController::class, 'hapus'])->name('notifikasi.hapus')->whereNumber('notifikasi');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show')->whereNumber('order');
    Route::post('orders/{order}/aksi', [OrderController::class, 'aksi'])->name('orders.aksi');
    Route::get('pendapatan', [EarningsController::class, 'index'])->name('pendapatan')->middleware('role:admin,mitra,kurir');
    Route::get('komplain', [KomplainController::class, 'index'])->name('komplain.index');
    Route::post('komplain/{komplain}/putuskan', [KomplainController::class, 'putuskan'])->name('komplain.putuskan')->middleware('role:mitra');
    Route::post('komplain/{komplain}/siap', [KomplainController::class, 'siap'])->name('komplain.siap')->middleware('role:mitra');
    Route::middleware('role:customer')->group(function () {
        Route::get('katalog', [KatalogController::class, 'index'])->name('katalog');
        Route::get('orders/{order}/komplain', [KomplainController::class, 'create'])->name('komplain.create');
        Route::post('orders/{order}/komplain', [KomplainController::class, 'store'])->name('komplain.store');
        Route::get('pesan', [OrderController::class, 'create'])->name('orders.create');
        Route::post('pesan', [OrderController::class, 'store'])->name('orders.store');
        Route::post('pesan/hitung', [OrderController::class, 'hitung'])->name('orders.hitung');
        Route::get('premium', [CustomerController::class, 'premium'])->name('premium');
        Route::post('premium/bayar', [PembayaranController::class, 'premium'])->name('premium.bayar');
        Route::post('orders/{order}/bayar', [PembayaranController::class, 'order'])->name('orders.bayar')->whereNumber('order');
        Route::post('komplain/{komplain}/banding', [KomplainController::class, 'banding'])->name('komplain.banding');
        Route::post('bayar/{pembayaran}/sinkron', [PembayaranController::class, 'sinkron'])->name('bayar.sinkron')->middleware('throttle:30,1');
    });
    Route::middleware('role:mitra')->group(function () {
        Route::get('layanan', [MitraController::class, 'layanan'])->name('layanan.index');
        Route::post('layanan', [MitraController::class, 'simpanLayanan'])->name('layanan.store');
        Route::put('layanan/{layanan}', [MitraController::class, 'updateLayanan'])->name('layanan.update');
        Route::delete('layanan/{layanan}', [MitraController::class, 'hapusLayanan'])->name('layanan.destroy');
        Route::get('toko', [MitraController::class, 'toko'])->name('toko');
        Route::put('toko', [MitraController::class, 'updateToko'])->name('toko.update');
        Route::post('toko/buka', [MitraController::class, 'buka'])->name('toko.buka');
    });
    Route::middleware('role:kurir')->group(function () {
        Route::get('tugas', [KurirController::class, 'index'])->name('tugas');
        Route::get('tugas/count', [KurirController::class, 'count'])->name('kurir.count');
        Route::post('tugas/{delivery}/ambil', [KurirController::class, 'ambil'])->name('tugas.ambil');
        Route::post('tugas/{delivery}/selesai', [KurirController::class, 'selesai'])->name('tugas.selesai');
    });
    Route::middleware('role:admin')->group(function () {
        Route::resource('pengguna', UserController::class)->parameters(['pengguna' => 'user'])->except('show');
        Route::post('pengguna/{user}/aktif', [UserController::class, 'aktif'])->name('pengguna.aktif');
        Route::post('pengguna/{user}/blokir', [UserController::class, 'blokir'])->name('pengguna.blokir');
        Route::post('komplain/{komplain}/putuskan-admin', [KomplainController::class, 'putuskanAdmin'])->name('komplain.admin');
        Route::get('pengaturan', [AdminController::class, 'pengaturan'])->name('pengaturan');
        Route::put('pengaturan', [AdminController::class, 'simpan'])->name('pengaturan.simpan');
    });
});
