<?php

namespace Tests\Feature;

use App\Models\{Pembayaran, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\FakeMidtrans;
use Tests\TestCase;

class PembayaranKedaluwarsaTest extends TestCase
{
    use RefreshDatabase, FakeMidtrans;

    private function customer(): User
    {
        return User::create(['name' => 'Budi', 'email' => 'c@t.id', 'password' => 'password', 'role' => 'customer', 'phone' => '0811']);
    }

    public function test_token_yang_sudah_kedaluwarsa_di_midtrans_tidak_dipakai_ulang(): void
    {
        $cust = $this->customer();
        $this->fakeMidtrans(['status_code' => '407', 'transaction_status' => 'expire', 'gross_amount' => '79000.00']);
        $lama = Pembayaran::create(['user_id' => $cust->id, 'tipe' => 'premium', 'jumlah' => 79000, 'midtrans_order_id' => 'PRM-lama', 'snap_token' => 'tok-lama']);

        $this->actingAs($cust)->postJson('/premium/bayar')->assertOk()->assertJson(['token' => 'tok-abc']);

        $this->assertSame('kadaluarsa', $lama->fresh()->status);
        $this->assertSame(2, Pembayaran::count());
    }

    public function test_token_yang_masih_berlaku_dipakai_ulang(): void
    {
        $cust = $this->customer();
        $this->fakeMidtrans(); // status 404 = belum ada metode bayar dipilih, token masih sah
        $lama = Pembayaran::create(['user_id' => $cust->id, 'tipe' => 'premium', 'jumlah' => 79000, 'midtrans_order_id' => 'PRM-lama', 'snap_token' => 'tok-lama']);

        $this->actingAs($cust)->postJson('/premium/bayar')->assertOk()->assertJson(['token' => 'tok-lama']);
        $this->assertSame(1, Pembayaran::count());
    }
}
