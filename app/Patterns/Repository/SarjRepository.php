<?php

namespace App\Patterns\Repository;

use App\Models\BildirimKaydi;
use App\Models\SarjIslemi;
use App\Models\Surucu;

class SarjRepository implements SarjRepositoryInterface
{
    public function tumSuruculeriGetir()
    {
        return Surucu::orderBy('id', 'asc')->get();
    }

    public function surucuBul($id)
    {
        return Surucu::findOrFail($id);
    }

    public function surucuEkle(array $veriler)
    {
        return Surucu::create($veriler);
    }
    public function bakiyeYukle($surucuId, $eklenenTutar)
    {
        $surucu = Surucu::findOrFail($surucuId);
        $surucu->bakiye = round($surucu->bakiye + $eklenenTutar, 2);
        $surucu->save();
        return $surucu;
    }

    public function surucuSil($surucuId)
    {
        $surucu = Surucu::findOrFail($surucuId);
        $ad = $surucu->ad_soyad;
        $surucu->delete();
        return $ad;
    }
    public function sarjIslemiKaydet(array $veriler)
    {
        return SarjIslemi::create($veriler);
    }

    public function sonSarjIslemleriniGetir($limit = 15)
    {
        return SarjIslemi::with('surucu')->latest()->take($limit)->get();
    }

    public function sonBildirimleriGetir($limit = 15)
    {
        return BildirimKaydi::with(['surucu', 'sarjIslemi'])->latest()->take($limit)->get();
    }
    public function ozetIstatistikleriGetir()
    {
        return [
            'toplam_surucu' => Surucu::count(),
            'toplam_islem' => SarjIslemi::count(),
            'toplam_kwh' => round((float) SarjIslemi::sum('enerji_kwh'), 2),
            'toplam_gelir' => round((float) SarjIslemi::sum('toplam_tutar'), 2),
        ];
    }
}