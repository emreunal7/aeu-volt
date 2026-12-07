<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Surucu extends Model
{

    protected $table = 'suruculer';

    protected $fillable = [
        'ad_soyad',
        'plaka',
        'arac_modeli',
        'bakiye',
        'bildirim_tercihi',
    ];

    public function sarjIslemleri()
    {
        return $this->hasMany(SarjIslemi::class, 'surucu_id');
    }

    public function bildirimler()
    {

        return $this->hasMany(BildirimKaydi::class, 'surucu_id');

    }

    //
}
