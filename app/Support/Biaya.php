<?php
namespace App\Support;
use App\Models\{Layanan, Setting, User};
class Biaya {
    public static function km($lat1, $lng1, $lat2, $lng2): float {
        $dl = deg2rad($lat2 - $lat1); $dg = deg2rad($lng2 - $lng1);
        $h = sin($dl / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dg / 2) ** 2;
        return round(2 * 6371 * asin(min(1, sqrt($h))), 2);
    }
    /** Ongkos satu perjalanan: tarif per km (dibulatkan ke atas), minimal ongkir_min. */
    public static function leg(float $km): int { return max(Setting::g('ongkir_min'), (int) ceil($km) * Setting::g('tarif_km')); }
    public static function hitung(Layanan $l, float $berat, ?string $metode, $lat, $lng, User $cust): array {
        $p = $l->mitra->profile; $km = 0.0; $leg = 0; $gratis = false;
        if ($metode === 'antar_jemput' && $lat !== null && $lng !== null && $p && $p->lat !== null) {
            $km = self::km((float) $lat, (float) $lng, $p->lat, $p->lng); $leg = self::leg($km); $gratis = $cust->kuotaSisa() > 0;
        }
        $harga = (int) round($berat * $l->harga_per_kg); $bayar = $gratis ? 0 : 2 * $leg;
        return ['km' => $km, 'leg' => $leg, 'ongkir' => 2 * $leg, 'bayar' => $bayar, 'gratis' => $gratis, 'harga' => $harga, 'total' => $harga + $bayar, 'kuota' => $cust->kuotaSisa()];
    }
}
