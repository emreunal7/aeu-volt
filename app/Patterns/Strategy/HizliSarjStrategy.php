<?php

namespace App\Patterns\Strategy;

class HizliSarjStrategy implements TarifeStrategyInterface
{
    public function tutarhesapla($kwh)
    {
        return round($kwh * 11, 2);
    }

    public function birimFiyatAl()
    {
        return 11;
    }

    public function tarifeAdiAl()
    {

        return 'DC Süper Hızlı Şarj (11 TL/kWh)';

    }


}
