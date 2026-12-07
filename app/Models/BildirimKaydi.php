<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BildirimKaydi extends Model
{
    protected $table = 'bildirim_kayitlari';

    protected $fillable = [
        'surucu_id',
        'sarj_islemi_id',
        'kanal',
        'mesaj',
    ];

    public function surucu()
    {
        return $this->belongsTo(Surucu::class, 'surucu_id');
    }

    public function sarjIslemi()
    {
        return $this->belongsTo(SarjIslemi::class, 'sarj_islemi_id');
    }
}
