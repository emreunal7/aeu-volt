<?php

namespace App\Patterns\Factory;

class AracEkraniBildirim implements BildirimInterface
{
    public function mesajOlustur($surucu, $sarjIslemi, $kalanBakiye)
    {
        return "[ARAÇ EKRANI - {$surucu->arac_modeli}] {$sarjIslemi->istasyon_kodu} ünitesinde {$sarjIslemi->enerji_kwh} kWh enerji yüklendi ({$sarjIslemi->toplam_tutar} TL). Kalan bakiye: {$kalanBakiye} TL. İyi yolculuklar!";
    }

    public function kanalAdiAl()
    {
        return 'arac_ekrani';
    }
}