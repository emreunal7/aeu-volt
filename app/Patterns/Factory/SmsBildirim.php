<?php

namespace App\Patterns\Factory;

class SmsBildirim implements BildirimInterface
{
    public function mesajOlustur($surucu, $sarjIslemi, $kalanBakiye)
    {
        return "[SMS] {$surucu->plaka} plakalı {$surucu->arac_modeli} şarj özeti: {$sarjIslemi->enerji_kwh} kWh = {$sarjIslemi->toplam_tutar} TL tahsil edildi. Güncel cüzdan: {$kalanBakiye} TL.";
    }

    public function kanalAdiAl()
    {
        return 'sms';
    }
}