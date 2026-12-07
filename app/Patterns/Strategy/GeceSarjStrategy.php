<?php

namespace App\Patterns\Strategy;

class GeceSarjStrategy implements TarifeStrategyInterface
{

    public function tutarhesapla($kwh)
    {
        return round($kwh * 5, 2);
    }

    public function birimFiyatAl()
    {
        return 5;
    }

    public function tarifeAdiAl()
    {

        return 'Gece Ekonomik Tarife (5 TL/kWh)';
    }



}