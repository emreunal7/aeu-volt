<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SarjIslemi extends Model
{
    protected $table = 'sarj_islemleri';

    protected $fillable = [
        'surucu_id',
        'tarife_tipi',
        'enerji_kwh',
        'birim_fiyat',
        'toplam_tutar',
        'istasyon_kodu',

    ];

    public function surucu()
    {
        return $this->belongsTo(Surucu::class, 'surucu_id');
    }
    //
}
