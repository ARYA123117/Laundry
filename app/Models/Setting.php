<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Setting extends Model {
    protected $primaryKey = 'key'; public $incrementing = false; protected $keyType = 'string'; public $timestamps = false; protected $guarded = [];
    const DEF = ['komisi_persen' => 10, 'tarif_km' => 2000, 'ongkir_min' => 5000, 'premium_harga' => 79000, 'premium_kuota' => 4];
    public static function g(string $k): int { return (int) (static::find($k)?->value ?? self::DEF[$k]); }
}
