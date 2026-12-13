<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Layanan extends Model {
    protected $guarded = [];
    public function mitra() { return $this->belongsTo(User::class, 'mitra_id'); }
}
