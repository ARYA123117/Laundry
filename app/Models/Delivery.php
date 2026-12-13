<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Delivery extends Model {
    protected $guarded = [];
    protected function casts(): array { return ['diambil_at' => 'datetime', 'selesai_at' => 'datetime']; }
    public function order() { return $this->belongsTo(Order::class); }
    public function komplain() { return $this->belongsTo(Komplain::class); }
    public function kurir() { return $this->belongsTo(User::class, 'kurir_id'); }
}
