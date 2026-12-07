<?php

namespace App\Patterns\Factory;

class BildirimFabrikasi
{
    public static function olustur($kanal)
    {
        if ($kanal === 'sms') {
            return new SmsBildirim();
        } elseif ($kanal === 'arac_ekrani') {
            return new AracEkraniBildirim();
        }

        return new MobilBildirim();
    }
}