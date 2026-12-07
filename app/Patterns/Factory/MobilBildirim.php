<?php

namespace App\Patterns\Factory;

class MobilBildirim implements BildirimInterface
{
    public function mesajOlustur($surucu, $sarjIslemi, $kalanBakiye)
    {
        return "[MOBİL UYGULAMA] Sayın {$surucu->ad_soyad}, {$surucu->arac_modeli} aracınız için {$sarjIslemi->enerji_kwh} kWh şarj tamamlandı. Kesilen: {$sarjIslemi->toplam_tutar} TL | Kalan Bakiye: {$kalanBakiye} TL.";
    }

    public function kanalAdiAl()
    {
        return 'mobil';
    }
}