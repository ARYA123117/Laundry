<?php
namespace App\Http\Controllers;
class CustomerController extends Controller {
    /** Langganan dibayar lewat Midtrans (lihat PembayaranController::premium); aktif otomatis saat pembayaran lunas. */
    public function premium() { return view('premium'); }
}
